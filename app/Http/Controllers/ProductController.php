<?php

namespace App\Http\Controllers;


use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\Category;
use App\Models\ProductCategory;
use App\Models\User;
use App\Notifications\ShopProductNotification;
use Carbon\Carbon;
use Artisan;
use App\Services\ProductService;
use App\Services\ProductStockService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;

class ProductController extends Controller
{
    protected $productService;
    protected $productStockService;

    public function __construct(
        ProductService $productService,
        ProductStockService $productStockService,
    ) {
        $this->productService = $productService;
        $this->productStockService = $productStockService;

        // Staff Permission Check
        $this->middleware(['permission:add_new_product'])->only('create');
        $this->middleware(['permission:show_all_products'])->only('all_products');
        $this->middleware(['permission:show_in_house_products'])->only('admin_products');
        $this->middleware(['permission:product_edit'])->only('admin_product_edit', 'seller_product_edit');
        $this->middleware(['permission:product_duplicate'])->only('duplicate');
        $this->middleware(['permission:product_delete'])->only('destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_products(Request $request)
    {

        $type = 'In House';
        $col_name = null;
        $query = null;
        $sort_search = null;

        $products = Product::where('added_by', 'admin');

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }
        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $products
                ->where('name', 'like', '%' . $sort_search . '%')
                ->orWhereHas('stocks', function ($q) use ($sort_search) {
                    $q->where('sku', 'like', '%' . $sort_search . '%');
                });
        }


        $products = $products->orderBy('created_at', 'desc')->paginate(15);

        // Append category name to each product
        foreach ($products as $product) {
            $cat = Category::where('id',$product->category_id)->first();
            $category = Category::where('id',$cat->parent_id)->first();
            $product->category_name = $category ? $category->name : null;
        }


        // Append sub category name to each product
        foreach ($products as $product) {
            $category = Category::find($product->category_id);
            $product->sub_category_name = $category ? $category->name : null;
        }

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function all_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        $products = Product::where('id', '=>', 0);
        if (get_setting('vendor_system_activation') != 1) {
            $products = $products->where('added_by', 'admin');
        }
        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
            $seller_id = $request->user_id;
        }
        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $products
                ->where('name', 'like', '%' . $sort_search . '%')
                ->orWhereHas('stocks', function ($q) use ($sort_search) {
                    $q->where('sku', 'like', '%' . $sort_search . '%');
                });
        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }

        $products = $products->orderBy('created_at', 'desc')->paginate(15);
        $type = 'All';

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'seller_id', 'sort_search'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();

        return view('backend.product.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $product = $this->productService->store($request->except([
            '_token'
        ]));
        $request->merge(['product_id' => $product->id]);

        // Product categories
        // $product->categories()->attach($request->category_ids);

        // Product Translations
        $request->merge(['lang' => env('DEFAULT_LANGUAGE')]);
        ProductTranslation::create($request->only([
            'lang',
            'name',
            'description',
            'product_id'
        ]));

        flash(translate('Element has been inserted successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return redirect()->route('products.admin');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin_product_edit(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->digital == 1) {
            return redirect('admin/digitalproducts/' . $id . '/edit');
        }

        $lang = $request->lang;
        $tags = json_decode($product->tags);
        $category = Category::where('id', $product->category_id)->first();
        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();
        return view('backend.product.products.edit', compact('product', 'category', 'categories', 'tags', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, Product $product)
    {

        //Product
        $product = $this->productService->update($request->except([
            '_token'
        ]), $product);

        $request->merge(['product_id' => $product->id]);

        //Product categories
        // $product->categories()->sync($request->category_ids);


        // Product Translations
        ProductTranslation::updateOrCreate(
            $request->only([
                'lang',
                'product_id'
            ]),
            $request->only([
                'name',
                'description'
            ])
        );

        flash(translate('Element has been updated successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        if ($request->has('tab') && $request->tab != null) {
            return Redirect::to(URL::previous() . "#" . $request->tab);
        }
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->product_translations()->delete();
        $product->categories()->detach();

        if (Product::destroy($id)) {


            flash(translate('Element has been deleted successfully'))->success();

            Artisan::call('view:clear');
            Artisan::call('cache:clear');

            return back();
        } else {
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    public function bulk_product_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $product_id) {
                $this->destroy($product_id);
            }
        }

        return 1;
    }

    /**
     * Duplicates the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function duplicate(Request $request, $id)
    // {
    //     $product = Product::find($id);

    //     //Product
    //     $product_new = $this->productService->product_duplicate_store($product);

    //     // Product Categories
    //     foreach ($product->product_categories as $product_category) {
    //         ProductCategory::insert([
    //             'product_id' => $product_new->id,
    //             'category_id' => $product_category->category_id,
    //         ]);
    //     }

    //     flash(translate('Element has been duplicated successfully'))->success();
    //     if ($request->type == 'In House')
    //         return redirect()->route('products.admin');
    //     elseif ($request->type == 'Seller')
    //         return redirect()->route('products.seller');
    //     elseif ($request->type == 'All')
    //         return redirect()->route('products.all');
    // }


    // public function updatePublished(Request $request)
    // {
    //     $product = Product::findOrFail($request->id);
    //     $product->published = $request->status;

    //     if ($product->added_by == 'seller' && addon_is_activated('seller_subscription') && $request->status == 1) {
    //         $shop = $product->user->shop;
    //         if (
    //             $shop->package_invalid_at == null
    //             || Carbon::now()->diffInDays(Carbon::parse($shop->package_invalid_at), false) < 0
    //             || $shop->product_upload_limit <= $shop->user->products()->where('published', 1)->count()
    //         ) {
    //             return 0;
    //         }
    //     }

    //     $product->save();

    //     Artisan::call('view:clear');
    //     Artisan::call('cache:clear');
    //     return 1;
    // }

    // public function updateProductApproval(Request $request)
    // {
    //     $product = Product::findOrFail($request->id);
    //     $product->approved = $request->approved;

    //     if ($product->added_by == 'seller' && addon_is_activated('seller_subscription')) {
    //         $shop = $product->user->shop;
    //         if (
    //             $shop->package_invalid_at == null
    //             || Carbon::now()->diffInDays(Carbon::parse($shop->package_invalid_at), false) < 0
    //             || $shop->product_upload_limit <= $shop->user->products()->where('published', 1)->count()
    //         ) {
    //             return 0;
    //         }
    //     }

    //     $product->save();

    //     $users                  = User::findMany($product->user_id);
    //     $data = array();
    //     $data['product_type']   = $product->digital ==  0 ? 'physical' : 'digital';
    //     $data['status']         = $request->approved == 1 ? 'approved' : 'rejected';
    //     $data['product']        = $product;
    //     $data['notification_type_id'] = get_notification_type('seller_product_approved', 'type')->id;
    //     Notification::send($users, new ShopProductNotification($data));

    //     Artisan::call('view:clear');
    //     Artisan::call('cache:clear');
    //     return 1;
    // }

    public function updateFeatured(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->featured = $request->status;
        if ($product->save()) {
            Artisan::call('view:clear');
            Artisan::call('cache:clear');
            return 1;
        }
        return 0;
    }

    public function product_search(Request $request)
    {
        $products = $this->productService->product_search($request->except(['_token']));
        return view('partials.product.product_search', compact('products'));
    }
}

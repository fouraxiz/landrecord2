<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Category;
use App\Models\Product;
use App\Models\Upload;

class ElementController extends Controller
{
    public function get_categories_by_parent($parent_id = 0)
    {
        $categories = Category::where('parent_id', $parent_id)
        ->orderBy('order_level', 'ASC')
        ->get();

        foreach ($categories as $category) {
            $category->banner = uploaded_asset($category->banner);
            $category->icon = uploaded_asset($category->icon);
            $category->cover_image = uploaded_asset($category->cover_image);
        }

        return response()->json([
            'result' => true,
            'message' => count($categories) > 0 ? 'Categories fetched successfully.' : 'No category found.',
            'data' => $categories
        ]);
    }

    public function get_second_level_categories($level = 1)
    {
        $categories = Category::where('level', $level)
        ->orderBy('order_level', 'ASC')
        ->get();

        foreach ($categories as $category) {
            $category->banner = uploaded_asset($category->banner);
            $category->icon = uploaded_asset($category->icon);
            $category->cover_image = uploaded_asset($category->cover_image);
        }

        return response()->json([
            'result' => true,
            'message' => count($categories) > 0 ? 'Categories fetched successfully.' : 'No category found.',
            'data' => $categories
        ]);
    }

    public function category()
    {
        $categories = Category::where('parent_id', 0)->orderBy('order_level', 'ASC')->get();

        foreach ($categories as $category) {
            $img = Upload::where('id', $category->banner)->first();
            $category->banner = $img ? $img->file_name : null;

            $img = Upload::where('id', $category->icon)->first();
            $category->icon = $img ? $img->file_name : null;

            $img = Upload::where('id', $category->cover_image)->first();
            $category->cover_image = $img ? $img->file_name : null;
        }

        if ($categories) {

            return response()->json([
                'result' => true,
                'message' => 'Category fetched successfully.',
                'data' => $categories
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'No Category found',
                'data' => null
            ]);
        }
    }

    public function sub_category($id)
    {
        $sub_categories = Category::where('parent_id', $id)->orderBy('id', 'ASC')->get();

        foreach ($sub_categories as $category) {
            $img = Upload::where('id', $category->banner)->first();
            $category->banner = $img ? $img->file_name : null;

            $img = Upload::where('id', $category->icon)->first();
            $category->icon = $img ? $img->file_name : null;

            $img = Upload::where('id', $category->cover_image)->first();
            $category->cover_image = $img ? $img->file_name : null;
        }

        if ($sub_categories) {

            return response()->json([
                'result' => true,
                'message' => 'Sub Category fetched successfully.',
                'data' => $sub_categories
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'No Sub Category Found',
                'data' => null
            ]);
        }
    }


    public function elements($sub_id)
    {

        $elements = Product::where('category_id', $sub_id)->orderBy('id', 'ASC')->get();

        foreach ($elements as $element) {
            $img = Upload::where('id', $element->thumbnail_img)->first();
            $element->thumbnail_img = $img ? $img->file_name : null;
        }

        if ($elements) {

            return response()->json([
                'result' => true,
                'message' => 'Elements fetched successfully.',
                'data' => $elements
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'No elements Found.',
                'data' => null
            ]);
        }
    }


    public function elements_details($id)
    {

        $elements = Product::where('id', $id)->orderBy('id', 'ASC')->first();

        if ($elements->photos) {
            $imageIds = explode(',', $elements->photos);
            foreach ($imageIds as $image) {
                $img = Upload::where('id', $image)->first();
                $images[] = $img->file_name;
            }
            $elements->photos = $images;
        }

        if ($elements->thumbnail_img) {
            $img = Upload::where('id', $elements->thumbnail_img)->first();
            $elements->thumbnail_img = $img->file_name;
        }


        if ($elements) {

            return response()->json([
                'result' => true,
                'message' => 'Elements fetched successfully.',
                'data' => $elements
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'No elements Found.',
                'data' => null
            ]);
        }
    }



    public function recent_viewed_elements($recent_ids)
    {
        $recentIds = explode(',', $recent_ids);

        $elements = [];
        foreach ($recentIds as $recentId) {
            $element = Category::where('id', $recentId)->orderBy('id', 'ASC')->first();
            if ($element) {
                $element = Category::where('id', $recentId)->orderBy('id', 'ASC')->first();
                if ($element->cover_image != null) {
                    $img = Upload::where('id', $element->cover_image)->first();
                    $element->cover_image = $img->file_name;
                } else {
                    $element->cover_image = null;
                }
                $elements[] = $element;
            }
        }
        $recent_elements = $elements;

        if ($recent_elements) {

            return response()->json([
                'result' => true,
                'message' => 'Elements fetched successfully.',
                'data' => $recent_elements
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'No elements Found.',
                'data' => null
            ]);
        }
    }
}

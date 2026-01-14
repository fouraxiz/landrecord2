<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\DocumentTypes;
use App\Http\Controllers\Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;


class DocumentTypesController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_document_types'])->only('index');
        $this->middleware(['permission:add_documents_types'])->only('create');
        $this->middleware(['permission:edit_documents_types'])->only('edit');
        $this->middleware(['permission:delete_documents_types'])->only('destroy');

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $documenttypes = DocumentTypes::all();
        return view('backend.documenttypes.index', compact('documenttypes'));
    }

    // public function index(Request $request)
    // {
    //     // Check if AJAX request
    //     if ($request->ajax()) {
    //         $data = DocumentTypes::latest()->get(); // Get all records
    //         dd($data);
    //         return DataTables::of($data)
    //             ->addIndexColumn() // for DT_RowIndex
    //             ->addColumn('action', function ($row) {
    //                 $edit = '<a href="' . route('documenttypes.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>';
    //                 $delete = '<form action="' . route('documenttypes.destroy', $row->id) . '" method="POST" style="display:inline-block;">'
    //                     . csrf_field()
    //                     . method_field('DELETE')
    //                     . '<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>';
    //                 return $edit . ' ' . $delete;
    //             })
    //             ->rawColumns(['action']) // allow HTML
    //             ->make(true);
    //     }

    //     // Return view for non-AJAX
    //     return view('backend.documenttypes.index');
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        return view('backend.documenttypes.create');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(Request $request)
    {

        $documenttypes = new DocumentTypes();
        $documenttypes->type_name = $request->type_name;
        $documenttypes->description = $request->description;
        $documenttypes->save();

        return redirect()->route('documenttypes.index')->with('success');

    }




    //     public function store(Request $request)
// {
//     try {
//         $documenttypes = new DocumentTypes();
//         $documenttypes->type_name = $request->type_name;
//         $documenttypes->description = $request->description;

    //         $documenttypes->save();

    //         flash(translate('Document Type has been inserted successfully'))->success();
//         return redirect()->route('documenttypes.index');

    //     } catch (QueryException $e) {
//         if ($e->errorInfo[1] == 1062) {
//             // Duplicate entry
//             return redirect()->back()
//                 ->withInput()
//                 ->with('error', 'এই দলিলের প্রকৃতি ইতোমধ্যে যুক্ত হয়েছে।');
//         }

    //         return redirect()->back()
//             ->withInput()
//             ->with('error', 'কোনো একটি ত্রুটি ঘটেছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
//     }
// }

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


    public function edit(Request $request, $id)
    {
        $documenttypes = DocumentTypes::findOrFail($id);
        return view('backend.documenttypes.edit', compact('documenttypes'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {

    //     $documenttypes = DocumentTypes::findOrFail($id);
    //     $documenttypes->type_name = $request->type_name;
    //     $documenttypes->description = $request->description;

    //     $documenttypes->save();
    //     flash(translate('Document Types has been updated successfully'))->success();
    //     return back();
    // }

    public function update(Request $request, $id)
    {
        $documenttypes = DocumentTypes::findOrFail($id);
        $documenttypes->type_name = $request->type_name;
        $documenttypes->description = $request->description;
        $documenttypes->save();

        flash(translate('Document Types has been updated successfully'))->success();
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
        // DocumentTypes::find($id)->delete();

        $documenttypes = DocumentTypes::findOrFail($id);
        $documenttypes->delete();
        // DocumentTypes::destroy($id);

        //return back();

        flash(translate('Document Types has been deleted successfully'))->success();
        return redirect()->route('documenttypes.index');
    }

}
<?php

namespace App\Http\Controllers;


use App\Models\DocumentTypes;
use Illuminate\Http\Request;
use App\Models\LandDocuments;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cache;

class LandDocumentsController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_documents'])->only('index');
        $this->middleware(['permission:add_documents'])->only('create');
        $this->middleware(['permission:edit_documents'])->only('edit');
        $this->middleware(['permission:delete_documents'])->only('destroy');

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    // public function index(Request $request)
    // {
    //     $sort_search = null;
    //     $landdocument_queries = LandDocuments::query();

    //     if ($request->has('search')) {
    //         $sort_search = $request->search;
    //         $landdocument_queries = $landdocument_queries->where('document_no', 'like', '%' . $sort_search . '%');
    //     }

    //     $landdocuments = $landdocument_queries->orderBy('document_no', 'desc')->get();

    //     return view('backend.landdocuments.index', compact('landdocuments', 'sort_search'));
    // }
    // Display all documents
    public function index()
    {
        // Get all land documents
        $landdocuments = LandDocuments::all();

        // Pass to Blade view
        return view('backend.landdocuments.index', compact('landdocuments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $document_types = DocumentTypes::orderBy('type_name', 'asc')->get();
        return view('backend.landdocuments.create', compact('document_types'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        // Create a new LandDocuments instance
        //dd( $request->all());
        // dd($request->land_share);
        $landdocument = new LandDocuments();
        $landdocument->document_no = $request->document_no;
        $landdocument->document_date = $request->document_date;
        $landdocument->document_type_id = is_array($request->document_type_id) ? implode(',', $request->document_type_id) : $request->document_type_id;
        $landdocument->doner_name = is_array($request->doner_name) ? implode(',', $request->doner_name) : $request->doner_name;
        $landdocument->donor_info = is_array($request->donor_info) ? implode(',', $request->donor_info) : $request->donor_info;
        $landdocument->recipient_name = is_array($request->recipient_name) ? implode(',', $request->recipient_name) : $request->recipient_name;
        $landdocument->recipient_info = is_array($request->recipient_info) ? implode(',', $request->recipient_info) : $request->recipient_info;
        $landdocument->mouza = is_array($request->mouza) ? implode(',', $request->mouza) : $request->mouza;
        $landdocument->jl_no = is_array($request->jl_no) ? implode(',', $request->jl_no) : $request->jl_no;
        $landdocument->khatian_no = is_array($request->khatian_no) ? implode(',', $request->khatian_no) : $request->khatian_no;
        $landdocument->dag_no = is_array($request->dag_no) ? implode(',', $request->dag_no) : $request->dag_no;
        $landdocument->land_class = is_array($request->land_class) ? implode(',', $request->land_class) : $request->land_class;
        $landdocument->land_value = is_array($request->land_value) ? implode(',', $request->land_value) : $request->land_value;
        $landdocument->shoto_onsho = is_array($request->shoto_onsho) ? implode(',', $request->shoto_onsho) : $request->shoto_onsho;
        $landdocument->land_share = is_array($request->land_share) ? implode(',', $request->land_share) : $request->land_share;
        $landdocument->deed_copy_path = $request->deed_copy_path;
        $landdocument->remarks = $request->remarks;

        // ✅ Handle PDF upload
        if ($request->hasFile('document_pdf')) {
            $file = $request->file('document_pdf');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('land_documents', $filename, 'public');
            $landdocument->document_pdf = $filePath;
        }

        // Save the data to the database
        $landdocument->save();

        // Flash success message and redirect
        flash(translate('Land Documents has been inserted successfully'))->success();
        return redirect()->route('landdocuments.index');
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
    public function edit(Request $request, $id)
    {
        // $lang = $request->lang;
        $landdocument = LandDocuments::findOrFail($id);
        $document_types = DocumentTypes::orderBy('type_name', 'asc')->get();
        // dd($landdocument->document_pdf);
        return view('backend.landdocuments.edit', compact('landdocument', 'document_types'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        // Check if the new mouza already exists in other records

        //dd( $request->all());
        $landdocument = LandDocuments::findOrFail($id);
        $landdocument->document_no = $request->document_no;
        $landdocument->document_date = $request->document_date;
        $landdocument->document_type_id = is_array($request->document_type_id) ? implode(',', $request->document_type_id) : $request->document_type_id;
        $landdocument->doner_name = is_array($request->doner_name) ? implode(',', $request->doner_name) : $request->doner_name;
        $landdocument->donor_info = is_array($request->donor_info) ? implode(',', $request->donor_info) : $request->donor_info;
        $landdocument->recipient_name = is_array($request->recipient_name) ? implode(',', $request->recipient_name) : $request->recipient_name;
        $landdocument->recipient_info = is_array($request->recipient_info) ? implode(',', $request->recipient_info) : $request->recipient_info;
        $landdocument->mouza = is_array($request->mouza) ? implode(',', $request->mouza) : $request->mouza;
        $landdocument->jl_no = is_array($request->jl_no) ? implode(',', $request->jl_no) : $request->jl_no;
        $landdocument->khatian_no = is_array($request->khatian_no) ? implode(',', $request->khatian_no) : $request->khatian_no;
        $landdocument->dag_no = is_array($request->dag_no) ? implode(',', $request->dag_no) : $request->dag_no;
        $landdocument->land_class = is_array($request->land_class) ? implode(',', $request->land_class) : $request->land_class;
        $landdocument->land_value = is_array($request->land_value) ? implode(',', $request->land_value) : $request->land_value;
        $landdocument->shoto_onsho = is_array($request->shoto_onsho) ? implode(',', $request->shoto_onsho) : $request->shoto_onsho;
        $landdocument->land_share = is_array($request->land_share) ? implode(',', $request->land_share) : $request->land_share;
        $landdocument->deed_copy_path = $request->deed_copy_path;
        $landdocument->remarks = $request->remarks;

        // ✅ Your file upload & update code
        if ($request->hasFile('document_pdf')) {
            // Delete old file if it exists
            if ($landdocument->document_pdf && Storage::disk('public')->exists($landdocument->document_pdf)) {
                Storage::disk('public')->delete($landdocument->document_pdf);
            }

            // Store the new file
            $file = $request->file('document_pdf');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('land_documents', $filename, 'public'); // Saved to storage/app/public/land_documents

            $landdocument->document_pdf = $filePath;
        }

        $landdocument->save();

        flash(translate('Land Documents has been updated successfully'))->success();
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
        // LandDocuments::find($id)->delete();

        $landdocuments = LandDocuments::findOrFail($id);
        $landdocuments->delete();
        // LandDocuments::destroy($id);

        //return back();

        flash(translate('Land Documents has been deleted successfully'))->success();
        return redirect()->route('landdocuments.index');
    }

    // public function bulkUpload(Request $request)


    // public function bulk_upload(Request $request)
//     {
//         if($request->hasFile('bulk_file')){
//             Excel::import(new LandDocumentsImport, request()->file('bulk_file'));
//         }
//         flash(translate('Land records imported successfully'))->success();
//         return back();
//     }

}
<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\LandRecords;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\LandRecordsImport;



use Illuminate\Support\Str;
use Cache;

class LandRecordsController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_landrecords'])->only('index');
        $this->middleware(['permission:add_landrecords'])->only('create');
        $this->middleware(['permission:edit_landrecords'])->only('edit');
        $this->middleware(['permission:delete_landrecords'])->only('destroy');
     
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


public function index(Request $request)
{
    $sort_search = null;
    $landrecord_queries = LandRecords::query();

    if ($request->has('search')) {
        $sort_search = $request->search;
        $landrecord_queries = $landrecord_queries->where('owner_name', 'like', '%' . $sort_search . '%');
    }

    $landrecords = $landrecord_queries->orderBy('owner_name', 'desc')->paginate(15);

    return view('backend.landrecords.index', compact('landrecords', 'sort_search'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
{
    return view('backend.landrecords.create');
}
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd(args: args: $request->all());
        $landrecord = new LandRecords();
        $landrecord->document_number = $request->document_number;
        $landrecord->deed_date = $request->deed_date;
        $landrecord->type_of_deed = $request->type_of_deed;
        $landrecord->registry_office = $request->registry_office;
        $landrecord->owner_name = $request->owner_name;
        $landrecord->owner_address = $request->owner_address;
        $landrecord->owner_phone = $request->owner_phone;
        $landrecord->owner_email = $request->owner_email;
        $landrecord->possession_status = $request->possession_status;
        $landrecord->district = $request->district;
        $landrecord->upazila = $request->upazila;
        $landrecord->union_or_ward = $request->union_or_ward;
        $landrecord->village_or_area = $request->village_or_area;
        $landrecord->mouza = $request->mouza;
        $landrecord->jl_number = $request->jl_number;
        $landrecord->khatian_number = $request->khatian_number;
        $landrecord->dag_number = $request->dag_number;
        $landrecord->mutation_number = $request->mutation_number;
        $landrecord->last_tax_paid = $request->last_tax_paid;
        $landrecord->tax_number = $request->tax_number;
        $landrecord->current_usage = $request->current_usage;
        $landrecord->development_status = $request->development_status;
        $landrecord->deed_copy_path = $request->deed_copy_path;
        $landrecord->mutation_certificate_path = $request->mutation_certificate_path;
        $landrecord->site_photo_path = $request->site_photo_path;
        $landrecord->comments = $request->comments;

        $landrecord->save();

        flash(translate('Land Record has been inserted successfully'))->success();
        return redirect()->route('landrecords.index');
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
        $landrecord = LandRecords::findOrFail($id);
        // dd($landrecord->deed_copy_path);
        return view('backend.landrecords.edit', compact( 'landrecord'));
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
        $landrecord = LandRecords::findOrFail($id);
        $landrecord->document_number = $request->document_number;
        $landrecord->deed_date = $request->deed_date;
        $landrecord->type_of_deed = $request->type_of_deed;
        $landrecord->registry_office = $request->registry_office;
        $landrecord->owner_name = $request->owner_name;
        $landrecord->owner_address = $request->owner_address;
        $landrecord->owner_phone = $request->owner_phone;
        $landrecord->owner_email = $request->owner_email;
        $landrecord->possession_status = $request->possession_status;
        $landrecord->district = $request->district;
        $landrecord->upazila = $request->upazila;
        $landrecord->union_or_ward = $request->union_or_ward;
        $landrecord->village_or_area = $request->village_or_area;
        $landrecord->mouza = $request->mouza;
        $landrecord->jl_number = $request->jl_number;
        $landrecord->khatian_number = $request->khatian_number;
        $landrecord->dag_number = $request->dag_number;
        $landrecord->mutation_number = $request->mutation_number;
        $landrecord->last_tax_paid = $request->last_tax_paid;
        $landrecord->tax_number = $request->tax_number;
        $landrecord->current_usage = $request->current_usage;
        $landrecord->development_status = $request->development_status;
        $landrecord->deed_copy_path = $request->deed_copy_path;
        $landrecord->mutation_certificate_path = $request->mutation_certificate_path;
        $landrecord->site_photo_path = $request->site_photo_path;
        $landrecord->comments = $request->comments;

        $landrecord->save();
        flash(translate('Land Records has been updated successfully'))->success();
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
        // LandRecords::find($id)->delete();

        $landrecords = LandRecords::findOrFail($id);
        $landrecords->delete();
        // LandRecords::destroy($id);

        //return back();

        flash(translate('Land Records has been deleted successfully'))->success();
        return redirect()->route('landrecords.index');
    }

// public function bulkUpload(Request $request)


public function bulk_upload(Request $request)
    {
        if($request->hasFile('bulk_file')){
            Excel::import(new LandRecordsImport, request()->file('bulk_file'));
        }
        flash(translate('Land records imported successfully'))->success();
        return back();
    }

}
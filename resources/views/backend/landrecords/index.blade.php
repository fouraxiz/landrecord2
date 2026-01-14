@extends('backend.layouts.app')

@section('content')

<style>
    #csv-preview table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 10px;
    }
    #csv-preview th, #csv-preview td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: left;
    }
    #csv-preview th {
        background-color: #007bff; /* Bootstrap blue */
        color: white;
    }
    #csv-preview tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>


<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">All Lands Records</h1>
        </div>
        @can('add_landrecords')
            <div class="col-md-6 text-md-right">
                <a href="{{ route('landrecords.create') }}" class="btn btn-circle btn-info">
                    <span>Add NewLands Records</span>
                </a>
            </div>
        @endcan
    </div>
</div>
<div class="card">
  <div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6"><strong>Upload Land Records File</strong></h5>
    </div>
    <div class="card-body">
        <!-- <form class="form-horizontal" action="{{ route('bulk_landrecord_upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Select CSV File</label>
                <div class="col-sm-9">
                    <div class="custom-file" data-type="csv">
                        <label class="custom-file-label" for="bulk_file" aria-label="file example">Choose file</label>
                        <input type="file" id="bulk_file" name="bulk_file" class="custom-file-input" required>
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>
            </div>
            <div class="form-group mb-0 text-right">
                <button type="submit" class="btn btn-info">Upload CSV</button>
            </div>
        </form> -->
@if ($errors->has('bulk_file'))
    <div class="alert alert-danger">
        {{ $errors->first('bulk_file') }}
    </div>
@endif
    <form class="form-horizontal" action="{{ route('bulk_landrecord_upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Select CSV File</label>
            <div class="col-sm-9">
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="bulk_file" name="bulk_file" accept=".csv" required>
                    <label class="custom-file-label" for="bulk_file">Choose file</label>
                </div>
                <div id="csv-preview" style="margin-top: 20px;"></div>
            </div>
        </div>
        <div class="form-group mb-0 text-right">
            <button type="submit" class="btn btn-info">Upload CSV</button>
        </div>
    </form>

    </div>
</div>
    </div>
<div class="card">
    <div class="card-header d-block d-md-flex">
        <h5 class="mb-0 h6">Lands Records</h5>
        <form class="" id="sort_landrecords" action="" method="GET">
            <div class="box-inline pad-rgt pull-left">
                <div class="" style="min-width: 200px;">
                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th data-breakpoints="lg">#</th>
                    <th>{{'Document Number'}}</th>
                    <th data-breakpoints="lg">{{'Deed date'}}</th>
                    <th data-breakpoints="lg">{{'Type of deed'}}</th>
                    <th data-breakpoints="lg">{{'Owner name'}}</th>
                    <th data-breakpoints="lg">{{'Owner Address'}}</th>
                    <!-- @if(get_setting('seller_commission_type') == 'landrecord_based')
                        <th data-breakpoints="lg">{{translate('Commission')}}</th>
                    @endif -->
                    <th width="10%" class="text-right">Options</th>
                </tr>
            </thead>
                   <tbody>
                    @foreach($landrecords as $key => $landrecord)
                        <tr>
                            <td>{{ ($key+1) + ($landrecords->currentPage() - 1)*$landrecords->perPage() }}</td>
                            <td>{{ $landrecord->document_number }}</td>
                            <td>{{ $landrecord->deed_date}}</td>
                            <td>{{ $landrecord->type_of_deed}}</td>
                            <td>{{ $landrecord->owner_name}}</td>
                            <td>{{ $landrecord->owner_address}}</td>
                            <td class="text-right">
                            @can('edit_landrecords')
                                <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('landrecords.edit', ['id'=>$landrecord->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                    <i class="las la-edit"></i>
                                </a>
                            @endcan
                             @can('delete_landrecords')
                                <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('landrecords.destroy', $landrecord->id)}}" title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                                </a>
                            @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $landrecords->appends(request()->input())->links() }}
        </div>
    </div>
</div>
@endsection


@section('modal')
@include('modals.delete_modal')
@endsection


@section('script')
    <script type="text/javascript">
        function update_featured(el){

            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('landrecords.featured') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Featured landrecords updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }
    </script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('bulk_file');
    const previewDiv = document.getElementById('csv-preview');

    fileInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const label = e.target.nextElementSibling;
        label.textContent = file?.name || 'Choose file';

        if (file && file.name.endsWith('.csv')) {
            const reader = new FileReader();
            reader.onload = function (event) {
                const lines = event.target.result.split('\n').slice(0, 5); // Show first 5 rows
                const table = document.createElement('table');
                table.border = '1';
                lines.forEach(line => {
                    const row = document.createElement('tr');
                    line.split(',').forEach(cell => {
                        const td = document.createElement('td');
                        td.textContent = cell;
                        row.appendChild(td);
                    });
                    table.appendChild(row);
                });
                previewDiv.innerHTML = '';
                previewDiv.appendChild(table);
            };
            reader.readAsText(file);
        } else {
            previewDiv.innerHTML = '<p style="color:red;">Please select a valid CSV file.</p>';
        }
    });
});
</script>


@endsection

@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 mx-auto mt-5">
        <div class="card shadow-lg">
            <div class="card-header justify-content-center">
                <h6 class="mb-0">{{ translate('Toggle Section') }}</h6>
            </div>
            <div class="card-body">
                <form action="{{route('toggle.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Title') }}</label>
                        <div class="col-md-8">
                            <input type="text" name="title" class="form-control" value="{{old('title',$toggle->title ?? '')}}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Description') }}</label>
                        <div class="col-md-8">
                            <textarea name="description" rows="3" class="tinyEditor" required>{{$toggle->description ?? ''}}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">
                            {{ translate('Upload Images') }}
                        </label>

                        <div class="col-md-8">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control">{{ translate('Choose image') }}</div>
                                <input type="hidden" name="images" class="selected-files" value="{{ $toggle->images ?? '' }}">
                            </div>
                            <div class="file-preview box sm">

                            </div>
                        </div>

                        <div class="mt-4 text-right">
                            <button type="submit" class="btn btn-primary w-230px btn-md rounded-2 fs-14 fw-700 shadow-primary">
                                {{ translate('save') }}
                            </button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection
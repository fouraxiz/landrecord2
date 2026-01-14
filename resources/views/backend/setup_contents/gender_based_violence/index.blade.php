@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 mx-auto mt-5">
        <div class="card shadow-lg">
            <div class="card-header justify-content-center">
                <h6 class="mb-0">{{ translate('Gender Based Violence Page') }}</h6>
            </div>
            <div class="card-body">
                <form action="{{route('gender_based_violence.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Title') }}</label>
                        <div class="col-md-8">
                            <input type="text" name="title" class="form-control" value="{{old('title',$gender_based_violence->title ?? '')}}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Description') }}</label>
                        <div class="col-md-8">
                            <textarea name="description" rows="3" class="tinyEditor" required>{{$gender_based_violence->description ?? ''}}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">
                            {{ translate('Upload Images') }}
                            <i class="las la-info-circle ml-1 mt-1" data-toggle="tooltip" data-placement="right" title="First image will be featured"></i>
                        </label>

                        <div class="col-md-8">
                            <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose images') }}</div>
                                <input type="hidden" name="images" class="selected-files" value="{{ $gender_based_violence->images ?? '' }}">

                            </div>

                            <div class="file-preview box sm">

                            </div>
                        </div>
                    </div>



                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('YouTube Video Links') }}</label>
                        <div class="col-md-9 youtube-links">
                            @php
                            $videoLinks = old('video_links', isset($gender_based_violence->video_links)
                            ? (is_array($gender_based_violence->video_links)
                            ? $gender_based_violence->video_links
                            : json_decode($gender_based_violence->video_links, true))
                            : ['']);
                            @endphp

                            @foreach($videoLinks as $key => $videoLink)
                            <div class="row gutters-5 mt-2 align-items-start">
                                <div class="col-10">
                                    <input
                                        type="url"
                                        class="form-control mb-2"
                                        name="video_links[]"
                                        placeholder="https://www.youtube.com/watch?v=..."
                                        value="{{ old('video_links.' . $key, $videoLink) }}">
                                </div>
                                <div class="col-2 d-flex">
                                    @if($key == 0)
                                    <button
                                        type="button"
                                        class="btn btn-icon btn-circle btn-success btn-sm mt-1"
                                        data-toggle="add-more"
                                        data-content='
                                <div class="row gutters-5 mt-2 align-items-start"> 
                                    <div class="col-10">
                                        <input type="url" class="form-control mb-2" name="video_links[]" placeholder="https://www.youtube.com/watch?v=..." required>
                                    </div>
                                    <div class="col-2 d-flex">
                                        <button type="button" class="btn btn-icon btn-circle btn-sm btn-soft-danger mt-1" data-toggle="remove-parent" data-parent=".row">
                                            <i class="las la-times"></i>
                                        </button>
                                    </div>
                                </div>'
                                        data-target=".youtube-links">
                                        <i class="las la-plus"></i>
                                    </button>
                                    @else
                                    <button
                                        type="button"
                                        class="btn btn-icon btn-circle btn-sm btn-soft-danger mt-1"
                                        data-toggle="remove-parent"
                                        data-parent=".row">
                                        <i class="las la-times"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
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
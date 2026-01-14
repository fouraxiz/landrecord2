@extends('backend.layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center align-items-stretch">
    <h3 class="mb-0">{{ translate('FAQ Page') }}</h3>
</div>


<div class="row">

    <div class="col-md-12 mx-auto mt-5">
        <div class="card shadow-lg">
            <div class="card-header justify-content-between align-items-center">
                <h6 class="mb-0">{{ translate('FAQ List') }}</h6>

                <!-- Add New FAQ Modal Trigger -->
                <a href="javascript:void(0);" data-toggle="modal" data-target="#addFaqModal">
                    <span class="btn btn-primary btn-sm d-flex align-items-center rounded-2">
                        <span class="fw-500 mx-2 mr-0 d-none d-md-block">{{ translate('Add New') }}</span>
                        <i class="las fs-18 la-plus"></i>
                    </span>
                </a>

                <!-- Add FAQ Modal -->
                <div class="modal fade" id="addFaqModal" tabindex="-1" role="dialog" aria-labelledby="addFaqModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content rounded-lg overflow-hidden">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="addFaqModalLabel">{{ translate('Add New FAQ') }}</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="{{ route('faq.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label">{{ translate('Question') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="title" class="form-control" value="{{ old('title', $user_guide->title ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label">{{ translate('Answer') }}</label>
                                        <div class="col-md-9">
                                            <textarea name="description" rows="3" class="form-control" required>{{ old('description', $user_guide->description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary rounded-2" data-dismiss="modal">{{ translate('Close') }}</button>
                                    <button type="submit" class="btn btn-primary rounded-2">{{ translate('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $serial = 1; @endphp
                        @foreach($faqs as $faq)
                        <tr>
                            <td scope="row">{{ $serial++ }}</td>
                            <td>{{ $faq->title }}</td>
                            <td>{{ $faq->description }}</td>
                            <td class="text-right">
                                <a href="javascript:void(0);"
                                    class="btn btn-success btn-icon btn-circle btn-sm text-light editFaqBtn"
                                    data-id="{{ $faq->id }}"
                                    data-title="{{ $faq->title }}"
                                    data-description="{{ $faq->description }}"
                                    title="Edit">
                                    <i class="las la-edit"></i>
                                </a>

                                <a href="{{ route('faq.delete', $faq->id) }}" class="btn btn-danger btn-icon btn-circle btn-sm text-light"
                                    onclick="return confirm('Are you sure you want to delete this FAQ?');"
                                    title="Delete">
                                    <i class="las la-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editFaqModal" tabindex="-1" role="dialog" aria-labelledby="editFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content rounded-lg overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">{{ translate('Edit FAQ') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editFaqForm" method="POST">
                @csrf
                
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Question') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="title" id="editFaqTitle" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Answer') }}</label>
                        <div class="col-md-9">
                            <textarea name="description" id="editFaqDescription" rows="3" class="form-control" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-2" data-dismiss="modal">{{ translate('Close') }}</button>
                    <button type="submit" class="btn btn-primary rounded-2">{{ translate('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection

@section('script')
<script>
    $(document).on('click', '.editFaqBtn', function () {
        let id = $(this).data('id');
        let title = $(this).data('title');
        let description = $(this).data('description');

        // Fill input fields
        $('#editFaqTitle').val(title);
        $('#editFaqDescription').val(description);

        // Replace placeholder in route with actual ID
        let actionUrl = "{{ route('faq.update', ['id' => '__id__']) }}";
        actionUrl = actionUrl.replace('__id__', id);
        $('#editFaqForm').attr('action', actionUrl);

        // Show the modal
        $('#editFaqModal').modal('show');
    });
</script>
@endsection
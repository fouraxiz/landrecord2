@extends('backend.layouts.app')

@section('content')


<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">দলিল প্রকৃতি ফর্ম (Nature of the Document Form)</h4>
    </div>

    <div class="card-body">
      <form class="needs-validation" novalidate action="{{ route('documenttypes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Section: দলিলের প্রকৃতি -->
  <div class="mb-4">
    <label for="type_name" class="form-label">দলিলের প্রকৃতি (Nature of the Deed)</label>
    <input
        type="text"
        name="type_name"
        id="type_name"
        class="form-control"
        value="{{ old('type_name') }}">
        <!-- <div class="invalid-feedback">
            {{ $errors->first('type_name') }}
        </div> -->

    <!-- @if ($errors->has('type_name'))
        <div class="invalid-feedback">
            {{ $errors->first('type_name') }}
        </div>
    @else
        <div class="invalid-feedback">
            দয়া করে দলিলের প্রকৃতি প্রদান করুন।
        </div>
    @endif -->
</div>
        <!-- Section: বিবরণ -->
        <div class="mb-4">
          <label for="description" class="form-label">বিবরণ (Description)</label>
          <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <!-- Submit Button -->
        <div class="text-end">
          <button type="submit" class="btn btn-success">সংরক্ষণ করুন (save)</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap Form Validation Script -->
<script>
  (function () {
    'use strict'

    var forms = document.querySelectorAll('.needs-validation')

    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }

          form.classList.add('was-validated')
        }, false)
      })
  })();
</script>

@endsection

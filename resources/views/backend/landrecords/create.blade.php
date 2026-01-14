@extends('backend.layouts.app')

@section('content')

<div class="container mt-5">
  <h2 class="mb-4">Land Information Form</h2>
  <form class="needs-validation" novalidate action="{{ route('landrecords.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Section 1: Basic Document Info -->
    <h4>Basic Document Info</h4>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Document Number</label>
        <input type="number" id="document_number" name="document_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the Document Number.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Deed Date</label>
        <input type="date" id="deed_date" name="deed_date" class="form-control" required>
        <div class="invalid-feedback">Please provide the Deed Date.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Type of Deed</label>
        <input type="text" id="type_of_deed" name="type_of_deed" class="form-control" required>
        <div class="invalid-feedback">Please provide the Type of Deed.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Registry Office</label>
        <input type="text" id="registry_office" name="registry_office" class="form-control" required>
        <div class="invalid-feedback">Please provide the Registry Office.</div>
      </div>
    </div>

    <hr>

    <!-- Section 2: Owner & Possession Info -->
    <h4>Owner & Possession Info</h4>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Owner Name</label>
        <input type="text" id="owner_name" name="owner_name" class="form-control" required>
        <div class="invalid-feedback">Please provide the Owner Name.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Owner Address</label>
        <input type="text" id="owner_address" name="owner_address" class="form-control" required>
        <div class="invalid-feedback">Please provide the Owner Address.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Owner Phone</label>
        <input type="number" id="owner_phone" name="owner_phone" class="form-control" required>
        <div class="invalid-feedback">Please provide the Owner Phone.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Owner Email</label>
        <input type="email" id="owner_email" name="owner_email" class="form-control" required>
        <div class="invalid-feedback">Please provide the Owner Email.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Possession Status</label>
        <input type="text" id="possession_status" name="possession_status" class="form-control" required>
        <div class="invalid-feedback">Please provide the Possession Status.</div>
      </div>
    </div>

    <hr>

    <!-- Section 3: Location Details -->
    <h4>Land Location Details</h4>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">District</label>
        <input type="text" id="district" name="district" class="form-control" required>
        <div class="invalid-feedback">Please provide the District.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Upazila / Thana</label>
        <input type="text" id="upazila" name="upazila" class="form-control" required>
        <div class="invalid-feedback">Please provide the Upazila / Thana.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Union / Ward</label>
        <input type="text" id="union_or_ward" name="union_or_ward" class="form-control" required>
        <div class="invalid-feedback">Please provide the Union / Ward.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Village / Area</label>
        <input type="text" id="village_or_area" name="village_or_area" class="form-control" required>
        <div class="invalid-feedback">Please provide the Village / Area.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Mouza</label>
        <input type="text" id="mouza" name="mouza" class="form-control" required>
        <div class="invalid-feedback">Please provide the Mouza.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">J.L. Number</label>
        <input type="number" id="jl_number" name="jl_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the J.L. Number.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Khatian Number</label>
        <input type="number" id="khatian_number" name="khatian_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the Khatian Number.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Dag Number</label>
        <input type="number" id="dag_number" name="dag_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the Dag Number.</div>
      </div>
    </div>

    <hr>

    <!-- Section 4: Legal Info -->
    <h4>Legal & Administrative Info</h4>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Mutation Number</label>
        <input type="number" id="mutation_number" name="mutation_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the Mutation Number.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Last Tax Paid</label>
        <input type="date" id="last_tax_paid" name="last_tax_paid" class="form-control" required>
        <div class="invalid-feedback">Please provide the Last Tax Paid date.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tax Number</label>
        <input type="number" id="tax_number" name="tax_number" class="form-control" required>
        <div class="invalid-feedback">Please provide the Tax Number.</div>
      </div>
    </div>

    <hr>

    <!-- Section 5: Use and Development -->
    <h4>Land Use & Development</h4>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Current Usage</label>
        <input type="text" id="current_usage" name="current_usage" class="form-control" required>
        <div class="invalid-feedback">Please provide the Current Usage.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Development Status</label>
        <input type="text" id="development_status" name="development_status" class="form-control" required>
        <div class="invalid-feedback">Please provide the Development Status.</div>
      </div>
    </div>

    <hr>

    <!-- Section 6: Media & Files -->
    <h4>Attachments</h4>
    <div class="mb-3 row">
      <label class="col-md-3 col-form-label">Upload Deed Copy</label>
      <div class="col-md-9">
        <div class="input-group" data-toggle="aizuploader" data-type="image">
          <div class="input-group-prepend">
            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
          </div>
          <div class="form-control file-amount">Choose File</div>
          <input type="hidden" name="deed_copy_path" class="selected-files" required>
          <div class="invalid-feedback">Please provide the Upload Deed Copy.</div>
        </div>
        <div class="file-preview box sm"></div>
        <small class="text-muted">Minimum dimensions required: 150px width X 150px height.</small>
      </div>
    </div>

    <div class="mb-3 row">
      <label class="col-md-3 col-form-label">Upload Mutation Certificate</label>
      <div class="col-md-9">
        <div class="input-group" data-toggle="aizuploader" data-type="image">
          <div class="input-group-prepend">
            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
          </div>
          <div class="form-control file-amount">Choose File</div>
          <input type="hidden" name="mutation_certificate_path" class="selected-files" required>
          <div class="invalid-feedback">Please provide the Upload Mutation Certificate.</div>
        </div>
        <div class="file-preview box sm"></div>
        <small class="text-muted">Minimum dimensions required: 150px width X 150px height.</small>
      </div>
    </div>

    <div class="mb-3 row">
      <label class="col-md-3 col-form-label">Upload Site Photo</label>
      <div class="col-md-9">
        <div class="input-group" data-toggle="aizuploader" data-type="image">
          <div class="input-group-prepend">
            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
          </div>
          <div class="form-control file-amount">Choose File</div>
          <input type="hidden" name="site_photo_path" class="selected-files" required>
          <div class="invalid-feedback">Please provide the Upload Site Photo.</div>
        </div>
        <div class="file-preview box sm"></div>
        <small class="text-muted">Minimum dimensions required: 150px width X 150px height.</small>
      </div>
    </div>

    <hr>

    <!-- Section 7: Comments & Submission -->
    <div class="mb-3">
      <label class="form-label">Comments</label>
      <textarea id="comments" name="comments" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
  </form>
</div>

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

  document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('bulk_file');
        fileInput.addEventListener('change', function (e) {
            const fileName = e.target.files[0]?.name || 'Choose file';
            const label = e.target.nextElementSibling;
            label.textContent = fileName;
        });
    });
</script>

@endsection

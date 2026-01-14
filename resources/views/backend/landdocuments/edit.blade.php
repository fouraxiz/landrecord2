@extends('backend.layouts.app')

@section('content')

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">জমির দলিল ফর্ম হালনাগাদ (Update Land Document Form)</h4>
    </div>

    <div class="card-body">
      <form class="needs-validation" novalidate action="{{ route('landdocuments.update', $landdocument->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <!-- Section 1: Basic Document Info -->
        <h5 class="mb-3">দলিলের প্রাথমিক তথ্য (Basic Document Info)</h5>
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label">দলিল নং (Deed Number)</label>
            <input type="number" value="{{ $landdocument->document_no }}" name="document_no" class="form-control" placeholder="দলিল নং (Deed Number)">
            <!-- <div class="invalid-feedback">দয়া করে দলিল নং প্রদান করুন।</div> -->
          </div>
          <div class="col-md-6">
            <label class="form-label">তারিখ</label>
            <input type="date" value="{{ $landdocument->document_date }}" name="document_date" class="form-control">
            <!-- <div class="invalid-feedback">দয়া করে তারিখ প্রদান করুন।</div> -->
          </div>
          <!-- <div class="col-md-4">
            <label class="form-label">দলিলের প্রকৃতি (Nature of the Deed)</label>
            <select class="form-control aiz-selectpicker mb-2 mb-md-0" name="document_type_id">
              <option disabled {{ !$landdocument->document_type_id ? 'selected' : '' }}>ধরণ নির্বাচন করুন</option>
              @foreach ($document_types as $type)
                <option value="{{ $type->id }}" {{ old('document_type_id', $landdocument->document_type_id) == $type->id ? 'selected' : '' }}>
                  {{ $type->type_name }}
                </option>
              @endforeach
            </select>
            <div class="invalid-feedback">দয়া করে দলিলের প্রকৃতি নির্বাচন করুন।</div>
          </div> -->
          <div class="col-md-12">
            <label class="form-label">দলিলের প্রকৃতি (Nature of the Deed)</label>
            <div id="document-type-wrapper">
                @php
                    $documentTypeIds = old('document_type_id') ?? (isset($landdocument) ? explode(',', $landdocument->document_type_id) : ['']);
                @endphp
                @foreach((array) $documentTypeIds as $selectedId)
                    <div class="input-group mb-2">
                        <select class="form-control aiz-selectpicker" name="document_type_id[]">
                            <option disabled {{ $selectedId == '' ? 'selected' : '' }} value="">ধরণ নির্বাচন করুন (Select Type)</option>
                            @foreach ($document_types as $document_type)
                                <option value="{{ $document_type->id }}" {{ $selectedId == $document_type->id ? 'selected' : '' }}>
                                    {{ $document_type->type_name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-danger remove-document-type">Remove</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-success" id="add-document-type">➕ Add More</button>
        </div>
        </div>
        <br>
        <!-- <hr> -->

        <!-- Section 2: Owner & Possession Info -->
        <!-- <h5 class="mb-3">মালিকানা ও হস্তান্তর তথ্য (Owner & Possession Info)</h5> -->
        <div class="g-4">
          <div class="mb-3">
          <label class="form-label">দাতা নাম (Donor Name)</label>
          <div id="donor-wrapper">
              @php
                  $donorList = old('doner_name') 
                      ?? (isset($landdocument) ? explode(',', $landdocument->doner_name) : ['']);
              @endphp

              @foreach($donorList as $donor)
                  <div class="input-group mb-2">
                      <input type="text" name="doner_name[]" class="form-control" value="{{ $donor }}" placeholder="দাতা নাম (Donor Name)">
                      <button type="button" class="btn btn-danger remove-donor">Remove</button>
                  </div>
              @endforeach
          </div>

          <button type="button" class="btn btn-sm btn-success" id="add-donor">➕ Add More</button>
      </div>

          {{-- Donor Info --}}
<div class="mb-3">
    <label class="form-label">দাতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Donor and NID/Passport No./Birth Registration No.)</label>
    <div id="donor-info-wrapper">
        @php
            $donorInfos = old('donor_info') ?? (isset($landdocument) ? explode(',', $landdocument->donor_info) : ['']);
        @endphp
        @foreach((array) $donorInfos as $info)
            <div class="input-group mb-2">
                <input type="text" name="donor_info[]" class="form-control" value="{{ $info }}" placeholder="দাতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Donor and NID/Passport No./Birth Registration No.)">
                <button type="button" class="btn btn-danger remove-donor-info">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success" id="add-donor-info">➕ Add More</button>
</div>

{{-- Recipient Name --}}
<div class="mb-3">
    <label class="form-label">গ্রহীতা নাম (Recipient Name)</label>
    <div id="recipient-name-wrapper">
        @php
            $recipientNames = old('recipient_name') ?? (isset($landdocument) ? explode(',', $landdocument->recipient_name) : ['']);
        @endphp
        @foreach((array) $recipientNames as $name)
            <div class="input-group mb-2">
                <input type="text" name="recipient_name[]" class="form-control" value="{{ $name }}" placeholder="গ্রহীতা নাম (Recipient Name)">
                <button type="button" class="btn btn-danger remove-recipient-name">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success" id="add-recipient-name">➕ Add More</button>
</div>

{{-- Recipient Info --}}
<div class="mb-3">
    <label class="form-label">গ্রহীতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Receiver and NID/Passport No./Birth Registration No.)</label>
    <div id="recipient-info-wrapper">
        @php
            $recipientInfos = old('recipient_info') ?? (isset($landdocument) ? explode(',', $landdocument->recipient_info) : ['']);
        @endphp
        @foreach((array) $recipientInfos as $info)
            <div class="input-group mb-2">
                <input type="text" name="recipient_info[]" class="form-control" value="{{ $info }}" placeholder="গ্রহীতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Receiver and NID/Passport No./Birth Registration No.)">
                <button type="button" class="btn btn-danger remove-recipient-info">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success" id="add-recipient-info">➕ Add More</button>
</div>

        

      <div class="row g-3">
        <div class="col-md-4 mt-3">
    <label for="mouza" class="form-label">মৌজা (Mouza - administrative land unit)</label>
    <div id="mouza-wrapper">
        @php
            $mouzas = old('mouza') ?? (isset($landdocument) ? explode(',', $landdocument->mouza) : ['']);
        @endphp
        @foreach((array) $mouzas as $mouza)
            <div class="input-group mb-2">
                <input type="text" name="mouza[]" class="form-control" value="{{ $mouza }}" placeholder="মৌজা (Mouza)">
                <button type="button" class="btn btn-danger remove-mouza">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success mt-2" id="add-mouza">➕ Add More</button>
        </div>

        <div class="col-md-4 mt-3">
    <label class="form-label">জে.এল নং (JL No.)</label>
    <div id="jl-no-wrapper">
        @php
            $jlNos = old('jl_no') ?? (isset($landdocument) ? explode(',', $landdocument->jl_no) : ['']);
        @endphp
        @foreach((array) $jlNos as $jl)
            <div class="input-group mb-2">
                <input type="text" name="jl_no[]" class="form-control" value="{{ $jl }}" placeholder="জে.এল নং (JL No.)">
                <button type="button" class="btn btn-danger remove-jl-no">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success mt-2" id="add-jl-no">➕ Add More</button>
</div>

<div class="col-md-4 mt-3">
    <label class="form-label">খতিয়ান নম্বর (Khatian Number)</label>
    <div id="khatian-no-wrapper">
        @php
            $khatianNos = old('khatian_no') ?? (isset($landdocument) ? explode(',', $landdocument->khatian_no) : ['']);
        @endphp
        @foreach((array) $khatianNos as $khatian)
            <div class="input-group mb-2">
                <input type="text" name="khatian_no[]" class="form-control" value="{{ $khatian }}" placeholder="খতিয়ান নম্বর (Khatian Number)">
                <button type="button" class="btn btn-danger remove-khatian-no">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-success mt-2" id="add-khatian-no">➕ Add More</button>
</div>

      </div>
        </div>
        <br>
        <div class="row g-2">
    <!-- Dag Number -->
    <div class="col-md-4">
        <label class="form-label">দাগ নম্বর (Dag Number - plot number)</label>
        <div id="dag-no-wrapper">
            @php
                $dag_Nos = old('dag_no') ?? (isset($landdocument) ? explode(',', $landdocument->dag_no) : ['']);
            @endphp
            @foreach((array) $dag_Nos as $dag)
                <div class="input-group mb-2">
                    <input type="text" name="dag_no[]" class="form-control" value="{{ $dag }}" placeholder="দাগ নম্বর (Dag Number - plot number)">
                    <button type="button" class="btn btn-danger remove-dag-no">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-success mt-2" id="add-dag-no">➕ Add More</button>
    </div>

    <!-- Land Class -->
    <div class="col-md-4">
        <label class="form-label">শ্রেণী (Class)</label>
        <div id="land-class-wrapper">
            @php
                $land_classes = old('land_class') ?? (isset($landdocument) ? explode(',', $landdocument->land_class) : ['']);
            @endphp
            @foreach((array) $land_classes as $class)
                <div class="input-group mb-2">
                    <input type="text" name="land_class[]" class="form-control" value="{{ $class }}" placeholder="শ্রেণী (Class)">
                    <button type="button" class="btn btn-danger remove-land-class">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-success mt-2" id="add-land-class">➕ Add More</button>
    </div>

    <!-- Land Value -->
    <div class="col-md-4">
        <label class="form-label">মূল্য (Value)</label>
        <div id="land-value-wrapper">
            @php
                $land_values = old('land_value') ?? (isset($landdocument) ? explode(',', $landdocument->land_value) : ['']);
            @endphp
            @foreach((array) $land_values as $value)
                <div class="input-group mb-2">
                    <input type="text" name="land_value[]" class="form-control" value="{{ $value }}" placeholder="মূল্য (Value)">
                    <button type="button" class="btn btn-danger remove-land-value">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-success mt-2" id="add-land-value">➕ Add More</button>
    </div>
     </div>
         <div class="row">
          <div class="col-md-6 mt-3">
            <label class="form-label">শতক / অযুতাংশ (Shotok / Ojutangsho)</label>
            <div id="shoto-wrapper">
                @php
                    $shoto_values = old('shoto_onsho') ?? (isset($landdocument) ? explode(',', $landdocument->shoto_onsho) : ['']);
                @endphp

                @foreach((array) $shoto_values as $value)
                    <div class="input-group mb-2">
                        <select name="shoto_onsho[]" class="form-control">
                            <option value="">-- নির্বাচন করুন --</option>
                            <option value="শতক" {{ $value == 'শতক' ? 'selected' : '' }}>শতক</option>
                            <option value="অযুতাংশ" {{ $value == 'অযুতাংশ' ? 'selected' : '' }}>অযুতাংশ</option>
                        </select>
                        <button type="button" class="btn btn-danger remove-btn">Remove</button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-sm btn-success mt-2" id="add-shoto-btn">➕ Add More</button>
        </div>

        <div class="col-md-6 mt-3">
            <label class="form-label">পরিমাণ (Amount - %/actual share)</label>
            <div id="land-share-wrapper">
                @php
                    $landShares = old('land_share') ?? (isset($landdocument) ? explode(',', $landdocument->land_share) : ['']);
                @endphp
                @foreach((array) $landShares as $share)
                    <div class="input-group mb-2">
                        <input type="text" name="land_share[]" class="form-control" value="{{ $share }}" placeholder="Amount - % or actual share">
                        <button type="button" class="btn btn-danger remove-land-share">Remove</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-success" id="add-land-share">➕ Add More</button>
        </div>

        </div>

        <hr>

  <div class="mb-2 mt-3">
    <label class="form-label">দলিলের পিডিএফ ফাইল আপলোড করুন (Upload Land Document PDF)</label>
    <input type="file" name="document_pdf" id="document_pdf" class="form-control" accept="application/pdf">
    <div class="form-text text-muted">শুধুমাত্র PDF ফাইল গ্রহণযোগ্য।</div>

    @if($landdocument->document_pdf)
        <div class="mt-3">
            <span>
                ফাইলের নাম: {{ basename($landdocument->document_pdf) }}
            </span>
        </div>
    @endif
    <br>
  </div>

   <div class="mb-3">
     @if ($landdocument->document_pdf)
    <a href="{{ asset('storage/app/public/' . $landdocument->document_pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary">
        পূর্বের ফাইল দেখুন (View Existing PDF)
    </a>
    @endif
   </div>
  <!-- Section 6: Media & Files -->
    <div class="mb-4 mt-3">
      <label class="col-md-3 col-form-label">Upload Deed Copy (ডিড কপি আপলোড করুন)</label>
      <div class="col-md-9">
        <div class="input-group" data-toggle="aizuploader" data-type="image">
          <div class="input-group-prepend">
            <div class="input-group-text bg-soft-secondary font-weight-medium">Choose File</div>
          </div>
          <div class="form-control file-amount">Choose File</div>
          <input type="hidden" name="deed_copy_path" class="selected-files" value="{{$landdocument->deed_copy_path}}">
          <!-- <div class="invalid-feedback">Please provide the Upload Deed Copy.</div> -->
        </div>
        <div class="file-preview box sm"></div>
        <small class="text-muted">Minimum dimensions required: 150px width X 150px height.</small>
      </div>
    </div>

        <!-- Section 4: Comments -->
        <div class="mb-3">
          <label class="form-label">মন্তব্য</label>
          <textarea name="remarks" class="form-control" rows="3">{{ $landdocument->remarks }}</textarea>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-success">হালনাগাদ করুন (Update)</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Form Validation Script -->
<!-- <script>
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
</script> -->

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        function setupDynamicFields(wrapperSelector, addBtnSelector, inputName, placeholder, removeClass) {
            const wrapper = document.querySelector(wrapperSelector);
            const addBtn = document.querySelector(addBtnSelector);

            addBtn.addEventListener('click', function () {
                const inputGroup = document.createElement('div');
                inputGroup.classList.add('input-group', 'mb-2');
                inputGroup.innerHTML = `
                    <input type="text" name="${inputName}[]" class="form-control" placeholder="${placeholder}">
                    <button type="button" class="btn btn-danger ${removeClass}">Remove</button>
                `;
                wrapper.appendChild(inputGroup);
            });

            wrapper.addEventListener('click', function (e) {
                if (e.target.classList.contains(removeClass)) {
                    e.target.closest('.input-group').remove();
                }
            });

            Sortable.create(wrapper, {
                animation: 150,
                handle: '.form-control',
            });
        }
        
        setupDynamicFields('#donor-wrapper', '#add-donor', 'doner_name', 'দাতা নাম (Donor Name)', 'remove-donor');
        setupDynamicFields('#donor-info-wrapper', '#add-donor-info', 'donor_info', 'দাতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Donor and NID/Passport No./Birth Registration No.)', 'remove-donor-info');
        setupDynamicFields('#recipient-name-wrapper', '#add-recipient-name', 'recipient_name', 'গ্রহীতা নাম (Recipient Name)', 'remove-recipient-name');
        setupDynamicFields('#recipient-info-wrapper', '#add-recipient-info', 'recipient_info', 'গ্রহীতা ও এন.আই.ডি/পাসপোর্ট নং/জন্ম নিবন্ধন নং (Receiver and NID/Passport No./Birth Registration No.)', 'remove-recipient-info');
        setupDynamicFields('#mouza-wrapper','#add-mouza','mouza','মৌজা (Mouza)','remove-mouza');
        setupDynamicFields('#jl-no-wrapper', '#add-jl-no', 'jl_no', 'জে.এল নং (JL No.)', 'remove-jl-no');
        setupDynamicFields('#khatian-no-wrapper', '#add-khatian-no', 'khatian_no', 'খতিয়ান নম্বর (Khatian Number)', 'remove-khatian-no');
        setupDynamicFields('#dag-no-wrapper', '#add-dag-no', 'dag_no', 'দাগ নম্বর (Dag Number - plot number)', 'remove-dag-no');
        setupDynamicFields('#land-class-wrapper', '#add-land-class', 'land_class', 'শ্রেণী (Class)', 'remove-land-class');
        setupDynamicFields('#land-value-wrapper', '#add-land-value', 'land_value', 'মূল্য (Value)', 'remove-land-value');
        setupDynamicFields('#land-share-wrapper', '#add-land-share', 'land_share', 'Amount - % or actual share', 'remove-land-share');
        
    });

     document.getElementById('add-document-type').addEventListener('click', function () {
        const wrapper = document.getElementById('document-type-wrapper');

        const newField = document.createElement('div');
        newField.classList.add('input-group', 'mb-2');
        newField.innerHTML = `
            <select class="form-control aiz-selectpicker" name="document_type_id[]">
                <option disabled selected value="">ধরণ নির্বাচন করুন (Select Type)</option>
                @foreach ($document_types as $document_type)
                    <option value="{{ $document_type->id }}">{{ $document_type->type_name }}</option>
                @endforeach
            </select>
            <button type="button" class="btn btn-danger remove-document-type">Remove</button>
        `;
        wrapper.appendChild(newField);

        $('.aiz-selectpicker').selectpicker('refresh');
    });

    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-document-type')) {
            e.target.parentElement.remove();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('shoto-wrapper');
    const addBtn = document.getElementById('add-shoto-btn');

    addBtn.addEventListener('click', function () {
        const newField = document.createElement('div');
        newField.classList.add('input-group', 'mb-2');

        newField.innerHTML = `
            <select name="shoto_onsho[]" class="form-control">
                <option value="">-- নির্বাচন করুন --</option>
                <option value="শতক">শতক</option>
                <option value="অযুতাংশ">অযুতাংশ</option>
            </select>
            <button type="button" class="btn btn-danger remove-btn">Remove</button>
        `;

        wrapper.appendChild(newField);
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-btn')) {
            e.target.closest('.input-group').remove();
        }
    });
});

</script>

@endsection

@extends('backend.layouts.app')

@section('content')

    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">All Documents</h1>
            </div>
            @can('add_documents')
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('landdocuments.create') }}" class="btn btn-primary">
                        <i class="las la-plus-circle me-1"></i> Add New Document
                    </a>
                </div>
            @endcan
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-2 flex-wrap gap-2">
                <input id="searchInput" type="search" class="form-control w-auto" placeholder="Search documents..." />
                <select id="pageSize" class="form-select w-auto">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>

            <div class="table-responsive">
                <table id="document-table" class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Deed Number<br><small>দলিল নম্বর</small></th>
                            <th>Deed Date<br><small>ডিডের তারিখ</small></th>
                            <th>Nature of the Deed<br><small>দলিলের প্রকৃতি</small></th>
                            <th>Donor Name<br><small>দাতা নাম</small></th>
                            <th>Donor Info<br><small>দাতাকারীর তথ্য</small></th>
                            <th>Recipient Name<br><small>গ্রহীতা নাম</small></th>
                            <th>Recipient Info<br><small>গ্রহীতার তথ্য</small></th>
                            <th>Mouza<br><small>মৌজা</small></th>
                            <th>JL No<br><small>জে.এল নং</small></th>
                            <th>Khatian Number<br><small>খতিয়ান নম্বর</small></th>
                            <th>Dag Number<br><small>দাগ নম্বর</small></th>
                            <th>Class<br><small>শ্রেণী</small></th>
                            <th>Value<br><small>মূল্য</small></th>
                            <th>Shotok / Ojutangsho<br><small>শতক / অযুতাংশ</small></th>
                            <th>Amount<br><small>পরিমাণ</small></th>
                            <th>Document PDF<br><small>দলিলের পিডিএফ ফাইল</small></th>
                            <th>Comments<br><small>মন্তব্য</small></th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- JS will render rows here -->
                    </tbody>
                </table>
            </div>

            <div class="mt-2 d-flex justify-content-between align-items-center">
                <small id="rangeInfo" class="text-muted">Showing 0–0 of 0</small>
                <ul id="pagination" class="pagination mb-0"></ul>
            </div>

        </div>
    </div>

@endsection

@section('script')
    <script>
        const state = {
            data: @json($landdocuments->toArray()),  // Convert Collection to array
            filtered: [],
            currentPage: 1,
            pageSize: 10,
            query: ""
        };

        // Map document types
        const typeMap = @json(\App\Models\DocumentTypes::pluck('type_name', 'id'));

        function normalize(text) { return String(text).toLowerCase(); }

        // function filterData() {
        //     const q = normalize(state.query);
        //     if (!q) { state.filtered = [...state.data]; return; }
        //     state.filtered = state.data.filter(row =>
        //         normalize(row.document_no ?? '').includes(q) ||
        //         normalize(row.document_date ?? '').includes(q) ||
        //         normalize(row.document_type_id ?? '').includes(q) ||
        //         normalize(row.doner_name ?? '').includes(q) ||
        //         normalize(row.recipient_name ?? '').includes(q)
        //     );
        // }

        function filterData() {
            const q = normalize(state.query);
            if (!q) {
                state.filtered = [...state.data];
                return;
            }

            state.filtered = state.data.filter(row => {
                return Object.values(row).some(value =>
                    normalize(value ?? '').includes(q)
                );
            });
        }


        function getPageCount() { return Math.max(1, Math.ceil(state.filtered.length / state.pageSize)); }

        function paginate() {
            const start = (state.currentPage - 1) * state.pageSize;
            return state.filtered.slice(start, start + state.pageSize);
        }

        function renderTable() {
            const tbody = document.getElementById("tableBody");
            const rows = paginate();
            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="19" class="text-center text-muted py-3">No results found</td></tr>`;
                return;
            }

            tbody.innerHTML = rows.map((r, i) => {
                // get document types
                const types = r.document_type_id ? r.document_type_id.split(',') : [];
                const typeNames = types.map(id => typeMap[id] ?? id);

                const donors = r.doner_name ? r.doner_name.split(',') : [];
                const donorsInfo = r.donor_info ? r.donor_info.split(',') : [];
                const recipients = r.recipient_name ? r.recipient_name.split(',') : [];
                const recipientsInfo = r.recipient_info ? r.recipient_info.split(',') : [];

                const editUrl = `{{ url('landdocuments') }}/${r.id}/edit`;
                const deleteUrl = `{{ url('landdocuments') }}/${r.id}`;

                return `
                                        <tr>
                                            <td>${(state.currentPage - 1) * state.pageSize + i + 1}</td>
                                            <td>${r.document_no ?? ''}</td>
                                            <td>${r.document_date ?? ''}</td>
                                            <td>${typeNames.map(t => `<span>${t}</span><br>`).join('')}</td>
                                            <td>${donors.map(d => `<span>${d}</span><br>`).join('')}</td>
                                            <td>${donorsInfo.map(d => `<span>${d}</span><br>`).join('')}</td>
                                            <td>${recipients.map(d => `<span>${d}</span><br>`).join('')}</td>
                                            <td>${recipientsInfo.map(d => `<span>${d}</span><br>`).join('')}</td>
                                            <td>${(r.mouza ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.jl_no ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.khatian_no ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.dag_no ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.land_class ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.land_value ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.shoto_onsho ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${(r.land_share ?? '').split(',').map(v => `<span>${v}</span><br>`).join('')}</td>
                                            <td>${r.document_pdf ? `<a href="{{ asset('storage/app/public') }}/${r.document_pdf}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="las la-file-pdf"></i> View PDF</a>` : 'No PDF'}</td>
                                            <td>${r.remarks ?? ''}</td>
                                            <td class="text-end">

                                                @can('edit_documents')<a href="${editUrl}" class="btn btn-sm btn-outline-primary me-1">Edit</a>@endcan
                                                <form method="POST" action="${deleteUrl}" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                  @can('delete_documents')<button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>@endcan
                                                </form>
                                            </td>
                                        </tr>
                                    `;
            }).join('');
        }

        function renderRangeInfo() {
            const info = document.getElementById("rangeInfo");
            const total = state.filtered.length;
            if (total === 0) { info.textContent = "Showing 0–0 of 0"; return; }
            const start = (state.currentPage - 1) * state.pageSize + 1;
            const end = Math.min(start + state.pageSize - 1, total);
            info.textContent = `Showing ${start}–${end} of ${total}`;
        }

        function createPageItem(label, page, disabled = false, active = false) {
            const li = document.createElement('li');
            li.className = `page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}`;
            const a = document.createElement('a'); a.className = 'page-link'; a.href = '#'; a.textContent = label;
            a.addEventListener('click', (e) => { e.preventDefault(); if (!disabled && !active) { state.currentPage = page; update(); } });
            li.appendChild(a); return li;
        }

        function renderPagination() {
            const ul = document.getElementById('pagination'); ul.innerHTML = '';
            const pageCount = getPageCount(); const current = state.currentPage;
            ul.appendChild(createPageItem('«', Math.max(1, current - 1), current === 1));
            const windowSize = 2; let last = 0;
            for (let p = 1; p <= pageCount; p++) {
                if (p === 1 || p === pageCount || (p >= current - windowSize && p <= current + windowSize)) {
                    if (p - last > 1) {
                        const li = document.createElement('li'); li.className = 'page-item disabled';
                        const span = document.createElement('span'); span.className = 'page-link'; span.textContent = '…'; li.appendChild(span); ul.appendChild(li);
                    }
                    ul.appendChild(createPageItem(String(p), p, false, p === current)); last = p;
                }
            }
            ul.appendChild(createPageItem('»', Math.min(pageCount, current + 1), current === pageCount));
        }

        function update() {
            const pageCount = getPageCount(); if (state.currentPage > pageCount) state.currentPage = pageCount;
            renderTable(); renderRangeInfo(); renderPagination();
        }

        document.addEventListener('DOMContentLoaded', () => {
            filterData(); update();

            document.getElementById('searchInput').addEventListener('input', (e) => {
                state.query = e.target.value; state.currentPage = 1; filterData(); update();
            });

            document.getElementById('pageSize').addEventListener('change', (e) => {
                state.pageSize = parseInt(e.target.value) || 10; state.currentPage = 1; update();
            });
        });
    </script>
@endsection
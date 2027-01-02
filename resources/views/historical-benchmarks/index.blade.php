@extends('layouts.app')

@section('title')
    Historical Benchmarks
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        .btn-outline-primary { --bs-btn-color: var(--ibmp-accent); --bs-btn-border-color: var(--ibmp-accent); --bs-btn-hover-color: var(--ibmp-accent-hover); --bs-btn-hover-bg: var(--ibmp-surface); --bs-btn-hover-border-color: var(--ibmp-accent-hover); --bs-btn-active-color: var(--ibmp-accent-hover); --bs-btn-active-bg: var(--ibmp-tint); --bs-btn-active-border-color: var(--ibmp-accent-hover); --bs-btn-disabled-color: var(--ibmp-accent); --bs-btn-disabled-border-color: var(--ibmp-accent); }

        .hb-filters { display: flex; flex-wrap: wrap; align-items: flex-end; gap: .75rem; }
        .hb-filters > div { flex: 0 1 300px; }
        .hb-filters .btn-link { margin-left: auto; }

        .hb-table-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; }
        .hb-table-bar:first-child { margin-bottom: .75rem; }
        .hb-table-bar:last-child { padding-top: 1rem; }
        .hb-table-bar .pagination, .hb-table-bar .dataTables_info { margin: 0; padding: 0; }
        #historical-benchmarks-table td { font-variant-numeric: tabular-nums; }
        #historical-benchmarks-table .historical-benchmark-actions { text-align: right; }
        .hb-dots { width: 34px; height: 34px; color: var(--ibmp-body); }
        .hb-dots:hover, .hb-dots.show { color: var(--ibmp-text); background: var(--ibmp-tint); }
        .hb-danger, .hb-danger:hover, .hb-danger:focus { color: var(--ibmp-danger-solid); }
        .hb-danger:hover, .hb-danger:focus { background: var(--ibmp-warm); }
        .hb-danger:active { color: var(--ibmp-bg); background: var(--ibmp-danger-solid); }
        .hb-period { font-weight: 500; white-space: nowrap; }
        .hb-segments { display: block; max-width: 260px; color: var(--ibmp-body); font-size: .78rem; }
        .hb-muted { color: var(--ibmp-body); font-size: .8rem; white-space: nowrap; }
        .hb-good { color: var(--ibmp-accent); font-weight: 600; }
        .hb-results { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: .75rem; margin: 0; padding: .9rem 1.1rem; border-radius: 12px; background: var(--ibmp-surface); }
        .hb-results dt { color: var(--ibmp-body); font-size: .78rem; font-weight: 400; }
        .hb-results dd { margin: 0; font-weight: 600; }
        .hb-facts { margin: 0; font-size: .85rem; }
        .hb-facts > div { display: flex; justify-content: space-between; gap: 1rem; padding: .45rem 0; border-top: 1px solid var(--ibmp-line); }
        .hb-facts dt { flex-shrink: 0; color: var(--ibmp-body); font-weight: 400; }
        .hb-facts dd { min-width: 0; margin: 0; font-weight: 500; text-align: right; overflow-wrap: anywhere; }
        .hb-box { height: 100%; padding: .9rem 1rem; overflow-x: auto; border: 1px solid var(--ibmp-line); border-radius: 12px; }
        .hb-rows { min-width: 470px; margin: 0; table-layout: fixed; }
        .hb-rows th, .hb-rows td { padding: .35rem .3rem; vertical-align: top; }
        .hb-rows td { overflow-wrap: anywhere; }
        .hb-rows th:first-child { width: 30%; }
        .hb-rows th:nth-child(3) { width: 25%; }
        .hb-rows th:nth-child(5) { width: 44px; }
        .hb-rows .form-control { padding-left: .6rem; padding-right: .6rem; }
        .hb-rows .form-control.is-invalid { background-image: none; }
        .hb-bad { color: var(--ibmp-danger-solid); font-weight: 600; }

        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: var(--ibmp-accent); border-color: var(--ibmp-accent); }

        /* ---------- Effects, same as Marketing Plans ---------- */
        .hb-modal.fade .modal-dialog { transform: translateY(16px); }
        .hb-modal.show .modal-dialog { transform: none; }

        .hb-table-card { position: relative; }
        .hb-progress { position: absolute; top: 0; left: 1rem; right: 1rem; height: 2px; overflow: hidden; opacity: 0; transition: opacity .2s ease; }
        .hb-progress::after { position: absolute; inset: 0; width: 35%; background: var(--ibmp-accent); content: ''; }
        .is-loading > .hb-progress { opacity: 1; }
        .is-loading > .hb-progress::after { animation: hb-progress 1s ease-in-out infinite; }
        @keyframes hb-progress { from { transform: translateX(-100%); } to { transform: translateX(300%); } }

        #historical-benchmarks-table tbody { transition: opacity .2s ease; }
        .hb-table-card.is-loading #historical-benchmarks-table tbody:not(.is-skeleton) { opacity: .5; }
        .hb-skeleton { display: block; height: 12px; border-radius: 6px; background: var(--ibmp-tint); animation: hb-pulse 1.2s ease-in-out infinite alternate; }
        @keyframes hb-pulse { to { opacity: .4; } }

        /* Added / edited row: tint wave across the cells; changed cells slide in */
        tr.hb-wave > td { animation: hb-wave 1.2s ease-out calc(var(--i, 0) * 60ms) backwards; }
        @keyframes hb-wave { 0%, 100% { background-color: transparent; } 25% { background-color: var(--ibmp-tint); } }
        tr.hb-wave > td.hb-changed { animation: hb-wave 1.2s ease-out calc(var(--i, 0) * 60ms) backwards, hb-slide-in .4s var(--ibmp-ease-morph); }
        @keyframes hb-slide-in { from { opacity: 0; transform: translateY(8px); } }

        @media (prefers-reduced-motion: reduce) {
            .hb-progress::after { width: 100%; }
            .is-loading > .hb-progress::after, .hb-skeleton, tr.hb-wave > td, tr.hb-wave > td.hb-changed { animation: none; }
        }
    </style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Historical Benchmarks</h2>
            <p class="text-muted small mb-0">Past campaign results to base new marketing plans on.</p>
        </div>
        @can('add historical benchmarks')
            <div class="d-flex flex-wrap gap-2">
                {{-- TODO: enable when the Campaign submodule and Ad Metrics are connected --}}
                <button type="button" class="btn btn-outline-primary" id="btn-generate-historical-benchmark" disabled>
                    <i class="ti ti-wand me-1" aria-hidden="true"></i> Generate from Campaign
                    <span class="badge rounded-pill text-bg-secondary ms-1">Soon</span>
                </button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-historical-benchmark-modal" id="btn-add-historical-benchmark">
                    <i class="ti ti-plus me-1" aria-hidden="true"></i> Add Benchmark
                </button>
            </div>
        @endcan
    </div>

    <div class="card mb-3">
        <div class="card-body hb-filters">
            <div>
                <label for="filter-business-item" class="form-label">Business Item</label>
                {{-- TODO: enable when the Business Items module is connected --}}
                <select class="form-select" id="filter-business-item" disabled>
                    <option>All Business Items (soon)</option>
                </select>
            </div>
            <div>
                <label for="filter-from" class="form-label">Period from</label>
                <input type="text" class="form-control datetime" id="filter-from" placeholder="Select date" autocomplete="off">
            </div>
            <div>
                <label for="filter-to" class="form-label">Period to</label>
                <input type="text" class="form-control datetime" id="filter-to" placeholder="Select date" autocomplete="off">
            </div>
            <button type="button" class="btn btn-link" id="btn-clear-filters" hidden>Clear filters</button>
        </div>
    </div>

    <div class="card hb-table-card" id="historical-benchmarks-card">
        <div class="hb-progress" aria-hidden="true"></div>
        <div class="card-body">
            {!! $dataTable->table() !!}
        </div>
    </div>

    <!-- Add Historical Benchmark Modal -->
    <div class="modal fade hb-modal" id="add-historical-benchmark-modal" tabindex="-1" aria-labelledby="add-historical-benchmark-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-historical-benchmark-form" action="{{ route('historical-benchmarks.store') }}" method="POST" data-ajax-form>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="add-historical-benchmark-title">Add Historical Benchmark</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            {{-- TODO: enable when the Business Items module and the Campaign submodule are connected --}}
                            <div class="col-sm-6 col-lg-3">
                                <label for="add-business-item" class="form-label">Business Item</label>
                                <select class="form-select" id="add-business-item" disabled>
                                    <option>Soon</option>
                                </select>
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="add-campaign" class="form-label">Campaign (optional)</label>
                                <select class="form-select" id="add-campaign" disabled>
                                    <option>Soon</option>
                                </select>
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="add-period-start" class="form-label">Period start <span class="text-danger">*</span></label>
                                <input type="text" class="form-control datetime" id="add-period-start" placeholder="Select date" name="period_start">
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="add-period-end" class="form-label">Period end <span class="text-danger">*</span></label>
                                <input type="text" class="form-control datetime" id="add-period-end" placeholder="Select date" name="period_end">
                            </div>

                            <div class="col-sm-6 col-lg">
                                <label for="add-spend" class="form-label">Spend (LKR) <span class="text-danger">*</span></label>
                                <input type="text" inputmode="decimal" class="form-control hb-number" id="add-spend" name="spend" autocomplete="off" required>
                            </div>

                            <div class="col-sm-6 col-lg">
                                <label for="add-revenue" class="form-label">Revenue (LKR) <span class="text-danger">*</span></label>
                                <input type="text" inputmode="decimal" class="form-control hb-number" id="add-revenue" name="revenue" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="add-leads" class="form-label">Leads <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="add-leads" name="leads" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="add-qualified-leads" class="form-label">Qualified Leads <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="add-qualified-leads" name="qualified_leads" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="add-conversions" class="form-label">Conversions <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="add-conversions" name="conversions" autocomplete="off" required>
                            </div>

                            <div class="col-12">
                                <dl class="hb-results" aria-label="Calculated results">
                                    <div><dt>CPL</dt><dd id="add-result-cpl">—</dd></div>
                                    <div><dt>Qual rate</dt><dd id="add-result-qualified">—</dd></div>
                                    <div><dt>Conv rate</dt><dd id="add-result-conversion">—</dd></div>
                                    <div><dt>ROAS</dt><dd id="add-result-roas">—</dd></div>
                                </dl>
                            </div>

                            @foreach (['Audience', 'Location', 'Language', 'Creative'] as $type)
                                <div class="col-lg-6">
                                    <section class="hb-box" data-type="{{ $type }}" aria-label="{{ $type }} breakdown">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0">{{ $type }} Breakdown</h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" aria-label="Add {{ $type }} row"><i class="ti ti-plus" aria-hidden="true"></i> Row</button>
                                        </div>
                                        <table class="table hb-rows">
                                            <thead><tr><th>Segment</th><th>Leads</th><th>CPL (LKR)</th><th>Conv % of leads</th><th><span class="visually-hidden">Remove</span></th></tr></thead>
                                            <tbody></tbody>
                                        </table>
                                    </section>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading="Saving" data-success="Saved">Save Benchmark</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Historical Benchmark Modal -->
    <div class="modal fade hb-modal" id="edit-historical-benchmark-modal" tabindex="-1" aria-labelledby="edit-historical-benchmark-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-historical-benchmark-form" action="{{ route('historical-benchmarks.update') }}" method="POST" data-ajax-form>
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="edit-historical-benchmark-title">Edit Historical Benchmark</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row g-3">
                            {{-- TODO: enable when the Business Items module and the Campaign submodule are connected --}}
                            <div class="col-sm-6 col-lg-3">
                                <label for="edit-business-item" class="form-label">Business Item</label>
                                <select class="form-select" id="edit-business-item" disabled>
                                    <option>Soon</option>
                                </select>
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="edit-campaign" class="form-label">Campaign (optional)</label>
                                <select class="form-select" id="edit-campaign" disabled>
                                    <option>Soon</option>
                                </select>
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="edit-period-start" class="form-label">Period start <span class="text-danger">*</span></label>
                                <input type="text" class="form-control datetime" id="edit-period-start" placeholder="Select date" name="period_start">
                            </div>

                            <div class="col-sm-6 col-lg-3">
                                <label for="edit-period-end" class="form-label">Period end <span class="text-danger">*</span></label>
                                <input type="text" class="form-control datetime" id="edit-period-end" placeholder="Select date" name="period_end">
                            </div>

                            <div class="col-sm-6 col-lg">
                                <label for="edit-spend" class="form-label">Spend (LKR) <span class="text-danger">*</span></label>
                                <input type="text" inputmode="decimal" class="form-control hb-number" id="edit-spend" name="spend" autocomplete="off" required>
                            </div>

                            <div class="col-sm-6 col-lg">
                                <label for="edit-revenue" class="form-label">Revenue (LKR) <span class="text-danger">*</span></label>
                                <input type="text" inputmode="decimal" class="form-control hb-number" id="edit-revenue" name="revenue" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="edit-leads" class="form-label">Leads <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="edit-leads" name="leads" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="edit-qualified-leads" class="form-label">Qualified Leads <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="edit-qualified-leads" name="qualified_leads" autocomplete="off" required>
                            </div>

                            <div class="col-sm-4 col-lg">
                                <label for="edit-conversions" class="form-label">Conversions <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" class="form-control hb-number" id="edit-conversions" name="conversions" autocomplete="off" required>
                            </div>

                            <div class="col-12">
                                <dl class="hb-results" aria-label="Calculated results">
                                    <div><dt>CPL</dt><dd id="edit-result-cpl">—</dd></div>
                                    <div><dt>Qual rate</dt><dd id="edit-result-qualified">—</dd></div>
                                    <div><dt>Conv rate</dt><dd id="edit-result-conversion">—</dd></div>
                                    <div><dt>ROAS</dt><dd id="edit-result-roas">—</dd></div>
                                </dl>
                            </div>

                            @foreach (['Audience', 'Location', 'Language', 'Creative'] as $type)
                                <div class="col-lg-6">
                                    <section class="hb-box" data-type="{{ $type }}" aria-label="{{ $type }} breakdown">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0">{{ $type }} Breakdown</h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" aria-label="Add {{ $type }} row"><i class="ti ti-plus" aria-hidden="true"></i> Row</button>
                                        </div>
                                        <table class="table hb-rows">
                                            <thead><tr><th>Segment</th><th>Leads</th><th>CPL (LKR)</th><th>Conv % of leads</th><th><span class="visually-hidden">Remove</span></th></tr></thead>
                                            <tbody></tbody>
                                        </table>
                                    </section>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading="Saving" data-success="Saved">Save Benchmark</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Historical Benchmark Modal -->
    <div class="modal fade hb-modal" id="view-historical-benchmark-modal" tabindex="-1" aria-labelledby="view-historical-benchmark-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-historical-benchmark-title">Historical Benchmark <span id="view-period"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="hb-results mb-4" aria-label="Calculated results">
                        <div><dt>CPL</dt><dd id="view-result-cpl">—</dd></div>
                        <div><dt>Qual rate</dt><dd id="view-result-qualified">—</dd></div>
                        <div><dt>Conv rate</dt><dd id="view-result-conversion">—</dd></div>
                        <div><dt>ROAS</dt><dd id="view-result-roas">—</dd></div>
                    </dl>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6>Results</h6>
                            <dl class="hb-facts">
                                <div><dt>Spend</dt><dd id="view-spend"></dd></div>
                                <div><dt>Revenue</dt><dd id="view-revenue"></dd></div>
                                <div><dt>Leads</dt><dd id="view-leads"></dd></div>
                                <div><dt>Qualified leads</dt><dd id="view-qualified-leads"></dd></div>
                                <div><dt>Conversions</dt><dd id="view-conversions"></dd></div>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <h6>Details</h6>
                            <dl class="hb-facts">
                                {{-- TODO: show the names when the Business Items module and the Campaign submodule are connected --}}
                                <div><dt>Business item</dt><dd>Not linked yet</dd></div>
                                <div><dt>Campaign</dt><dd>Not linked yet</dd></div>
                            </dl>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        @foreach (['Audience', 'Location', 'Language', 'Creative'] as $type)
                            <div class="col-lg-6">
                                <section class="hb-box" data-type="{{ $type }}" aria-label="{{ $type }} breakdown">
                                    <h6 class="mb-2">{{ $type }} Breakdown</h6>
                                    <table class="table hb-rows">
                                        <thead><tr><th>Segment</th><th>Leads</th><th>CPL (LKR)</th><th>Conv % of leads</th></tr></thead>
                                        <tbody></tbody>
                                    </table>
                                </section>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-between">                    <p class="text-muted small mb-0"><span id="view-method"></span> · Added by <span id="view-created-by"></span> on <span id="view-created-at"></span></p>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>

    <script>
        $(function() {
            var table = LaravelDataTables['historical-benchmarks-table'];

            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: function(toast) {
                    $(toast).on('mouseenter', Swal.stopTimer);
                    $(toast).on('mouseleave', Swal.resumeTimer);
                }
            });

            // Loading: progress line, and skeleton rows when the first load is slow
            var skeletonTimer = null;

            $('#historical-benchmarks-table').on('preXhr.dt', function() {
                $('#historical-benchmarks-card').addClass('is-loading');
            }).on('xhr.dt', function() {
                clearTimeout(skeletonTimer);
                $('#historical-benchmarks-card').removeClass('is-loading');
                $('#historical-benchmarks-table tbody').removeClass('is-skeleton');
            });

            if (!table.ajax.json()) {
                $('#historical-benchmarks-card').addClass('is-loading');
                skeletonTimer = setTimeout(function() {
                    var cells = '<td><span class="hb-skeleton"></span></td>'.repeat($('#historical-benchmarks-table thead th').length);
                    $('#historical-benchmarks-table tbody').addClass('is-skeleton').html(('<tr>' + cells + '</tr>').repeat(5));
                    IBMP.announce('Loading benchmarks…');
                }, 300);
            }

            function findRow(id) {
                return $('#historical-benchmarks-table tbody tr[data-id="' + id + '"]');
            }

            // Tint wave across the saved row; changed cells slide in
            function highlightRow($row, oldCells) {
                $row.children().each(function(index) {
                    this.style.setProperty('--i', index);

                    if (oldCells.length && !$(this).hasClass('historical-benchmark-actions') && oldCells[index] !== $(this).text()) {
                        $(this).addClass('hb-changed');
                    }
                });

                $row.addClass('hb-wave');
                setTimeout(function() {
                    $row.removeClass('hb-wave').children().removeClass('hb-changed');
                }, 2000);
            }

            // The pop-up stays open while its form is being saved
            $('#add-historical-benchmark-modal, #edit-historical-benchmark-modal').on('hide.bs.modal', function(event) {
                if ($(this).find('form').hasClass('is-busy')) {
                    event.preventDefault();
                }
            });

            // Calendars: people see "December 15, 2026", the form sends "2026-12-15"
            $(".datetime").flatpickr({
                altInput: true, // altFormat needs this
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                allowInput: true,
            });

            // No period can end before it starts
            $('#add-period-start').on('change', function() {
                $('#add-period-end').prop('_flatpickr').set('minDate', $(this).val() || null);
            });
            $('#edit-period-start').on('change', function() {
                $('#edit-period-end').prop('_flatpickr').set('minDate', $(this).val() || null);
            });

            // Only the fields inside a form: the filters have no validation
            $("form .datetime").on("change", function() {
                $(this).valid();
            });

            // The dates are sent with every table request by HistoricalBenchmarkDataTable::html()
            $('#filter-from, #filter-to').on('change', function() {
                table.draw();
            });

            // Also shown when only the table's own search box is used
            table.on('draw', function() {
                $('#btn-clear-filters').prop('hidden', !($('#filter-from').val() || $('#filter-to').val() || table.search()));
            });

            $('#btn-clear-filters').on('click', function() {
                $('#filter-from').prop('_flatpickr').clear(false);
                $('#filter-to').prop('_flatpickr').clear(false);
                table.search('').draw();
            });

            // "1,500,000" → 1500000
            function toNumber(value) {
                return parseFloat(String(value).replace(/,/g, '')) || 0;
            }

            // 1500000 → "1,500,000"
            function formatNumber(value) {
                var decimals = value % 1 ? 2 : 0;

                return value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            }

            // The server needs plain numbers: "1,500,000" → "1500000"
            function benchmarkFormData(form) {
                var formData = new FormData(form);

                $(form).find('.hb-number').each(function() {
                    formData.set(this.name, $(this).val().trim().replace(/,/g, ''));
                });

                return formData;
            }

            // Same formulas as HistoricalBenchmarkDataTable: change both together
            function showResults(prefix, spend, revenue, leads, qualified, conversions) {
                $('#' + prefix + '-result-cpl').text(leads > 0 ? 'LKR ' + formatNumber(Math.round(spend / leads)) : '—');
                $('#' + prefix + '-result-qualified').text(leads > 0 && qualified <= leads ? (qualified / leads * 100).toFixed(1) + '%' : '—');
                $('#' + prefix + '-result-conversion').text(qualified > 0 && conversions <= qualified ? (conversions / qualified * 100).toFixed(1) + '%' : '—');
                $('#' + prefix + '-result-roas').text(spend > 0 ? (revenue / spend).toFixed(2) + 'x' : '—');
            }

            // Add and Edit: calculated from what is typed so far
            function showFormResults(prefix) {
                showResults(
                    prefix,
                    toNumber($('#' + prefix + '-spend').val()),
                    toNumber($('#' + prefix + '-revenue').val()),
                    toNumber($('#' + prefix + '-leads').val()),
                    toNumber($('#' + prefix + '-qualified-leads').val()),
                    toNumber($('#' + prefix + '-conversions').val())
                );
            }

            $('#add-historical-benchmark-form .hb-number').on('input', function() {
                showFormResults('add');
            });

            $('#edit-historical-benchmark-form .hb-number').on('input', function() {
                showFormResults('edit');
            });

            // One editable row in a breakdown box; the names become breakdowns[Audience][0][segment]
            var rowNumber = 0;

            function addRow($box, row) {
                var name = 'breakdowns[' + $box.attr('data-type') + '][' + rowNumber++ + ']';
                var $row = $('<tr>'
                    + '<td><input type="text" class="form-control form-control-sm hb-row-segment" maxlength="150" placeholder="Segment" aria-label="Segment"></td>'
                    + '<td><input type="text" inputmode="numeric" class="form-control form-control-sm hb-number hb-row-leads" autocomplete="off" aria-label="Leads"></td>'
                    + '<td><input type="text" inputmode="decimal" class="form-control form-control-sm hb-number hb-row-cpl" autocomplete="off" aria-label="CPL in LKR"></td>'
                    + '<td><input type="text" inputmode="decimal" class="form-control form-control-sm hb-row-rate" autocomplete="off" aria-label="Conversion percent of leads"></td>'
                    + '<td><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" aria-label="Remove row"><i class="ti ti-x" aria-hidden="true"></i></button></td>'
                    + '</tr>');

                $row.find('.hb-row-segment').attr('name', name + '[segment]').val(row ? row.segment : '');
                $row.find('.hb-row-leads').attr('name', name + '[leads]').val(row ? formatNumber(row.leads) : '');
                $row.find('.hb-row-cpl').attr('name', name + '[cpl]').val(row ? formatNumber(toNumber(row.cpl)) : '');
                $row.find('.hb-row-rate').attr('name', name + '[conversion_rate]').val(row ? row.conversion_rate : '');

                // Saved rows send their id, so only that row is updated; they can't be removed
                if (row) {
                    $('<input type="hidden">').attr('name', name + '[id]').val(row.id).appendTo($row.find('td').first());
                    $row.find('.btn-remove-row').remove();
                }

                $box.find('tbody').append($row);

                return $row;
            }

            // Check again the fields whose limits depend on another field
            function recheckLimits($form, changed) {
                $form.find('[name="qualified_leads"], [name="conversions"], .hb-row-leads').not(changed).each(function() {
                    if ($(this).val()) {
                        $(this).valid();
                    }
                });
            }

            $('.btn-add-row').on('click', function() {
                addRow($(this).closest('.hb-box')).find('.hb-row-segment').trigger('focus');
                recheckLimits($(this).closest('form'));
            });

            $('.hb-box').on('click', '.btn-remove-row', function() {
                var $box = $(this).closest('.hb-box');

                $(this).closest('tr').remove();
                recheckLimits($box.closest('form'));
                $box.find('.btn-add-row').trigger('focus');
            });

            $('#add-historical-benchmark-form, #edit-historical-benchmark-form').on('change', '.hb-number', function() {
                if ($(this).valid()) {
                    $(this).val(formatNumber(toNumber($(this).val())));
                }

                recheckLimits($(this).closest('form'), this);
            });

            $('#add-historical-benchmark-modal').on('show.bs.modal', function() {
                $('#add-historical-benchmark-form').trigger('reset');
                $('#add-period-start').prop('_flatpickr').clear();
                $('#add-period-end').prop('_flatpickr').clear();
                $('#add-historical-benchmark-form').validate().resetForm();
                $('#add-historical-benchmark-form .hb-rows tbody').empty();
                showFormResults('add');
            });

            $('#historical-benchmarks-table').on('click', '.btn-view-historical-benchmark', function() {
                var row = table.row($(this).closest('tr')).data();

                if (!row) {
                    return;
                }

                var details = JSON.parse(row.details);
                var spend = toNumber(details.spend);
                var revenue = toNumber(details.revenue);
                var leads = toNumber(details.leads);
                var qualified = toNumber(details.qualified_leads);
                var conversions = toNumber(details.conversions);

                showResults('view', spend, revenue, leads, qualified, conversions);
                $('#view-period').text(details.period);
                $('#view-spend').text('LKR ' + formatNumber(spend));
                $('#view-revenue').text('LKR ' + formatNumber(revenue));
                $('#view-leads').text(formatNumber(leads));
                $('#view-qualified-leads').text(formatNumber(qualified));
                $('#view-conversions').text(formatNumber(conversions));
                $('#view-method').text(details.method);
                $('#view-created-by').text(details.created_by);
                $('#view-created-at').text(details.created_at);

                var breakdowns = details.breakdowns;

                $('#view-historical-benchmark-modal .hb-box').each(function() {
                    var type = $(this).attr('data-type');
                    var $body = $(this).find('tbody').empty();

                    $.each(breakdowns, function(index, row) {
                        if (row.type === type) {
                            $('<tr>').append(
                                $('<td>').text(row.segment),
                                $('<td>').text(formatNumber(row.leads)),
                                $('<td>').text(formatNumber(toNumber(row.cpl))),
                                $('<td>').text(row.conversion_rate + '%')
                            ).appendTo($body);
                        }
                    });

                    if (!$body.children().length) {
                        $body.append('<tr><td colspan="4" class="hb-muted">No breakdown added</td></tr>');
                    }
                });

                $('#view-historical-benchmark-modal').modal('show');
            });

            $('#historical-benchmarks-table').on('click', '.btn-edit-historical-benchmark', function() {
                var row = table.row($(this).closest('tr')).data();

                if (!row) {
                    return;
                }

                var details = JSON.parse(row.details);

                $('#edit-historical-benchmark-form').validate().resetForm();
                $('#edit-historical-benchmark-form .hb-rows tbody').empty();
                $('#edit-id').val(details.id);
                $('#edit-period-end').prop('_flatpickr').set('minDate', null);
                $('#edit-period-start').prop('_flatpickr').setDate(details.period_start, true);
                $('#edit-period-end').prop('_flatpickr').setDate(details.period_end, true);
                $('#edit-spend').val(formatNumber(toNumber(details.spend)));
                $('#edit-leads').val(formatNumber(toNumber(details.leads)));
                $('#edit-qualified-leads').val(formatNumber(toNumber(details.qualified_leads)));
                $('#edit-conversions').val(formatNumber(toNumber(details.conversions)));
                $('#edit-revenue').val(formatNumber(toNumber(details.revenue)));
                showFormResults('edit');

                $.each(details.breakdowns, function(index, row) {
                    addRow($('#edit-historical-benchmark-form .hb-box[data-type="' + row.type + '"]'), row);
                });

                $('#edit-historical-benchmark-modal').modal('show');
            });

            $.validator.addMethod('notBefore', function(value, element, start) {
                return !value || !$(start).val() || value >= $(start).val();
            }, 'End date must be on or after the start date');

            $.validator.addMethod('money', function(value, element) {
                return this.optional(element) || /^(\d+|\d{1,3}(,\d{3})+)(\.\d{1,2})?$/.test(value.trim());
            }, 'Please enter an amount, e.g. 1,500,000');

            $.validator.addMethod('count', function(value, element) {
                return this.optional(element) || /^(\d+|\d{1,3}(,\d{3})+)$/.test(value.trim());
            }, 'Please enter a whole number, e.g. 1,200');

            $.validator.addMethod('notMoreThan', function(value, element, other) {
                return !value || !$(other).val() || toNumber(value) <= toNumber($(other).val());
            });

            $.validator.addMethod('percent', function(value, element) {
                return this.optional(element) || (/^\d{1,3}(\.\d)?$/.test(value.trim()) && toNumber(value) <= 100);
            }, 'Please enter 0 to 100, e.g. 12.5');

            // Shown once per box, under its last row
            $.validator.addMethod('withinTotal', function(value, element) {
                var $leads = $(element).closest('.hb-box').find('.hb-row-leads');
                var total = $(element).closest('form').find('[name="leads"]').val();
                var sum = 0;

                $leads.each(function() {
                    sum += toNumber($(this).val());
                });

                return !total || !$leads.last().is(element) || sum <= toNumber(total);
            }, "These rows can't add up to more than the total leads");

            $.validator.addClassRules({
                'hb-row-segment': { required: true, maxlength: 150 },
                'hb-row-leads': { required: true, count: true, withinTotal: true },
                'hb-row-cpl': { required: true, money: true },
                'hb-row-rate': { required: true, percent: true }
            });

            $('#add-historical-benchmark-form').validate({
                ignore: '.datetime.input', // the visible date boxes made by Flatpickr
                rules: {
                    period_start: {
                        required: true
                    },
                    period_end: {
                        required: true,
                        notBefore: '#add-period-start'
                    },
                    spend: {
                        required: true,
                        money: true
                    },
                    revenue: {
                        required: true,
                        money: true
                    },
                    leads: {
                        required: true,
                        count: true
                    },
                    qualified_leads: {
                        required: true,
                        count: true,
                        notMoreThan: '#add-leads'
                    },
                    conversions: {
                        required: true,
                        count: true,
                        notMoreThan: '#add-qualified-leads'
                    }
                },
                messages: {
                    period_start: {
                        required: 'Please select start date'
                    },
                    period_end: {
                        required: 'Please select end date'
                    },
                    spend: {
                        required: 'Please enter spend'
                    },
                    revenue: {
                        required: 'Please enter revenue'
                    },
                    leads: {
                        required: 'Please enter leads'
                    },
                    qualified_leads: {
                        required: 'Please enter qualified leads',
                        notMoreThan: "Qualified leads can't be more than leads"
                    },
                    conversions: {
                        required: 'Please enter conversions',
                        notMoreThan: "Conversions can't be more than qualified leads"
                    }
                },
                errorElement: 'div',
                errorClass: 'text-danger small',
                highlight: function(element) {
                    $(element).addClass('is-invalid').next('.datetime').addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').next('.datetime').removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    var $visible = element.next('.datetime');
                    error.insertAfter($visible.length ? $visible : element);
                },
                submitHandler: function(form) {
                    var $button = $(form).find('[type="submit"]');

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: benchmarkFormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');
                                IBMP.button.reset($button[0]);
                                $('#add-historical-benchmark-modal').modal('hide');
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                                table.ajax.reload(function() {
                                    highlightRow(findRow(response.id), []);
                                });
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
                            var errorMessage = 'Something went wrong.';
                            if (xhr.responseJSON?.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            $('#edit-historical-benchmark-form').validate({
                ignore: '.datetime.input', // the visible date boxes made by Flatpickr
                rules: {
                    period_start: {
                        required: true
                    },
                    period_end: {
                        required: true,
                        notBefore: '#edit-period-start'
                    },
                    spend: {
                        required: true,
                        money: true
                    },
                    revenue: {
                        required: true,
                        money: true
                    },
                    leads: {
                        required: true,
                        count: true
                    },
                    qualified_leads: {
                        required: true,
                        count: true,
                        notMoreThan: '#edit-leads'
                    },
                    conversions: {
                        required: true,
                        count: true,
                        notMoreThan: '#edit-qualified-leads'
                    }
                },
                messages: {
                    period_start: {
                        required: 'Please select start date'
                    },
                    period_end: {
                        required: 'Please select end date'
                    },
                    spend: {
                        required: 'Please enter spend'
                    },
                    revenue: {
                        required: 'Please enter revenue'
                    },
                    leads: {
                        required: 'Please enter leads'
                    },
                    qualified_leads: {
                        required: 'Please enter qualified leads',
                        notMoreThan: "Qualified leads can't be more than leads"
                    },
                    conversions: {
                        required: 'Please enter conversions',
                        notMoreThan: "Conversions can't be more than qualified leads"
                    }
                },
                errorElement: 'div',
                errorClass: 'text-danger small',
                highlight: function(element) {
                    $(element).addClass('is-invalid').next('.datetime').addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').next('.datetime').removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    var $visible = element.next('.datetime');
                    error.insertAfter($visible.length ? $visible : element);
                },
                submitHandler: function(form) {
                    var $button = $(form).find('[type="submit"]');

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: benchmarkFormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');

                                var oldCells = findRow(response.id).children().map(function() {
                                    return $(this).text();
                                }).get();

                                IBMP.button.reset($button[0]);
                                $('#edit-historical-benchmark-modal').modal('hide');
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                                table.ajax.reload(function() {
                                    highlightRow(findRow(response.id), oldCells);
                                }, false);
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
                            var errorMessage = 'Something went wrong.';
                            if (xhr.responseJSON?.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            // Delete: confirmed inside the row
            function closeDeleteConfirm() {
                $('.ibmp-confirm').closest('tr').removeClass('ibmp-row-warn').find('.dropdown').prop('hidden', false);
                $('.ibmp-confirm').remove();
            }

            $('#historical-benchmarks-table').on('click', '.btn-delete-historical-benchmark', function() {
                closeDeleteConfirm();

                var $menu = $(this).closest('.dropdown');

                $menu.find('.hb-dots').dropdown('hide');
                $menu.prop('hidden', true).closest('tr').addClass('ibmp-row-warn');

                $('<span class="ibmp-confirm" role="group" aria-label="Confirm delete">Delete this benchmark?'
                    + ' <button type="button" class="ibmp-confirm-delete">Delete</button>'
                    + ' <button type="button" class="ibmp-confirm-keep">Keep</button></span>')
                    .attr('data-url', $(this).attr('data-url'))
                    .insertAfter($menu)
                    .find('.ibmp-confirm-keep').trigger('focus');
            });

            $('#historical-benchmarks-table').on('click', '.ibmp-confirm-keep', function() {
                var $dots = $(this).closest('tr').find('.hb-dots');

                closeDeleteConfirm();
                $dots.trigger('focus');
            });

            $('#historical-benchmarks-table').on('keydown', '.ibmp-confirm', function(event) {
                if (event.key === 'Escape') {
                    $(this).find('.ibmp-confirm-keep').trigger('click');
                }
            });

            $('#historical-benchmarks-table').on('click', '.ibmp-confirm-delete', function() {
                var $button = $(this);
                var $row = $button.closest('tr');

                $.ajax({
                    url: $button.parent().attr('data-url'),
                    method: 'DELETE',
                    beforeSend: function() {
                        $button.prepend('<span class="ibmp-spin" aria-hidden="true"></span>');
                        $button.parent().find('button').prop('disabled', true);
                        IBMP.announce('Deleting…');
                    },
                    success: function(response) {
                        IBMP.row.fold($row[0], function() {
                            table.ajax.reload(function() {
                                var page = table.page.info();

                                // The last row of the last page was deleted: go back one page
                                if (page.page > 0 && page.start >= page.recordsDisplay) {
                                    table.page('previous').draw('page');
                                }
                            }, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        });
                    },
                    error: function(xhr) {
                        closeDeleteConfirm();
                        var errorMessage = 'Something went wrong.';
                        if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });
                    }
                });
            });
        });
    </script>
@endsection

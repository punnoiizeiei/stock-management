@extends('layouts.app')

@section('title', 'แดชบอร์ดภาพรวมสต็อกหมึก')

@section('content')
<!-- Page Header & Quick Action -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h4 class="fw-bold mb-0 text-dark">ภาพรวมสต็อกและเบิก-รับหมึกพิมพ์</h4>
            @auth
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-medium">{{ auth()->user()->role_label }}</span>
            @endauth
        </div>
        <p class="text-muted small mb-0">
            พนักงานทุกคนสามารถตรวจสอบสต็อกและขอเบิกหมึกไปใช้งานได้ทันที โดยไม่ต้องเข้าสู่ระบบ
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('transactions.stock_out') }}" class="btn btn-amber px-4 shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>เบิกหมึกพิมพ์ทันที</span>
        </a>
        @if(auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('transactions.stock_in') }}" class="btn btn-success px-3 shadow-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i>
                <span>รับหมึกเข้า</span>
            </a>
        @endif
    </div>
</div>

<!-- 4 Clean Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-interactive p-3 h-100">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <span class="text-muted small fw-medium d-block">หมึกพร้อมใช้งาน</span>
                    <div class="fs-2 fw-bold text-success tabular-nums mt-1 lh-1">{{ number_format($totalStockUnits) }}</div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">หน่วยคงเหลือรวมในคลัง</small>
                </div>
                <div class="stat-card icon-box bg-success-subtle text-success">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card card-interactive p-3 h-100">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <span class="text-muted small fw-medium d-block">รุ่นหมึกทั้งหมด</span>
                    <div class="fs-2 fw-bold text-primary tabular-nums mt-1 lh-1">{{ number_format($totalInks) }}</div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">รายการในระบบ</small>
                </div>
                <div class="stat-card icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-printer"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        @php $alertTotal = $lowStockCount + $outOfStockCount; @endphp
        <div class="card card-interactive p-3 h-100">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <span class="text-muted small fw-medium d-block">ใกล้หมด / หมดสต็อก</span>
                    <div class="fs-2 fw-bold tabular-nums mt-1 lh-1 {{ $alertTotal > 0 ? 'text-danger' : 'text-secondary' }}">
                        {{ number_format($alertTotal) }}
                    </div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">รายการที่ควรเติมสต็อก</small>
                </div>
                <div class="stat-card icon-box {{ $alertTotal > 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-secondary' }}">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card card-interactive p-3 h-100">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <span class="text-muted small fw-medium d-block">ยอดเบิกเดือนนี้</span>
                    <div class="fs-2 fw-bold text-dark tabular-nums mt-1 lh-1">{{ number_format($monthlyStockOut) }}</div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">รับเข้าเดือนนี้ +{{ number_format($monthlyStockIn) }}</small>
                </div>
                <div class="stat-card icon-box bg-warning-subtle text-dark">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="row g-4">
    <!-- Left Column: Quick Stock Explorer & Instant Requisition -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom p-3">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
                    <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-search text-primary"></i>
                        เช็กสต็อก & กดเบิกด่วน
                    </h6>
                    <div style="max-width: 280px; width: 100%;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="quickInkSearch" class="form-control bg-light border-start-0" placeholder="ค้นหารหัส, รุ่น, ยี่ห้อ, เครื่องพิมพ์..." autocomplete="off">
                        </div>
                    </div>
                </div>

                <!-- Brand Quick Filter Pills -->
                @php
                    $brands = $inks->pluck('brand')->unique()->filter()->values();
                @endphp
                @if($brands->count() > 1)
                    <div class="d-flex flex-wrap gap-1 pt-1">
                        <button type="button" class="btn btn-sm btn-dark py-0 px-2 brand-pill active" data-brand="all" style="font-size: 0.76rem;">
                            ทั้งหมด ({{ $inks->count() }})
                        </button>
                        @foreach($brands as $b)
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 brand-pill" data-brand="{{ strtolower($b) }}" style="font-size: 0.76rem;">
                                {{ $b }} ({{ $inks->where('brand', $b)->count() }})
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="quickStockTable">
                    <thead>
                        <tr>
                            <th>รุ่นหมึก / ยี่ห้อ</th>
                            <th>ประเภท / เครื่องพิมพ์</th>
                            <th class="text-center">คงเหลือ</th>
                            <th class="text-end pe-3">เบิกใช้งาน</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inks as $ink)
                            <tr class="ink-row"
                                data-brand="{{ strtolower($ink->brand) }}"
                                data-search="{{ strtolower($ink->code . ' ' . $ink->brand . ' ' . $ink->model . ' ' . $ink->color . ' ' . $ink->type . ' ' . $ink->compatible_printers) }}">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge-color-dot" style="width: 12px; height: 12px; background-color: {{ $ink->color_code ?? '#333' }};"></span>
                                        <div>
                                            <a href="{{ route('inks.show', $ink) }}" class="fw-semibold text-dark text-decoration-none d-block lh-sm">
                                                {{ $ink->model }}
                                            </a>
                                            <small class="text-muted" style="font-size: 0.76rem;">
                                                <span class="badge bg-light text-secondary border fw-normal py-0 px-1">{{ $ink->brand }}</span>
                                                &bull; {{ $ink->color }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-dark d-block text-truncate" style="max-width: 190px;" title="{{ $ink->compatible_printers }}">
                                        {{ $ink->compatible_printers ?: $ink->type }}
                                    </small>
                                    <small class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $ink->code }}</small>
                                </td>
                                <td class="text-center">
                                    @if($ink->current_stock <= 0)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle tabular-nums">หมด (0)</span>
                                    @elseif($ink->current_stock <= $ink->min_stock)
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle tabular-nums">{{ $ink->current_stock }} {{ $ink->unit }}</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle tabular-nums">{{ $ink->current_stock }} {{ $ink->unit }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    @if($ink->current_stock > 0)
                                        <a href="{{ route('transactions.stock_out', ['ink_id' => $ink->id]) }}" class="btn btn-sm btn-amber py-1 px-2 text-nowrap">
                                            เบิก <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-light border py-1 px-2 text-muted" disabled>หมด</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    ยังไม่มีรายการหมึกพิมพ์ในระบบ
                                </td>
                            </tr>
                        @endforelse
                        <tr id="quickSearchEmptyRow" class="d-none">
                            <td colspan="4" class="text-center py-4 text-muted small">
                                <i class="bi bi-search me-1"></i> ไม่พบหมึกพิมพ์ที่ตรงกับคำค้นหา
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-top py-2 px-3 d-flex justify-content-between align-items-center">
                <small class="text-muted">แสดงทั้งหมด <span id="visibleInkCount">{{ $inks->count() }}</span> รายการ</small>
                <a href="{{ route('inks.index') }}" class="small text-decoration-none text-primary fw-medium">
                    จัดการคลังหมึกทั้งหมด <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Alerts & Recent Requisitions -->
    <div class="col-lg-5">
        <div class="d-flex flex-column gap-3 h-100">
            @if($alertInks->isNotEmpty())
                <div class="card border-danger-subtle bg-danger-subtle p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold text-danger d-flex align-items-center gap-2 small">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            หมึกใกล้หมด / ต้องสั่งซื้อเพิ่ม ({{ $alertInks->count() }} รุ่น)
                        </div>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('transactions.stock_in') }}" class="btn btn-sm btn-danger py-0 px-2 fw-semibold" style="font-size: 0.75rem;">
                                + รับเข้า
                            </a>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($alertInks->take(5) as $alert)
                            <a href="{{ route('inks.show', $alert) }}" class="badge bg-white text-dark border text-decoration-none py-1 px-2">
                                <span class="badge-color-dot me-1" style="width: 8px; height: 8px; background-color: {{ $alert->color_code ?? '#333' }};"></span>
                                {{ $alert->model }}:
                                <strong class="{{ $alert->current_stock <= 0 ? 'text-danger' : 'text-warning' }}">{{ $alert->current_stock }}</strong>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card flex-grow-1">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i>
                        ประวัติการเบิกล่าสุด
                    </h6>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.78rem;">
                        ดูทั้งหมด
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>วันที่</th>
                                <th>รุ่นหมึก</th>
                                <th class="text-center">จำนวน</th>
                                <th>ผู้ขอเบิก</th>
                                <th class="text-end pe-3">สลิป</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions->where('type', 'out')->take(7) as $tx)
                                <tr>
                                    <td>
                                        <small class="text-dark fw-medium tabular-nums">{{ $tx->action_date->format('d/m') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="badge-color-dot" style="width: 8px; height: 8px; background-color: {{ $tx->ink->color_code ?? '#333' }};"></span>
                                            <span class="fw-semibold text-dark small">{{ $tx->ink->model ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning-subtle text-dark border small py-1 px-2 fw-bold tabular-nums">
                                            {{ $tx->quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-dark d-block fw-medium text-truncate" style="max-width: 120px;">{{ $tx->person_name }}</small>
                                        <small class="text-muted text-truncate d-block" style="font-size: 0.72rem; max-width: 120px;">{{ $tx->department_name ?: '-' }}</small>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('transactions.show', $tx) }}" class="btn btn-sm btn-light border py-1 px-2 text-primary" title="ดูและพิมพ์สลิป">
                                            <i class="bi bi-receipt"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted small">
                                        <i class="bi bi-receipt fs-3 d-block mb-1 opacity-50"></i>
                                        ยังไม่มีประวัติการเบิกหมึก
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('quickInkSearch');
        const brandPills = document.querySelectorAll('.brand-pill');
        const rows = document.querySelectorAll('.ink-row');
        const emptyRow = document.getElementById('quickSearchEmptyRow');
        const visibleCountEl = document.getElementById('visibleInkCount');

        let activeBrand = 'all';
        let activeQuery = '';

        function filterTable() {
            let count = 0;

            rows.forEach(row => {
                const searchData = row.getAttribute('data-search') || '';
                const rowBrand = row.getAttribute('data-brand') || '';

                const matchesQuery = activeQuery === '' || searchData.includes(activeQuery);
                const matchesBrand = activeBrand === 'all' || rowBrand === activeBrand;

                if (matchesQuery && matchesBrand) {
                    row.classList.remove('d-none');
                    count++;
                } else {
                    row.classList.add('d-none');
                }
            });

            if (visibleCountEl) {
                visibleCountEl.textContent = count;
            }

            if (emptyRow) {
                if (count === 0 && rows.length > 0) {
                    emptyRow.classList.remove('d-none');
                } else {
                    emptyRow.classList.add('d-none');
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                activeQuery = this.value.trim().toLowerCase();
                filterTable();
            });
        }

        brandPills.forEach(pill => {
            pill.addEventListener('click', function () {
                brandPills.forEach(p => {
                    p.classList.remove('btn-dark', 'active');
                    p.classList.add('btn-outline-secondary');
                });
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-dark', 'active');

                activeBrand = this.getAttribute('data-brand') || 'all';
                filterTable();
            });
        });
    });
</script>
@endpush

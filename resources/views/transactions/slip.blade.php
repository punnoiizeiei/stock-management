@extends('layouts.app')

@section('title', 'ใบสำคัญการ' . ($transaction->type === 'in' ? 'รับหมึก' : 'เบิกหมึก') . ' - ' . $transaction->transaction_code)

@push('styles')
<style>
    .slip-container {
        border-radius: 1rem;
        border: 1px solid #cbd5e1;
    }

    .slip-doc-badge {
        border: 1.5px solid currentColor;
        letter-spacing: 0.02em;
    }

    .signature-box {
        border: 1px dashed #cbd5e1;
        border-radius: 0.75rem;
        padding: 1.25rem 0.75rem 0.9rem;
        background-color: #fafafa;
    }

    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }
        nav, footer, .no-print, .btn-print-action, .mobile-bottom-bar {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .slip-container {
            border: 1px solid #334155 !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            padding: 1.5rem !important;
        }
        .signature-box {
            background-color: #ffffff !important;
            border-color: #94a3b8 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <!-- Top Action Buttons (Hidden on Print) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> ย้อนกลับไปประวัติ
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('transactions.stock_out') }}" class="btn btn-amber btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> เบิกเพิ่ม
                </a>
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm px-3">
                    <i class="bi bi-printer"></i> พิมพ์เอกสาร (Print / PDF)
                </button>
            </div>
        </div>

        <!-- The Printable Slip -->
        <div class="card bg-white p-4 p-md-5 slip-container shadow-sm">
            <!-- Letterhead -->
            <div class="row pb-3 mb-4 border-bottom border-2 align-items-center g-3">
                <div class="col-sm-7">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="โลโก้ บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด" class="rounded-3 border" style="height: 54px; width: auto; object-fit: cover;">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด</h5>
                            <small class="text-muted d-block">Big Lot Home Products Co., Ltd.</small>
                            <small class="text-secondary" style="font-size: 0.75rem;">ระบบจัดการสต็อกและเบิก-รับหมึกพิมพ์</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-5 text-sm-end">
                    <div class="d-inline-block px-3 py-1 rounded-2 fw-bold small slip-doc-badge {{ $transaction->type === 'in' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}">
                        {{ $transaction->type === 'in' ? 'ใบสำคัญรับหมึกเข้าสต็อก' : 'ใบสำคัญเบิกพัสดุหมึกพิมพ์' }}
                    </div>
                    <div class="fw-bold text-dark mt-2 font-monospace fs-6">{{ $transaction->transaction_code }}</div>
                    <small class="text-muted">วันที่ทำรายการ: {{ $transaction->action_date->format('d/m/Y') }}</small>
                </div>
            </div>

            <!-- Metadata Summary Box -->
            <div class="row g-3 mb-4 bg-light p-3 rounded-3 border">
                <div class="col-6 col-sm-4">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">ประเภทรายการ</small>
                    <strong class="{{ $transaction->type === 'in' ? 'text-success' : 'text-primary' }}">
                        {{ $transaction->type_label }}
                    </strong>
                </div>
                <div class="col-6 col-sm-4">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">{{ $transaction->type === 'in' ? 'ผู้ตรวจรับพัสดุ' : 'ผู้ขอเบิก' }}</small>
                    <strong class="text-dark">{{ $transaction->person_name }}</strong>
                </div>
                <div class="col-6 col-sm-4">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">แผนก / ฝ่าย</small>
                    <strong class="text-dark">{{ $transaction->department_name ?: '-' }}</strong>
                </div>

                @if($transaction->printer_target)
                    <div class="col-12 col-sm-8">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">เครื่องพิมพ์ที่นำไปใช้ / จุดติดตั้ง</small>
                        <strong class="text-dark"><i class="bi bi-printer me-1 text-secondary"></i>{{ $transaction->printer_target }}</strong>
                    </div>
                @endif

                @if($transaction->reference_no)
                    <div class="col-6 col-sm-4">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">เลขที่เอกสารอ้างอิง</small>
                        <strong class="text-dark font-monospace">{{ $transaction->reference_no }}</strong>
                    </div>
                @endif
            </div>

            <!-- Ink Item Detail Table -->
            <h6 class="fw-bold text-dark mb-2 small text-uppercase">รายละเอียดรายการหมึกพิมพ์</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 48px;" class="text-center">#</th>
                            <th>รหัส / รุ่นหมึกพิมพ์</th>
                            <th>ยี่ห้อ & สี</th>
                            <th class="text-center" style="width: 115px;">จำนวน</th>
                            <th class="text-center" style="width: 155px;">สรุปยอดสต็อก</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center fw-semibold">1</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $transaction->ink->model ?? '-' }}</div>
                                <div class="small text-muted">{{ $transaction->ink->name ?? '-' }}</div>
                                <div class="small text-muted font-monospace" style="font-size: 0.75rem;">SKU: {{ $transaction->ink->code ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $transaction->ink->brand ?? '-' }}</div>
                                <div class="small d-flex align-items-center gap-1 mt-1">
                                    <span class="badge-color-dot" style="background-color: {{ $transaction->ink->color_code ?? '#333' }}"></span>
                                    <span>{{ $transaction->ink->color ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="fs-5 fw-bold tabular-nums {{ $transaction->type === 'in' ? 'text-success' : 'text-primary' }}">
                                    {{ $transaction->quantity }}
                                </span>
                                <span class="text-muted small d-block">{{ $transaction->ink->unit ?? 'หน่วย' }}</span>
                            </td>
                            <td class="text-center small tabular-nums">
                                <div class="text-muted">ก่อนรายการ: {{ $transaction->stock_before }} {{ $transaction->ink->unit ?? '' }}</div>
                                <div class="fw-bold text-dark mt-1">คงเหลือล่าสุด: {{ $transaction->stock_after }} {{ $transaction->ink->unit ?? '' }}</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Notes Section -->
            @if($transaction->notes)
                <div class="mb-4 p-3 bg-light rounded-3 border">
                    <small class="text-muted d-block fw-semibold mb-1" style="font-size: 0.75rem;">หมายเหตุ / วัตถุประสงค์:</small>
                    <div class="text-dark small">{{ $transaction->notes }}</div>
                </div>
            @endif

            <!-- Signatures Section for Official Printing -->
            <div class="row pt-3 mt-4 text-center g-3">
                <div class="col-4">
                    <div class="signature-box">
                        <div class="border-bottom border-secondary-subtle pb-4 mb-2 mx-2"></div>
                        <div class="fw-semibold small text-dark">{{ $transaction->person_name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $transaction->type === 'in' ? 'ผู้ตรวจรับพัสดุ' : 'ผู้ขอเบิกพัสดุ' }}</div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">วันที่ ____/____/______</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="signature-box">
                        <div class="border-bottom border-secondary-subtle pb-4 mb-2 mx-2"></div>
                        <div class="fw-semibold small text-dark">เจ้าหน้าที่พัสดุ / คลัง</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $transaction->type === 'in' ? 'ผู้บันทึกรับเข้า' : 'ผู้จ่ายพัสดุ' }}</div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">วันที่ ____/____/______</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="signature-box">
                        <div class="border-bottom border-secondary-subtle pb-4 mb-2 mx-2"></div>
                        <div class="fw-semibold small text-dark">หัวหน้างาน / ผู้อนุมัติ</div>
                        <div class="text-muted" style="font-size: 0.75rem;">ผู้อนุมัติรายการ</div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">วันที่ ____/____/______</div>
                    </div>
                </div>
            </div>

            <div class="text-center text-muted mt-4 pt-3 border-top" style="font-size: 0.76rem;">
                พิมพ์เมื่อ: {{ \Carbon\Carbon::now()->locale('th')->translatedFormat('d F Y H:i น.') }} &bull; เอกสารออกโดย บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'บันทึกการเบิกหมึกพิมพ์')

@push('styles')
<style>
    .step-badge {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .autocomplete-item.active-highlight {
        background-color: #f1f5f9 !important;
        border-left: 3px solid #f59e0b !important;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1 d-flex align-items-center gap-2 text-dark">
                    <span class="p-2 bg-warning-subtle text-dark rounded-3 d-inline-flex">
                        <i class="bi bi-box-arrow-up-right fs-5"></i>
                    </span>
                    บันทึกการเบิกหมึกพิมพ์ (Stock Out)
                </h4>
                <p class="text-muted small mb-0">พนักงานทุกท่านสามารถเลือกหมึกและกรอกข้อมูลเพื่อเบิกได้ทันที โดยไม่ต้องเข้าสู่ระบบ</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm align-self-start align-self-sm-center">
                <i class="bi bi-clock-history me-1"></i> ดูประวัติทั้งหมด
            </a>
        </div>

        <div class="card p-3 p-md-4">
            <form action="{{ route('transactions.stock_out.store') }}" method="POST" id="stockOutForm">
                @csrf

                <!-- Step 1: Select Ink with Autocomplete -->
                <div class="mb-4 pb-4 border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="inkSearchInput" class="form-label fw-bold text-dark fs-6 mb-0 d-flex align-items-center gap-2">
                            <span class="step-badge bg-warning text-dark">1</span>
                            <span>เลือกรุ่นหมึกที่ต้องการเบิก <span class="text-danger">*</span></span>
                        </label>
                        <span class="text-muted small d-none d-sm-inline">พิมพ์ค้นหาหรือใช้ลูกศรเลื่อนเลือกได้</span>
                    </div>

                    <!-- Autocomplete Input Box -->
                    <div class="position-relative">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   id="inkSearchInput"
                                   class="form-control border-start-0 @error('ink_id') is-invalid @enderror"
                                   placeholder="พิมพ์ค้นหารหัสหมึก, ยี่ห้อ, รุ่น, หรือเครื่องพิมพ์ เช่น TN-1000, WISE..."
                                   autocomplete="off">
                            <button class="btn btn-outline-secondary d-none" type="button" id="clearInkBtn" title="ล้างการเลือกเพื่อเลือกใหม่">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <!-- Autocomplete Suggestions List -->
                        <div id="inkSuggestions"
                             class="position-absolute w-100 bg-white border rounded-3 shadow-lg p-0 mt-1 d-none"
                             style="top: 100%; left: 0; max-height: 360px; overflow-y: auto; z-index: 1050; display: none;">
                        </div>
                    </div>
                    @error('ink_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                    <!-- Hidden Native Select to retain full form compatibility -->
                    <select name="ink_id" id="inkSelect" class="d-none" required>
                        <option value="">-- กรุณาเลือกรุ่นหมึกพิมพ์ --</option>
                        @foreach($inks as $ink)
                            <option value="{{ $ink->id }}"
                                    data-code="{{ $ink->code }}"
                                    data-stock="{{ $ink->current_stock }}"
                                    data-unit="{{ $ink->unit }}"
                                    data-brand="{{ $ink->brand }}"
                                    data-model="{{ $ink->model }}"
                                    data-color="{{ $ink->color }}"
                                    data-color-code="{{ $ink->color_code }}"
                                    data-location="{{ $ink->location }}"
                                    data-printers="{{ $ink->compatible_printers }}"
                                    {{ old('ink_id', $selectedInkId) == $ink->id ? 'selected' : '' }}
                                    {{ $ink->current_stock <= 0 ? 'disabled' : '' }}>
                                [{{ $ink->code }}] {{ $ink->brand }} {{ $ink->model }} ({{ $ink->color }}) - คงเหลือ: {{ $ink->current_stock }} {{ $ink->unit }}
                                {{ $ink->current_stock <= 0 ? '(หมดสต็อก)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Dynamic Ink Info Box -->
                    <div id="inkInfoBox" class="mt-3 p-3 bg-light rounded-3 border d-none">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span id="previewColorDot" class="badge-color-dot" style="width: 14px; height: 14px;"></span>
                                    <strong id="previewModel" class="fs-6 text-dark"></strong>
                                    <span id="previewBrand" class="badge bg-secondary"></span>
                                </div>
                                <div class="small text-muted" id="previewPrinters"></div>
                                <div class="small text-secondary mt-1">
                                    <i class="bi bi-geo-alt me-1"></i>สถานที่เก็บ: <span id="previewLocation" class="fw-medium text-dark"></span>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="text-muted small">คงเหลือพร้อมเบิก</div>
                                <div class="fs-4 fw-bold tabular-nums" id="previewStockText"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Quantity & Requester Details -->
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold text-dark fs-6 mb-1 d-flex align-items-center gap-2">
                            <span class="step-badge bg-warning text-dark">2</span>
                            <span>ระบุจำนวนและข้อมูลผู้ขอเบิก</span>
                        </label>
                    </div>

                    <!-- Quantity with Stepper -->
                    <div class="col-md-4">
                        <label for="quantityInput" class="form-label fw-semibold small text-muted">จำนวนที่ขอเบิก <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <button type="button" class="btn btn-outline-secondary px-3" id="qtyMinusBtn" title="ลดจำนวน">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" name="quantity" id="quantityInput" value="{{ old('quantity', 1) }}" min="1" class="form-control text-center fw-bold tabular-nums @error('quantity') is-invalid @enderror" required>
                            <button type="button" class="btn btn-outline-secondary px-3" id="qtyPlusBtn" title="เพิ่มจำนวน">
                                <i class="bi bi-plus"></i>
                            </button>
                            <span class="input-group-text bg-light fw-medium fs-6" id="unitLabel">ตลับ/กล่อง</span>
                        </div>
                        <div class="form-text text-danger d-none" id="stockExceededWarning">
                            <i class="bi bi-exclamation-circle"></i> จำนวนที่ขอเบิกมากกว่าสต็อกคงเหลือ!
                        </div>
                        @error('quantity') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <!-- Department -->
                    <div class="col-md-4">
                        <label for="departmentSelect" class="form-label fw-semibold small text-muted">แผนก / ฝ่าย ที่ขอเบิก <span class="text-danger">*</span></label>
                        <select name="department_id" id="departmentSelect" class="form-select form-select-lg @error('department_id') is-invalid @enderror" required>
                            <option value="">-- เลือกแผนก --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', auth()->user()?->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Requester Person Name -->
                    <div class="col-md-4">
                        <label for="personNameInput" class="form-label fw-semibold small text-muted">ชื่อผู้ขอเบิก <span class="text-danger">*</span></label>
                        <input type="text" name="person_name" id="personNameInput" value="{{ old('person_name', auth()->user()?->name) }}" class="form-control form-control-lg @error('person_name') is-invalid @enderror" placeholder="ชื่อ-นามสกุล ผู้ขอเบิก" required>
                        @error('person_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Printer target / Room -->
                    <div class="col-md-6">
                        <label for="printerTargetInput" class="form-label fw-semibold small text-muted">สำหรับเครื่องพิมพ์ / จุดติดตั้ง</label>
                        <input type="text" name="printer_target" id="printerTargetInput" value="{{ old('printer_target') }}" class="form-control" placeholder="เช่น เครื่องพิมพ์ห้องบัญชี, โต๊ะประชาสัมพันธ์">
                    </div>

                    <!-- Reference Number -->
                    <div class="col-md-3">
                        <label for="referenceNoInput" class="form-label fw-semibold small text-muted">เลขที่เอกสาร / ใบขอเบิก</label>
                        <input type="text" name="reference_no" id="referenceNoInput" value="{{ old('reference_no') }}" class="form-control" placeholder="เช่น REQ-105">
                    </div>

                    <!-- Action Date -->
                    <div class="col-md-3">
                        <label for="actionDateInput" class="form-label fw-semibold small text-muted">วันที่เบิก <span class="text-danger">*</span></label>
                        <input type="date" name="action_date" id="actionDateInput" value="{{ old('action_date', date('Y-m-d')) }}" class="form-control @error('action_date') is-invalid @enderror" required>
                        @error('action_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label for="notesInput" class="form-label fw-semibold small text-muted">วัตถุประสงค์ / หมายเหตุเพิ่มเติม</label>
                        <textarea name="notes" id="notesInput" rows="2" class="form-control" placeholder="ระบุเหตุผลในการเบิก (ถ้ามี)">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-4 pt-3 border-top">
                    <span class="text-muted small"><i class="bi bi-shield-check text-success me-1"></i> ระบบจะแสดงหน้าต่างสรุปให้ตรวจสอบก่อนตัดยอดสต็อกจริง</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-light border px-4">ยกเลิก</a>
                        <button type="button" id="openConfirmModalBtn" class="btn btn-amber px-4 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> ตรวจสอบ & เบิกหมึก
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Confirmation Popup (Modal) -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-warning-subtle text-dark border-0 py-3">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="confirmModalLabel">
                    <i class="bi bi-check-circle-fill text-warning fs-4"></i>
                    ยืนยันการทำรายการเบิกหมึกพิมพ์
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">กรุณาตรวจสอบรายละเอียดด้านล่างให้ถูกต้องก่อนกดยืนยัน:</p>

                <div class="card bg-light border p-3 rounded-3 mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom">
                        <span id="modalColorDot" class="badge-color-dot" style="width: 14px; height: 14px;"></span>
                        <strong id="modalInkName" class="text-dark fs-6"></strong>
                    </div>
                    <div class="row g-2 small">
                        <div class="col-5 text-muted">จำนวนที่ขอเบิก:</div>
                        <div class="col-7 fw-bold text-danger fs-6 tabular-nums" id="modalQuantity"></div>

                        <div class="col-5 text-muted">แผนกที่ขอเบิก:</div>
                        <div class="col-7 fw-bold text-dark" id="modalDepartment"></div>

                        <div class="col-5 text-muted">ผู้ขอเบิก:</div>
                        <div class="col-7 fw-bold text-dark" id="modalPerson"></div>

                        <div class="col-5 text-muted">จุดติดตั้ง/เครื่องพิมพ์:</div>
                        <div class="col-7 text-dark" id="modalPrinter"></div>

                        <div class="col-5 text-muted">วันที่เบิก:</div>
                        <div class="col-7 text-dark" id="modalDate"></div>

                        <div class="col-5 text-muted">เลขที่เอกสาร:</div>
                        <div class="col-7 text-dark" id="modalRef"></div>
                    </div>
                </div>

                <div class="alert alert-warning py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
                    <span>ระบบจะทำการตัดยอดสต็อกคงเหลือทันทีหลังจากกดยืนยัน</span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
                    <i class="bi bi-arrow-left"></i> แก้ไขข้อมูล
                </button>
                <button type="button" id="confirmSubmitBtn" class="btn btn-amber px-4">
                    <i class="bi bi-check2-circle me-1"></i> ยืนยันบันทึกข้อมูล
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inkSelect = document.getElementById('inkSelect');
        const inkSearchInput = document.getElementById('inkSearchInput');
        const inkSuggestions = document.getElementById('inkSuggestions');
        const clearInkBtn = document.getElementById('clearInkBtn');
        const inkInfoBox = document.getElementById('inkInfoBox');
        const previewColorDot = document.getElementById('previewColorDot');
        const previewModel = document.getElementById('previewModel');
        const previewBrand = document.getElementById('previewBrand');
        const previewPrinters = document.getElementById('previewPrinters');
        const previewLocation = document.getElementById('previewLocation');
        const previewStockText = document.getElementById('previewStockText');
        const unitLabel = document.getElementById('unitLabel');
        const quantityInput = document.getElementById('quantityInput');
        const qtyMinusBtn = document.getElementById('qtyMinusBtn');
        const qtyPlusBtn = document.getElementById('qtyPlusBtn');
        const stockExceededWarning = document.getElementById('stockExceededWarning');
        const openConfirmModalBtn = document.getElementById('openConfirmModalBtn');
        const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
        const stockOutForm = document.getElementById('stockOutForm');

        const confirmModalEl = document.getElementById('confirmModal');
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const modalColorDot = document.getElementById('modalColorDot');
        const modalInkName = document.getElementById('modalInkName');
        const modalQuantity = document.getElementById('modalQuantity');
        const modalDepartment = document.getElementById('modalDepartment');
        const modalPerson = document.getElementById('modalPerson');
        const modalPrinter = document.getElementById('modalPrinter');
        const modalDate = document.getElementById('modalDate');
        const modalRef = document.getElementById('modalRef');

        let currentStockAvailable = 0;
        let currentUnit = 'ตลับ';
        let highlightedIndex = -1;

        function showSuggestions() {
            inkSuggestions.classList.remove('d-none');
            inkSuggestions.style.display = 'block';
        }

        function hideSuggestions() {
            inkSuggestions.classList.add('d-none');
            inkSuggestions.style.display = 'none';
            highlightedIndex = -1;
        }

        const inkItems = [];
        Array.from(inkSelect.options).forEach(opt => {
            if (!opt.value) return;
            inkItems.push({
                id: opt.value,
                code: opt.getAttribute('data-code') || '',
                brand: opt.getAttribute('data-brand') || '',
                model: opt.getAttribute('data-model') || '',
                color: opt.getAttribute('data-color') || '',
                colorCode: opt.getAttribute('data-color-code') || '#111',
                stock: parseInt(opt.getAttribute('data-stock') || 0),
                unit: opt.getAttribute('data-unit') || 'ตลับ',
                location: opt.getAttribute('data-location') || 'ไม่ได้ระบุ',
                printers: opt.getAttribute('data-printers') || '',
                text: opt.text.trim(),
                searchText: `${opt.getAttribute('data-code')} ${opt.getAttribute('data-brand')} ${opt.getAttribute('data-model')} ${opt.getAttribute('data-color')} ${opt.getAttribute('data-printers')}`.toLowerCase()
            });
        });

        function renderSuggestions(query = '') {
            highlightedIndex = -1;

            if (inkItems.length === 0) {
                inkSuggestions.innerHTML = `
                    <div class="p-4 text-center">
                        <i class="bi bi-inbox text-warning fs-1 d-block mb-2"></i>
                        <div class="fw-bold text-dark mb-1">ยังไม่มีรายการหมึกพิมพ์ในระบบ</div>
                        <p class="small text-muted mb-3">กรุณาติดต่อผู้ดูแลระบบเพื่อเพิ่มรายการหมึกพิมพ์</p>
                    </div>
                `;
                showSuggestions();
                return;
            }

            query = query.trim().toLowerCase();
            const filtered = query === ''
                ? inkItems
                : inkItems.filter(item => item.searchText.includes(query));

            if (filtered.length === 0) {
                inkSuggestions.innerHTML = `
                    <div class="p-3 text-muted text-center small">
                        <i class="bi bi-search me-1"></i> ไม่พบรุ่นหมึกพิมพ์ที่ตรงกับ "<strong>${escapeHtml(query)}</strong>"
                    </div>`;
                showSuggestions();
                return;
            }

            let html = '<div class="list-group list-group-flush">';
            filtered.forEach(item => {
                const isOutOfStock = item.stock <= 0;
                const stockBadge = isOutOfStock
                    ? `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">หมดสต็อก</span>`
                    : `<span class="badge bg-success-subtle text-success border border-success-subtle">คงเหลือ: ${item.stock} ${item.unit}</span>`;

                html += `
                    <button type="button"
                            class="list-group-item list-group-item-action autocomplete-item p-2 px-3 d-flex justify-content-between align-items-center ${isOutOfStock ? 'opacity-50 disabled' : ''}"
                            data-ink-id="${item.id}"
                            ${isOutOfStock ? 'disabled' : ''}>
                        <div class="d-flex align-items-center gap-2 text-start">
                            <span class="badge-color-dot" style="width: 12px; height: 12px; background-color: ${item.colorCode};"></span>
                            <div>
                                <div class="fw-semibold text-dark">
                                    <span class="text-primary font-monospace small">[${escapeHtml(item.code)}]</span> ${escapeHtml(item.brand)} ${escapeHtml(item.model)}
                                    <span class="text-muted small">(${escapeHtml(item.color)})</span>
                                </div>
                                <div class="small text-muted" style="font-size: 0.78rem;">
                                    <i class="bi bi-printer"></i> ${escapeHtml(item.printers || 'ไม่ระบุเครื่องพิมพ์ที่รองรับ')}
                                </div>
                            </div>
                        </div>
                        <div class="text-end ps-2">
                            ${stockBadge}
                        </div>
                    </button>
                `;
            });
            html += '</div>';

            inkSuggestions.innerHTML = html;
            showSuggestions();
        }

        function updateHighlight(items) {
            items.forEach((el, idx) => {
                if (idx === highlightedIndex) {
                    el.classList.add('active-highlight');
                    el.scrollIntoView({ block: 'nearest' });
                } else {
                    el.classList.remove('active-highlight');
                }
            });
        }

        function selectInk(id) {
            inkSelect.value = id;
            const item = inkItems.find(i => i.id == id);
            if (item) {
                inkSearchInput.value = `[${item.code}] ${item.brand} ${item.model} (${item.color})`;
                clearInkBtn.classList.remove('d-none');
            }
            hideSuggestions();
            updateInkPreview();
            validateQuantity();
        }

        function clearSelectedInk() {
            inkSelect.value = '';
            inkSearchInput.value = '';
            clearInkBtn.classList.add('d-none');
            inkInfoBox.classList.add('d-none');
            currentStockAvailable = 0;
            inkSearchInput.focus();
            renderSuggestions('');
        }

        function updateInkPreview() {
            const selected = inkSelect.options[inkSelect.selectedIndex];
            if (!selected || !selected.value) {
                inkInfoBox.classList.add('d-none');
                currentStockAvailable = 0;
                return;
            }

            const stock = parseInt(selected.getAttribute('data-stock') || 0);
            const unit = selected.getAttribute('data-unit') || 'ตลับ';
            const brand = selected.getAttribute('data-brand') || '';
            const colorCode = selected.getAttribute('data-color-code') || '#111';
            const location = selected.getAttribute('data-location') || 'ไม่ได้ระบุ';
            const printers = selected.getAttribute('data-printers') || 'ไม่ระบุรุ่นที่รองรับ';

            currentStockAvailable = stock;
            currentUnit = unit;

            previewColorDot.style.backgroundColor = colorCode;
            previewModel.textContent = selected.text.split(' - คงเหลือ:')[0];
            previewBrand.textContent = brand;
            previewPrinters.innerHTML = '<i class="bi bi-printer me-1"></i> รองรับ: ' + escapeHtml(printers);
            previewLocation.textContent = location;
            previewStockText.innerHTML = (stock > 0 ? `<span class="text-success">${stock}</span>` : `<span class="text-danger">0</span>`) + ` <span class="fs-6 text-muted">${escapeHtml(unit)}</span>`;
            unitLabel.textContent = unit;

            inkInfoBox.classList.remove('d-none');
            validateQuantity();
        }

        function validateQuantity() {
            const requested = parseInt(quantityInput.value || 0);
            if (currentStockAvailable > 0 && requested > currentStockAvailable) {
                stockExceededWarning.classList.remove('d-none');
                openConfirmModalBtn.disabled = true;
                return false;
            } else if (currentStockAvailable <= 0) {
                stockExceededWarning.classList.add('d-none');
                openConfirmModalBtn.disabled = false;
                return false;
            } else {
                stockExceededWarning.classList.add('d-none');
                openConfirmModalBtn.disabled = false;
                return true;
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text || '';
            return div.innerHTML;
        }

        qtyMinusBtn.addEventListener('click', function () {
            const current = parseInt(quantityInput.value || 1);
            if (current > 1) {
                quantityInput.value = current - 1;
                validateQuantity();
            }
        });

        qtyPlusBtn.addEventListener('click', function () {
            const current = parseInt(quantityInput.value || 1);
            if (currentStockAvailable > 0 && current >= currentStockAvailable) {
                return;
            }
            quantityInput.value = current + 1;
            validateQuantity();
        });

        inkSearchInput.addEventListener('input', function () {
            renderSuggestions(this.value);
            if (this.value === '') {
                clearSelectedInk();
            }
        });

        inkSearchInput.addEventListener('focus', function () {
            renderSuggestions(this.value);
        });

        inkSearchInput.addEventListener('click', function () {
            renderSuggestions(this.value);
        });

        inkSearchInput.addEventListener('keydown', function (e) {
            const selectable = Array.from(inkSuggestions.querySelectorAll('[data-ink-id]:not([disabled])'));
            if (selectable.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightedIndex = (highlightedIndex + 1) % selectable.length;
                updateHighlight(selectable);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightedIndex = (highlightedIndex - 1 + selectable.length) % selectable.length;
                updateHighlight(selectable);
            } else if (e.key === 'Enter' && !inkSuggestions.classList.contains('d-none')) {
                e.preventDefault();
                const target = highlightedIndex >= 0 ? selectable[highlightedIndex] : selectable[0];
                if (target) {
                    selectInk(target.getAttribute('data-ink-id'));
                }
            } else if (e.key === 'Escape') {
                hideSuggestions();
            }
        });

        document.addEventListener('click', function (e) {
            if (!inkSearchInput.contains(e.target) && !inkSuggestions.contains(e.target)) {
                hideSuggestions();
            }
        });

        inkSuggestions.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-ink-id]');
            if (btn && !btn.disabled) {
                selectInk(btn.getAttribute('data-ink-id'));
            }
        });

        clearInkBtn.addEventListener('click', clearSelectedInk);
        quantityInput.addEventListener('input', validateQuantity);

        openConfirmModalBtn.addEventListener('click', function () {
            if (!inkSelect.value) {
                alert('กรุณาเลือกรุ่นหมึกพิมพ์ที่ต้องการเบิกก่อนครับ');
                inkSearchInput.focus();
                renderSuggestions('');
                return;
            }

            if (!stockOutForm.checkValidity()) {
                stockOutForm.reportValidity();
                return;
            }

            if (!validateQuantity()) {
                alert('จำนวนที่ขอเบิกมากกว่าสต็อกคงเหลือ กรุณาระบุจำนวนใหม่');
                quantityInput.focus();
                return;
            }

            const selectedOpt = inkSelect.options[inkSelect.selectedIndex];
            const deptSelect = document.getElementById('departmentSelect');
            const selectedDept = deptSelect.options[deptSelect.selectedIndex];
            const personName = document.getElementById('personNameInput').value;
            const printerTarget = document.getElementById('printerTargetInput').value;
            const refNo = document.getElementById('referenceNoInput').value;
            const actionDate = document.getElementById('actionDateInput').value;
            const qty = parseInt(quantityInput.value || 1);

            modalColorDot.style.backgroundColor = selectedOpt.getAttribute('data-color-code') || '#111';
            modalInkName.textContent = selectedOpt.text.split(' - คงเหลือ:')[0];
            modalQuantity.textContent = `${qty} ${currentUnit} (คงเหลือหลังเบิก: ${currentStockAvailable - qty} ${currentUnit})`;
            modalDepartment.textContent = selectedDept ? selectedDept.text.trim() : '-';
            modalPerson.textContent = personName;
            modalPrinter.textContent = printerTarget ? printerTarget : '- ไม่ระบุ -';
            modalDate.textContent = actionDate;
            modalRef.textContent = refNo ? refNo : '- ไม่ระบุ -';

            confirmModal.show();
        });

        confirmSubmitBtn.addEventListener('click', function () {
            confirmSubmitBtn.disabled = true;
            confirmSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> กำลังบันทึก...';
            stockOutForm.submit();
        });

        if (inkSelect.value) {
            selectInk(inkSelect.value);
        }
    });
</script>
@endpush

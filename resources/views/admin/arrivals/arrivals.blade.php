@extends('layouts.layout')

@section('title', 'الوصول والمغادرة')
@section('header', 'الوصول والمغادرة')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>سجل الوصول والمغادرة</h4>
        <p>تسجيل حركة الأسر الداخلة والخارجة من المركز</p>
    </div>

    <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addArrivalModal">
        <i class="bi bi-plus-lg"></i>
        تسجيل حركة جديدة
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="panel">
    <h5>السجل</h5>

    <input type="text"
        id="arrivalSearch"
        class="form-control mb-3"
        placeholder="ابحث عن أسرة أو موظف أو نوع الحركة...">

    <div class="table-responsive">
        <table class="table table-hover" id="arrivalsTable">
            <thead>
                <tr>
                    <th>اسم الأسرة</th>
                    <th>نوع الحركة</th>
                    <th>التاريخ والوقت</th>
                    @if (auth()->user()->role === 'admin')
                        <th>الموظف المسؤول</th>
                    @endif
                    <th>ملاحظات</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($log as $entry)
                    <tr>
                        <td>{{ $entry->family ? $entry->family->name : 'أسرة محذوفة' }}</td>
                        <td>
                            @if ($entry->type === 'وصول')
                                <span class="badge bg-success">وصول</span>
                            @else
                                <span class="badge bg-secondary">مغادرة</span>
                            @endif
                        </td>
                        <td>{{ $entry->occurred_at ? $entry->occurred_at->copy()->setTimezone('Asia/Gaza')->format('Y-m-d h:i A') : '—' }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $entry->user ? $entry->user->name : 'غير محدد' }}</td>
                        @endif
                        <td>{{ $entry->note ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center text-muted">
                            لا توجد حركات مسجلة حتى الآن
                        </td>
                    </tr>
                @endforelse
                <tr id="noResults" style="display: none;">
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center text-muted">
                        لا توجد نتائج مطابقة للبحث
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addArrivalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ url('/arrivals') }}">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">تسجيل حركة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">نوع الحركة</label>
                    <select name="type" id="arrivalType" class="form-select" required>
                        <option value="وصول" {{ old('type', 'وصول') === 'وصول' ? 'selected' : '' }}>وصول</option>
                        <option value="مغادرة" {{ old('type') === 'مغادرة' ? 'selected' : '' }}>مغادرة</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">الأسرة</label>
                    <select name="family_id" id="arrivalFamily" class="form-select" required>
                        <option value="">اختر الأسرة</option>
                        @foreach ($families as $family)
                            <option value="{{ $family->id }}"
                                data-state="{{ $family->current_state }}"
                                {{ (string) old('family_id') === (string) $family->id ? 'selected' : '' }}>
                                {{ $family->name }} — {{ $family->current_state }}
                            </option>
                        @endforeach
                    </select>
                    @if ($families->isEmpty())
                        <small class="text-muted d-block mt-1">لا توجد أسر مسجلة متاحة لحسابك.</small>
                    @endif
                    <small id="familyAvailabilityMessage" class="text-muted d-block mt-1"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">تاريخ ووقت الحركة</label>
                    <input type="datetime-local" name="occurred_at" class="form-control"
                        value="{{ old('occurred_at', now('Asia/Gaza')->format('Y-m-d\\TH:i')) }}"
                        max="{{ now('Asia/Gaza')->format('Y-m-d\\TH:i') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="note" class="form-control" rows="2" maxlength="2000">{{ old('note') }}</textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" id="saveArrivalButton" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .add-btn {
        background-color: #159a91;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: 0.3s;
    }

    .add-btn:hover {
        background-color: #117c75;
    }

    .add-btn i {
        margin-left: 5px;
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('arrivalSearch');
        const table = document.getElementById('arrivalsTable');
        const noResults = document.getElementById('noResults');

        if (searchInput && table && noResults) {
            searchInput.addEventListener('input', function () {
                const searchText = this.value.trim().toLowerCase();
                const rows = table.querySelectorAll('tbody tr:not(#noResults)');
                let found = 0;

                rows.forEach(function (row) {
                    const matches = row.textContent.toLowerCase().includes(searchText);
                    row.style.display = matches ? '' : 'none';
                    if (matches) found++;
                });

                noResults.style.display = found === 0 ? '' : 'none';
            });
        }

        const typeSelect = document.getElementById('arrivalType');
        const familySelect = document.getElementById('arrivalFamily');
        const availabilityMessage = document.getElementById('familyAvailabilityMessage');
        const saveButton = document.getElementById('saveArrivalButton');

        function filterFamilies() {
            if (!typeSelect || !familySelect) return;

            const selectedType = typeSelect.value;
            const previousValue = familySelect.value;
            let firstAvailable = '';
            let availableCount = 0;

            Array.from(familySelect.options).forEach(function (option) {
                if (!option.value) return;

                const isAvailable = selectedType === 'وصول'
                    ? option.dataset.state !== 'داخل المركز'
                    : option.dataset.state === 'داخل المركز';

                option.hidden = !isAvailable;
                option.disabled = !isAvailable;

                if (isAvailable) {
                    availableCount++;
                    if (!firstAvailable) firstAvailable = option.value;
                }
            });

            const selectedOption = familySelect.options[familySelect.selectedIndex];
            if (!selectedOption || selectedOption.disabled) {
                familySelect.value = firstAvailable;
            } else if (previousValue) {
                familySelect.value = previousValue;
            }

            if (availableCount === 0) {
                availabilityMessage.textContent = selectedType === 'وصول'
                    ? 'لا توجد أسر متاحة لتسجيل وصولها حاليًا.'
                    : 'لا توجد أسر داخل المركز مسجلة لتسجيل مغادرتها.';
            } else {
                availabilityMessage.textContent = '';
            }

            if (saveButton) saveButton.disabled = availableCount === 0;
        }

        if (typeSelect && familySelect) {
            typeSelect.addEventListener('change', filterFamilies);
            filterFamilies();
        }

        @if ($errors->any())
            const modalElement = document.getElementById('addArrivalModal');
            if (modalElement && window.bootstrap) {
                new bootstrap.Modal(modalElement).show();
            }
        @endif
    })();
</script>
@endpush

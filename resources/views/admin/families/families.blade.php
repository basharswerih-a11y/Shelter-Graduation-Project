@extends('layouts.layout')

@section('title', 'الأسر المسجلة')
@section('header', 'الأسر المسجلة')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>الأسر المسجلة</h4>
        <p>عرض وإدارة بيانات الأسر في المركز</p>
    </div>

    <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addFamilyModal">
        <i class="bi bi-plus-lg"></i>
        إضافة أسرة جديدة
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any() && old('_form') !== 'add_family')
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel">
    <h5>قائمة الأسر</h5>

    <input type="text" id="familySearch" class="form-control mb-3" placeholder="ابحث عن أسرة...">
    <div class="table-responsive">
        <table class="table table-hover" id="familiesTable">
            <thead>
                <tr>
                    <th>رقم الأسرة</th>
                    <th>اسم الأسرة</th>
                    <th>عدد الأفراد</th>
                    <th>المرفق</th>
                    <th>الحالة</th>
                    @if (auth()->user()->role === 'admin')
                        <th>الموظف المسؤول</th>
                    @endif
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                <tr id="noResults" style="{{ $families->count() ? 'display: none;' : '' }}">
                    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center text-muted">
                        {{ $families->count() ? 'لا توجد نتائج مطابقة للبحث' : 'لا توجد أسر مسجلة حتى الآن' }}
                    </td>
                </tr>

                @foreach ($familyGroups as $groupKey => $groupFamilies)
                    @if (auth()->user()->role === 'admin')
                        <tr class="employee-heading" data-owner-group="{{ $groupKey }}">
                            <td colspan="7" style="background:#f3f6fa; font-weight:700; color:#344054;">
                                <i class="bi bi-person-badge"></i>
                                {{ $groupFamilies->first()->creator_name ?? 'بيانات غير منسوبة لموظف' }}
                                <span class="text-muted" style="font-weight:400;">({{ $groupFamilies->count() }} أسرة)</span>
                            </td>
                        </tr>
                    @endif

                    @foreach ($groupFamilies as $family)
                    <tr class="family-row" data-owner-group="{{ $groupKey }}" data-owner-name="{{ $family->creator_name }}">
                        <td>{{ $family->display_number }}</td>
                        <td>{{ $family->name }}</td>
                        <td>{{ $family->individuals_count }}</td>
                        <td>{{ $family->facility->name ?? 'غير محدد' }}</td>
                        <td>{{ $family->status }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $family->creator_name ?? 'غير محدد' }}</td>
                        @endif
                        <td>
                            <div class="table-actions">
                                <button type="button" class="details-btn"
                                    data-family-id="{{ $family->display_number }}"
                                    data-family-name="{{ $family->name }}"
                                    data-family-head="{{ $family->head_name }}"
                                    data-family-national-id="{{ $family->national_id }}"
                                    data-family-phone="{{ $family->phone }}"
                                    data-family-address="{{ $family->address }}"
                                    data-family-count="{{ $family->individuals_count }}"
                                    data-family-facility="{{ $family->facility->name ?? 'غير محدد' }}"
                                    data-family-status="{{ $family->status }}"
                                    data-bs-toggle="modal" data-bs-target="#familyDetails">
                                    <i class="bi bi-eye"></i>
                                    عرض التفاصيل
                                </button>
                                <button type="button" class="edit-btn"
                                    data-edit-id="{{ $family->id }}"
                                    data-edit-name="{{ $family->name }}"
                                    data-edit-head="{{ $family->head_name }}"
                                    data-edit-national-id="{{ $family->national_id }}"
                                    data-edit-phone="{{ $family->phone }}"
                                    data-edit-address="{{ $family->address }}"
                                    data-edit-facility="{{ $family->facility_id }}"
                                    data-edit-status="{{ $family->status }}"
                                    data-bs-toggle="modal" data-bs-target="#editFamilyModal">
                                    <i class="bi bi-pencil"></i>
                                    تعديل
                                </button>
                                <form method="POST" action="{{ url('/families/' . $family->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الأسرة؟ سيتم حذف جميع أفرادها المرتبطين بها أيضًا.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">
                                        <i class="bi bi-trash3"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="familyDetails" tabindex="-1" aria-labelledby="familyDetailsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="familyDetailsLabel">تفاصيل الأسرة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <p><strong>رقم الأسرة:</strong> <span id="detailFamilyId"></span></p>
                <p><strong>اسم الأسرة:</strong> <span id="detailFamilyName"></span></p>
                <p><strong>اسم رب الأسرة:</strong> <span id="detailFamilyHead"></span></p>
                <p><strong>رقم الهوية:</strong> <span id="detailFamilyNationalId"></span></p>
                <p><strong>رقم الهاتف:</strong> <span id="detailFamilyPhone"></span></p>
                <p><strong>العنوان:</strong> <span id="detailFamilyAddress"></span></p>
                <p><strong>عدد الأفراد:</strong> <span id="detailFamilyCount"></span></p>
                <p><strong>المرفق:</strong> <span id="detailFamilyFacility"></span></p>
                <p><strong>الحالة:</strong> <span id="detailFamilyStatus"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addFamilyModal" tabindex="-1" aria-labelledby="addFamilyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ url('/families') }}">
            @csrf
            <input type="hidden" name="_form" value="add_family">
            <div class="modal-header">
                <h5 class="modal-title" id="addFamilyModalLabel">تسجيل أسرة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">اسم الأسرة</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="مثال: أسرة سالم" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">اسم رب الأسرة رباعي </label>
                    <input type="text" name="head_name" class="form-control @error('head_name') is-invalid @enderror" placeholder="اسم رب الأسرة" value="{{ old('head_name') }}" required>
                    @error('head_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهوية</label>
                    <input type="text" name="national_id" id="addFamilyNationalId" class="form-control @error('national_id') is-invalid @enderror" placeholder="8 أرقام" value="{{ old('national_id') }}" inputmode="numeric" pattern="[0-9]{8}" minlength="8" maxlength="8" required>
                    <div class="form-text">أدخل رقم الهوية </div>
                    @error('national_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="text" name="phone" id="addFamilyPhone" class="form-control @error('phone') is-invalid @enderror" placeholder="10 أرقام" value="{{ old('phone') }}" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" required>
                    <div class="form-text">أدخل رقم الهاتف</div>
                    @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="عنوان الأسرة" value="{{ old('address') }}" required>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">المرفق السكني</label>
                    <select name="facility_id" class="form-select @error('facility_id') is-invalid @enderror">
                        <option value="">لم يتم التحديد حالياً</option>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}" {{ (string) old('facility_id') === (string) $facility->id ? 'selected' : '' }} {{ $facility->status !== 'نشط' ? 'disabled' : '' }}>
                                {{ $facility->name }}{{ $facility->status !== 'نشط' ? ' (تحت الصيانة)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('facility_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <small class="text-muted">يمكن تحديد المرفق الآن أو لاحقاً، ويُحسب الإشغال عند تسجيل وصول الأسرة.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">الحالة</label>
                    <input type="text" class="form-control" value="مقيمة" disabled>
                    <small class="text-muted">تتغير الحالة تلقائياً عند تسجيل الوصول أو المغادرة.</small>
                </div>
                <small class="text-muted">عدد الأفراد سيُحسب تلقائيًا عند تسجيل أفراد الأسرة في صفحة الأفراد.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ الأسرة</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editFamilyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="editFamilyForm" action="{{ url('/families') }}">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">تعديل بيانات الأسرة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">اسم الأسرة</label>
                    <input type="text" name="name" id="editFamilyName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">اسم رب الأسرة</label>
                    <input type="text" name="head_name" id="editFamilyHead" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهوية</label>
                    <input type="text" name="national_id" id="editFamilyNationalId" class="form-control" inputmode="numeric" pattern="[0-9]{8}" minlength="8" maxlength="8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="text" name="phone" id="editFamilyPhone" class="form-control" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="address" id="editFamilyAddress" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">المرفق السكني</label>
                    <select name="facility_id" id="editFamilyFacility" class="form-select">
                        <option value="">لم يتم التحديد حالياً</option>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}">{{ $facility->name }}{{ $facility->status !== 'نشط' ? ' (تحت الصيانة)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">الحالة الحالية</label>
                    <input type="text" id="editFamilyStatus" class="form-control" value="" disabled>
                    <small class="text-muted">تتغير الحالة تلقائياً من خلال تسجيل الوصول والمغادرة.</small>
                </div>
                <small class="text-muted">عدد الأفراد يُحسب تلقائيًا ولا يحتاج إلى تعديل يدوي.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .table-actions { display:flex; align-items:center; flex-wrap:wrap; gap:7px; }
    .table-actions form { margin:0; }
    .table-actions button, .add-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:6px;
        border:0; border-radius:8px; padding:8px 12px; font-size:13px;
        font-weight:600; line-height:1.3; transition:all .2s ease; cursor:pointer;
    }
    .table-actions button:hover, .add-btn:hover { transform:translateY(-1px); filter:brightness(.96); }
    .table-actions .details-btn { background:#e8f1ff; color:#245da8; }
    .table-actions .edit-btn { background:#fff3d9; color:#956400; }
    .table-actions .delete-btn { background:#fde8e8; color:#b42318; }
    .add-btn { box-shadow:0 2px 6px rgba(0,0,0,.08); }
    @media (max-width:576px) { .table-actions button { padding:7px 9px; font-size:12px; } }
</style>
@endpush

@push('scripts')
<script>
    const searchInput = document.getElementById('familySearch');
    const table = document.getElementById('familiesTable');
    const noResults = document.getElementById('noResults');

    searchInput.addEventListener('input', function() {
        const searchText = this.value.trim().toLowerCase();
        const rows = table.querySelectorAll('tbody tr.family-row');
        let found = 0;

        rows.forEach(function(row) {
            const searchableText = (row.textContent + ' ' + (row.dataset.ownerName || '')).toLowerCase();
            const matches = searchableText.includes(searchText);
            row.style.display = matches ? '' : 'none';
            if (matches) found++;
        });

        table.querySelectorAll('tbody tr.employee-heading').forEach(function(heading) {
            const group = heading.dataset.ownerGroup;
            const hasVisibleRows = Array.from(rows).some(function(row) {
                return row.dataset.ownerGroup === group && row.style.display !== 'none';
            });
            heading.style.display = hasVisibleRows ? '' : 'none';
        });

        noResults.style.display = found === 0 ? '' : 'none';
    });

    document.getElementById('familyDetails').addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const fields = {
            detailFamilyId: 'data-family-id',
            detailFamilyName: 'data-family-name',
            detailFamilyHead: 'data-family-head',
            detailFamilyNationalId: 'data-family-national-id',
            detailFamilyPhone: 'data-family-phone',
            detailFamilyAddress: 'data-family-address',
            detailFamilyCount: 'data-family-count',
            detailFamilyFacility: 'data-family-facility',
            detailFamilyStatus: 'data-family-status'
        };

        Object.keys(fields).forEach(function(id) {
            document.getElementById(id).textContent = button.getAttribute(fields[id]) || '—';
        });
    });

    // Keep identity and phone values numeric and within their exact permitted lengths.
    [
        { id: 'addFamilyNationalId', length: 8 },
        { id: 'addFamilyPhone', length: 10 },
        { id: 'editFamilyNationalId', length: 8 },
        { id: 'editFamilyPhone', length: 10 }
    ].forEach(function(field) {
        const input = document.getElementById(field.id);
        if (!input) return;
        input.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, field.length);
        });
    });

    // Reopen the add-family modal after validation errors without losing entered values.
    @if ($errors->any() && old('_form') === 'add_family')
        const addFamilyModal = new bootstrap.Modal(document.getElementById('addFamilyModal'));
        addFamilyModal.show();
        @if ($errors->has('national_id'))
            document.getElementById('addFamilyNationalId').focus();
        @endif
    @endif

    document.getElementById('editFamilyModal').addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('editFamilyForm').action = '/families/' + button.getAttribute('data-edit-id');
        document.getElementById('editFamilyName').value = button.getAttribute('data-edit-name') || '';
        document.getElementById('editFamilyHead').value = button.getAttribute('data-edit-head') || '';
        document.getElementById('editFamilyNationalId').value = button.getAttribute('data-edit-national-id') || '';
        document.getElementById('editFamilyPhone').value = button.getAttribute('data-edit-phone') || '';
        document.getElementById('editFamilyAddress').value = button.getAttribute('data-edit-address') || '';
        document.getElementById('editFamilyFacility').value = button.getAttribute('data-edit-facility') || '';
        document.getElementById('editFamilyStatus').value = button.getAttribute('data-edit-status') || 'مقيمة';
    });
</script>
@endpush

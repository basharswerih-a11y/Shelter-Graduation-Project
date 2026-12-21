@extends('layouts.layout')
@section('title', 'الأفراد')
@section('header', 'الأفراد')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>الأفراد</h4>
        <p>عرض وإدارة بيانات الأفراد في المركز</p>
    </div>

    <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addIndividualModal" {{ $families->isEmpty() ? 'disabled' : '' }}>
        <i class="bi bi-plus-lg"></i>
        إضافة فرد
    </button>
</div>

<div class="panel">
    <h5>قائمة الأفراد</h5>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($families->isEmpty())
        <div class="alert alert-warning">يجب تسجيل أسرة أولاً قبل إضافة أفراد إليها.</div>
    @endif

    <input type="text" id="indiviualsSearch" class="form-control mb-3" placeholder="ابحث عن فرد...">
    <div class="table-responsive">
        <table class="table table-hover" id="indiviualsTable">
            <thead>
                <tr>
                    <th>رقم الفرد</th>
                    <th>الاسم</th>
                    <th>الأسرة التابعة</th>
                    @if (auth()->user()->role === 'admin')
                        <th>الموظف المسؤول</th>
                    @endif
                    <th>العمر</th>
                    <th>الجنس</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                <tr id="noResults" style="display: none;">
                    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center text-muted">لا توجد نتائج مطابقة للبحث</td>
                </tr>

                @forelse ($individuals as $person)
                <tr class="individual-row">
                    <td>{{ $person->display_number ?? $person->id }}</td>
                    <td>{{ $person->name }}</td>
                    <td>{{ optional($person->family)->name ?? 'غير محددة' }}</td>
                    @if (auth()->user()->role === 'admin')
                        <td>{{ optional(optional($person->family)->creator)->name ?? 'غير محدد' }}</td>
                    @endif
                    <td>{{ $person->age ?? '—' }}</td>
                    <td>{{ $person->gender ?? '—' }}</td>
                    <td>
                        <div class="table-actions">
                        <button type="button" class="details-btn"
                            data-indiviuals-id="{{ $person->display_number ?? $person->id }}"
                            data-indiviuals-name="{{ $person->name }}"
                            data-indiviuals-family="{{ optional($person->family)->name ?? 'غير محددة' }}"
                            data-indiviuals-creator="{{ optional(optional($person->family)->creator)->name ?? 'غير محدد' }}"
                            data-indiviuals-age="{{ $person->age ?? '—' }}"
                            data-indiviuals-gender="{{ $person->gender ?? '—' }}"
                            data-bs-toggle="modal" data-bs-target="#indiviualsDetails">
                            <i class="bi bi-eye"></i>
                            عرض التفاصيل
                        </button>
                        <button type="button" class="edit-btn"
                            data-edit-id="{{ $person->id }}"
                            data-edit-name="{{ $person->name }}"
                            data-edit-family="{{ $person->family_id }}"
                            data-edit-age="{{ $person->age }}"
                            data-edit-gender="{{ $person->gender }}"
                            data-bs-toggle="modal" data-bs-target="#editIndividualModal">
                            <i class="bi bi-pencil"></i>
                            تعديل
                        </button>
                        <form method="POST" action="{{ url('/individuals/' . $person->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الفرد؟ سيتم تحديث عدد أفراد أسرته تلقائيًا.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                <i class="bi bi-trash3"></i> حذف
                            </button>
                        </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center text-muted">لا توجد أفراد مسجلون حتى الآن</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="indiviualsDetails" tabindex="-1" aria-labelledby="indiviualsDetailsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="indiviualsDetailsLabel">تفاصيل الفرد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <p><strong>رقم الفرد :</strong> <span id="detailindiviualsId"></span></p>
                <p><strong>الاسم :</strong> <span id="detailindiviualsName"></span></p>
                <p><strong>الأسرة التابعة :</strong> <span id="detailindiviualsFamily"></span></p>
                @if (auth()->user()->role === 'admin')
                    <p><strong>الموظف المسؤول :</strong> <span id="detailindiviualsCreator"></span></p>
                @endif
                <p><strong>العمر :</strong> <span id="detailindiviualsAge"></span></p>
                <p><strong>الجنس :</strong> <span id="detailindiviualsGender"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addIndividualModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ url('/individuals') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">إضافة فرد جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الأسرة التابعة</label>
                    <select name="family_id" class="form-select" required>
                        <option value="">اختر الأسرة</option>
                        @foreach ($families as $family)
                            <option value="{{ $family->id }}" {{ old('family_id') == $family->id ? 'selected' : '' }}>{{ $family->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">العمر</label>
                        <input type="number" name="age" class="form-control" min="0" max="120" value="{{ old('age') }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">الجنس</label>
                        <select name="gender" class="form-select" required>
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ الفرد</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editIndividualModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="editIndividualForm" action="{{ url('/individuals') }}">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">تعديل بيانات الفرد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الأسرة التابعة</label>
                    <select name="family_id" id="editFamily" class="form-select" required>
                        @foreach ($families as $family)
                            <option value="{{ $family->id }}">{{ $family->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">العمر</label>
                        <input type="number" name="age" id="editAge" class="form-control" min="0" max="120" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">الجنس</label>
                        <select name="gender" id="editGender" class="form-select" required>
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                        </select>
                    </div>
                </div>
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
    const searchInput = document.getElementById('indiviualsSearch');
    const table = document.getElementById('indiviualsTable');
    const noResults = document.getElementById('noResults');

    searchInput.addEventListener('input', function () {
        const searchText = this.value.trim().toLowerCase();
        const rows = table.querySelectorAll('tbody tr.individual-row');
        let found = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLowerCase().includes(searchText);
            row.style.display = matches ? '' : 'none';
            if (matches) found++;
        });

        if (noResults) noResults.style.display = found === 0 ? '' : 'none';
    });

    const individualsDetailsModal = document.getElementById('indiviualsDetails');
    individualsDetailsModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('detailindiviualsId').textContent = button.getAttribute('data-indiviuals-id');
        document.getElementById('detailindiviualsName').textContent = button.getAttribute('data-indiviuals-name');
        document.getElementById('detailindiviualsFamily').textContent = button.getAttribute('data-indiviuals-family');
        const creatorDetail = document.getElementById('detailindiviualsCreator');
        if (creatorDetail) creatorDetail.textContent = button.getAttribute('data-indiviuals-creator') || 'غير محدد';
        document.getElementById('detailindiviualsAge').textContent = button.getAttribute('data-indiviuals-age');
        document.getElementById('detailindiviualsGender').textContent = button.getAttribute('data-indiviuals-gender');
    });

    const editModal = document.getElementById('editIndividualModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('editIndividualForm').action = '/individuals/' + button.getAttribute('data-edit-id');
        document.getElementById('editName').value = button.getAttribute('data-edit-name');
        document.getElementById('editFamily').value = button.getAttribute('data-edit-family');
        document.getElementById('editAge').value = button.getAttribute('data-edit-age') || '';
        document.getElementById('editGender').value = button.getAttribute('data-edit-gender') || 'ذكر';
    });
</script>
@endpush

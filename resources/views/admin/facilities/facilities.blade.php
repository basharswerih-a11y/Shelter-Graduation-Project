@extends('layouts.layout')

@section('title', 'مرافق المركز')
@section('header', 'مرافق المركز')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>مرافق المركز</h4>
        <p>إدارة القاعات والغرف والخدمات ومتابعة الإشغال الفعلي</p>
    </div>

    @if ($isAdmin)
        <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
            <i class="bi bi-plus-lg"></i>
            إضافة مرفق
        </button>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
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

<div class="panel">
    <h5>قائمة المرافق</h5>

    <input type="text" id="facilitySearch" class="form-control mb-3" placeholder="ابحث عن مرفق...">

    <div class="table-responsive">
        <table class="table table-hover" id="facilitiesTable">
            <thead>
                <tr>
                    <th>اسم المرفق</th>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>السعة (أفراد)</th>
                    <th>الإشغال الفعلي</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                <tr id="noResults" style="{{ $facilities->count() ? 'display: none;' : '' }}">
                    <td colspan="7" class="text-center text-muted">
                        {{ $facilities->count() ? 'لا توجد نتائج مطابقة للبحث' : 'لا توجد مرافق مسجلة حتى الآن' }}
                    </td>
                </tr>

                @php
                    $facilityBadge = [
                        'نشط' => 'bg-success',
                        'ممتلئ' => 'bg-warning text-dark',
                        'تحت الصيانة' => 'bg-danger',
                    ];
                @endphp

                @foreach ($facilities as $facility)
                    <tr>
                        <td>{{ $facility->name }}</td>
                        <td>{{ $facility->address ?: 'غير محدد' }}</td>
                        <td>{{ $facility->type }}</td>
                        <td>{{ $facility->capacity ?: 'غير محددة' }}</td>
                        <td>
                            @if ($facility->type === 'خدمات')
                                —
                            @else
                                {{ $facility->occupied }} / {{ $facility->capacity ?: 'غير محددة' }}
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $facilityBadge[$facility->display_status] ?? 'bg-secondary' }}">
                                {{ $facility->display_status }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ url('/facilities/' . $facility->id) }}" class="details-btn"><i class="bi bi-eye"></i> عرض التفاصيل</a>
                                @if ($isAdmin)
                                    <button type="button" class="edit-btn"
                                        data-edit-id="{{ $facility->id }}"
                                        data-edit-name="{{ $facility->name }}"
                                        data-edit-address="{{ $facility->address }}"
                                        data-edit-type="{{ $facility->type }}"
                                        data-edit-capacity="{{ $facility->capacity }}"
                                        data-edit-status="{{ $facility->status }}"
                                        data-bs-toggle="modal" data-bs-target="#editFacilityModal">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </button>
                                    <form method="POST" action="{{ url('/facilities/' . $facility->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المرفق؟ ستبقى الأسر محفوظة دون مرفق محدد.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn"><i class="bi bi-trash3"></i> حذف</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <small class="text-muted">يُحسب الإشغال من أفراد الأسر التي آخر حركة لها هي «وصول» والمُسندة إلى المرفق. الأسر التي غادرت أو لم تسجل وصولاً لا تدخل في الإشغال.</small>
</div>

@if ($isAdmin)
    <div class="modal fade" id="addFacilityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ url('/facilities') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة مرفق جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم المرفق</label>
                        <input type="text" name="name" class="form-control" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عنوان المرفق</label>
                        <input type="text" name="address" class="form-control" maxlength="1000" placeholder="المنطقة أو الشارع أو أقرب معلم">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">النوع</label>
                        <select name="type" class="form-select" required>
                            <option value="سكن عائلي">سكن عائلي</option>
                            <option value="سكن جماعي">سكن جماعي</option>
                            <option value="خدمات">خدمات</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السعة (عدد الأفراد)</label>
                        <input type="number" name="capacity" class="form-control" min="1" max="1000000" placeholder="اتركه فارغاً إذا لم تكن هناك سعة محددة">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select" required>
                            <option value="نشط">نشط</option>
                            <option value="تحت الصيانة">تحت الصيانة</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editFacilityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" id="editFacilityForm" action="{{ url('/facilities') }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل بيانات المرفق</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم المرفق</label>
                        <input type="text" name="name" id="editFacilityName" class="form-control" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عنوان المرفق</label>
                        <input type="text" name="address" id="editFacilityAddress" class="form-control" maxlength="1000" placeholder="المنطقة أو الشارع أو أقرب معلم">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">النوع</label>
                        <select name="type" id="editFacilityType" class="form-select" required>
                            <option value="سكن عائلي">سكن عائلي</option>
                            <option value="سكن جماعي">سكن جماعي</option>
                            <option value="خدمات">خدمات</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السعة (عدد الأفراد)</label>
                        <input type="number" name="capacity" id="editFacilityCapacity" class="form-control" min="1" max="1000000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="status" id="editFacilityStatus" class="form-select" required>
                            <option value="نشط">نشط</option>
                            <option value="تحت الصيانة">تحت الصيانة</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
@endif

@endsection

@push('styles')
<style>
    .add-btn {
        background-color: #159a91;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
    }
    .add-btn:hover { background-color: #117c75; }
    .add-btn i { margin-left: 5px; }
    .table-actions { display:flex; align-items:center; flex-wrap:wrap; gap:7px; }
    .table-actions form { margin:0; }
    .table-actions button {
        display:inline-flex; align-items:center; justify-content:center; gap:6px;
        border:0; border-radius:8px; padding:8px 12px; font-size:13px;
        font-weight:600; line-height:1.3; cursor:pointer;
    }
    .table-actions .details-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 12px; border-radius:8px; font-size:13px; font-weight:600; line-height:1.3; background:#e8f4f3; color:#117c75; text-decoration:none; }
    .table-actions .edit-btn { background:#fff3d9; color:#956400; }
    .table-actions .delete-btn { background:#fde8e8; color:#b42318; }
</style>
@endpush

@push('scripts')
<script>
    const searchInput = document.getElementById('facilitySearch');
    const table = document.getElementById('facilitiesTable');
    const noResults = document.getElementById('noResults');

    searchInput.addEventListener('input', function() {
        const searchText = this.value.trim().toLowerCase();
        const rows = table.querySelectorAll('tbody tr:not(#noResults)');
        let found = 0;

        rows.forEach(function(row) {
            const matches = row.textContent.toLowerCase().includes(searchText);
            row.style.display = matches ? '' : 'none';
            if (matches) found++;
        });

        noResults.style.display = found === 0 ? '' : 'none';
    });

    @if ($isAdmin)
        document.getElementById('editFacilityModal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('editFacilityForm').action = '/facilities/' + button.getAttribute('data-edit-id');
            document.getElementById('editFacilityName').value = button.getAttribute('data-edit-name') || '';
            document.getElementById('editFacilityAddress').value = button.getAttribute('data-edit-address') || '';
            document.getElementById('editFacilityType').value = button.getAttribute('data-edit-type') || '';
            document.getElementById('editFacilityCapacity').value = button.getAttribute('data-edit-capacity') || '';
            document.getElementById('editFacilityStatus').value = button.getAttribute('data-edit-status') || 'نشط';
        });
    @endif
</script>
@endpush

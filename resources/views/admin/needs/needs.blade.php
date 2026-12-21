@extends('layouts.layout')

@section('title', 'متابعة الاحتياجات')
@section('header', 'متابعة الاحتياجات')

@push('styles')
<style>.needs-page{width:100%}.needs-page .page-heading{background:#17243a;color:#fff;border-right:5px solid #159a91;border-radius:16px;padding:26px;margin-bottom:24px;box-shadow:0 5px 18px rgba(23,36,58,.07)}.needs-page .needs-eyebrow{display:inline-flex;align-items:center;gap:7px;color:#8fe0d6;font-size:12px;margin-bottom:12px}.needs-page .needs-title{color:#fff;font-size:23px;font-weight:bold;margin-bottom:10px}.needs-page .needs-subtitle{color:#c3d1df;font-size:13px;line-height:1.9;margin:0}.needs-page .add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 17px;background:#159a91;color:#fff;border:1px solid #159a91;border-radius:9px;font-size:13px;font-weight:600;transition:.2s ease}.needs-page .add-btn:hover{background:#117a73;border-color:#117a73}.needs-page .needs-stats{margin-bottom:24px}.needs-page .stat-card{height:100%;padding:20px;background:#fff;border:1px solid #edf0f5;border-radius:14px;box-shadow:0 4px 15px rgba(30,50,80,.03);transition:transform .2s ease,box-shadow .2s ease}.needs-page .stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(30,50,80,.07)}.needs-page .stat-top{display:flex;align-items:center;gap:11px;margin-bottom:18px}.needs-page .stat-icon{display:flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:11px;font-size:20px;margin:0;flex-shrink:0}.needs-page .stat-total .stat-icon{background:#e9f0ff;color:#3563c9}.needs-page .stat-urgent .stat-icon{background:#ffe8e8;color:#dc3545}.needs-page .stat-processing .stat-icon{background:#fff4d8;color:#b78103}.needs-page .stat-completed .stat-icon{background:#e5f7ef;color:#198754}.needs-page .stat-label{color:#69778c;font-size:12px;font-weight:600}.needs-page .stat-card h3{color:#17243a;font-size:29px;font-weight:bold;margin:0 0 8px}.needs-page .stat-card p{color:#8792a3;font-size:12px;margin:0}.needs-page .needs-panel{background:#fff;border:1px solid #edf0f5;border-radius:14px;padding:24px;box-shadow:0 4px 15px rgba(30,50,80,.03)}.needs-page .panel-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap;margin-bottom:22px}.needs-page .panel-heading h5{color:#17243a;font-size:17px;font-weight:bold;margin-bottom:8px}.needs-page .panel-heading p{color:#8792a3;font-size:13px;margin:0}.needs-page .results-count{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border-radius:8px;background:#edf9f7;color:#13877f;font-size:12px;font-weight:600}.needs-page .needs-filters{display:grid;grid-template-columns:minmax(200px,1fr) minmax(150px,210px) minmax(150px,210px);gap:12px;margin-bottom:20px}.needs-page .search-box,.needs-page .filter-box{position:relative;display:flex;align-items:center}.needs-page .search-box>i,.needs-page .filter-box>i{position:absolute;right:13px;z-index:2;color:#8491a4;font-size:15px;pointer-events:none}.needs-page .needs-filters .form-control,.needs-page .needs-filters .form-select{min-height:43px;padding:9px 38px 9px 12px;border:1px solid #dfe5ed;border-radius:9px;background-color:#fbfcfe;color:#354258;font-size:12px}.needs-page .needs-filters .form-select{padding-left:30px}.needs-page .needs-filters .form-control:focus,.needs-page .needs-filters .form-select:focus{border-color:#159a91;box-shadow:0 0 0 3px rgba(21,154,145,.11);background-color:#fff}.needs-page .needs-table-wrap{border:1px solid #edf0f5;border-radius:10px}.needs-page .needs-table{margin:0;vertical-align:middle;white-space:nowrap}.needs-page .needs-table thead th{padding:15px 14px;background:#f4f7fb;color:#526176;border-bottom:1px solid #e6ebf2;font-size:12px;font-weight:700}.needs-page .needs-table tbody td{padding:15px 14px;color:#354258;border-bottom:1px solid #f0f2f6;font-size:12px}.needs-page .needs-table tbody tr:last-child td{border-bottom:none}.needs-page .needs-table tbody tr:hover td{background:#f8fbff}.needs-page .request-number{display:inline-block;padding:5px 9px;background:#edf0f5;color:#526176;border-radius:6px;font-weight:bold;font-size:12px}.needs-page .family-cell{display:flex;align-items:center;gap:9px}.needs-page .family-icon{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;flex-shrink:0;background:#edf9f7;color:#159a91;border-radius:9px;font-size:16px}.needs-page .need-type{color:#253247;font-weight:600}.needs-page .need-badge{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:7px;font-size:11px;font-weight:600}.needs-page .badge-dot{width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0}.needs-page .priority-urgent{background:#ffe8e8;color:#cf3340}.needs-page .priority-medium{background:#fff4d8;color:#a87500}.needs-page .priority-normal{background:#e9f0ff;color:#3563c9}.needs-page .status-new{background:#edf0f5;color:#64748b}.needs-page .status-processing{background:#fff4d8;color:#a87500}.needs-page .status-completed{background:#e5f7ef;color:#198754}.needs-page .need-badge.status-rejected{background:#fde8e8;color:#a61b1b}.needs-page .action-buttons{display:flex;align-items:center;gap:7px}.needs-page .action-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:7px 9px;border-radius:7px;font-size:11px;transition:.2s ease}.needs-page .action-status{background:#edf9f7;color:#13877f;border:1px solid #cdebe6}.needs-page .action-status:hover{background:#159a91;border-color:#159a91;color:#fff}.needs-page .action-edit{background:#fff4d8;color:#956400;border:1px solid #f3e2b4}.needs-page .action-edit:hover{background:#e8a817;border-color:#e8a817;color:#fff}.needs-page .action-history{background:#f2f5fa;color:#526176;border:1px solid #e2e8f0}.needs-page .action-history:hover{background:#17243a;border-color:#17243a;color:#fff}.needs-page .empty-state{padding:35px 15px;text-align:center;white-space:normal}.needs-page .empty-state>i{display:inline-flex;align-items:center;justify-content:center;width:55px;height:55px;margin-bottom:14px;border-radius:14px;background:#edf9f7;color:#159a91;font-size:25px}.needs-page .empty-state h6{color:#253247;font-weight:bold;margin-bottom:8px}.needs-page .empty-state p{color:#8792a3;font-size:12px;margin:0}.needs-page .table-footer{display:flex;align-items:center;gap:7px;margin-top:18px;color:#8792a3;font-size:12px}.needs-page .table-footer i{color:#159a91}.needs-modal{border:none;border-radius:14px;overflow:hidden;box-shadow:0 12px 35px rgba(23,36,58,.15)}.needs-modal .modal-header{display:flex;align-items:center;justify-content:space-between;padding:19px 22px;background:#17243a;color:#fff;border-bottom:3px solid #159a91}.needs-modal .modal-title{color:#fff;font-size:16px;font-weight:bold;margin-top:5px}.needs-modal .modal-eyebrow{display:block;color:#8fe0d6;font-size:11px}.needs-modal .btn-close{filter:invert(1)}.needs-modal .modal-body{padding:24px}.needs-modal .form-field{margin-bottom:20px}.needs-modal .form-field:last-child{margin-bottom:0}.needs-modal .form-label{display:block;color:#354258;font-size:13px;font-weight:600;margin-bottom:9px}.needs-modal .form-control,.needs-modal .form-select{min-height:44px;border:1px solid #dfe5ed;border-radius:8px;font-size:13px}.needs-modal .form-control:focus,.needs-modal .form-select:focus{border-color:#159a91;box-shadow:0 0 0 3px rgba(21,154,145,.11)}.needs-modal .modal-footer{padding:16px 22px;border-top:1px solid #edf0f5;gap:8px}.needs-modal .modal-footer .btn{padding:9px 15px;border-radius:8px;font-size:12px}.needs-modal .modal-footer .btn-light{border:1px solid #dfe5ed;background:#f7f9fc;color:#526176}.needs-modal .history-request-name{padding:12px 14px;background:#f4f7fb;color:#17243a;border-radius:8px;font-size:13px;font-weight:bold;margin-bottom:15px}.needs-modal .history-list .list-group-item{display:flex;align-items:center;gap:10px;padding:13px 14px;border-color:#edf0f5;color:#354258;font-size:13px}.needs-modal .history-list .list-group-item i{font-size:17px}.needs-modal .need-history-meta{color:#6b7280;font-size:.85rem;margin-top:5px}.needs-modal .need-history-note{margin-top:7px;padding:8px 10px;background:#fff5f5;border-radius:8px;white-space:pre-wrap}.needs-page .needs-alert{margin-bottom:18px}
@media(max-width:992px){.needs-page .needs-filters{grid-template-columns:1fr 1fr}.needs-page .search-box{grid-column:1/-1}}
@media(max-width:768px){.needs-page .page-heading{padding:22px 18px;border-radius:13px}.needs-page .needs-title{font-size:20px}.needs-page .add-btn{width:100%}.needs-page .needs-panel{padding:17px 12px}.needs-page .needs-filters{grid-template-columns:1fr}.needs-page .search-box{grid-column:auto}.needs-page .panel-heading{align-items:flex-start}.needs-page .needs-table thead th,.needs-page .needs-table tbody td{padding:12px 10px}.needs-modal .modal-body{padding:19px}.needs-page .action-buttons{flex-wrap:wrap}
}
</style>
@endpush

@section('content')
<div class="needs-page">
    @if (session('success'))
        <div class="alert alert-success needs-alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger needs-alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="needs-eyebrow">
                <i class="bi bi-clipboard2-pulse"></i>
                إدارة الخدمات والمساعدات
            </span>
            <h4 class="needs-title">متابعة احتياجات الأسر</h4>
            <p class="needs-subtitle">متابعة الطلبات وتحديد الأولويات ومراقبة حالة الاحتياجات داخل المركز</p>
        </div>
        <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addNeedModal">
            <i class="bi bi-plus-lg"></i> تسجيل احتياج جديد
        </button>
    </div>

    <div class="row g-3 needs-stats">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-total">
                <div class="stat-top"><span class="stat-icon"><i class="bi bi-clipboard-data"></i></span><span class="stat-label">جميع الطلبات</span></div>
                <h3 id="totalNeeds">{{ $needs->count() }}</h3>
                <p>إجمالي الاحتياجات المسجلة</p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-urgent">
                <div class="stat-top"><span class="stat-icon"><i class="bi bi-exclamation-triangle"></i></span><span class="stat-label">أولوية عاجلة</span></div>
                <h3 id="urgentNeeds">{{ $needs->where('priority', 'عاجلة')->count() }}</h3>
                <p>تحتاج إلى متابعة سريعة</p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-processing">
                <div class="stat-top"><span class="stat-icon"><i class="bi bi-arrow-repeat"></i></span><span class="stat-label">قيد المعالجة</span></div>
                <h3 id="processingNeeds">{{ $needs->where('status', 'قيد المعالجة')->count() }}</h3>
                <p>طلبات يجري العمل عليها</p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-completed">
                <div class="stat-top"><span class="stat-icon"><i class="bi bi-check2-circle"></i></span><span class="stat-label">تمت تلبيتها</span></div>
                <h3 id="completedNeeds">{{ $needs->where('status', 'مكتمل')->count() }}</h3>
                <p>طلبات تم إنجازها</p>
            </div>
        </div>
    </div>

    <div class="needs-panel">
        <div class="panel-heading">
            <div><h5>قائمة الاحتياجات</h5><p>ابحث عن الطلبات وراجع حالتها وأولويتها.</p></div>
            <span class="results-count"><i class="bi bi-list-ul"></i> <span id="visibleNeeds">{{ $needs->count() }}</span> طلب</span>
        </div>

        <div class="needs-filters">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="needSearch" class="form-control" placeholder="ابحث باسم الأسرة أو نوع الاحتياج..." aria-label="البحث في الاحتياجات">
            </div>
            <div class="filter-box">
                <i class="bi bi-flag"></i>
                <select id="priorityFilter" class="form-select" aria-label="فلترة حسب الأولوية">
                    <option value="">كل الأولويات</option><option value="عاجلة">عاجلة</option><option value="متوسطة">متوسطة</option><option value="عادية">عادية</option>
                </select>
            </div>
            <div class="filter-box">
                <i class="bi bi-funnel"></i>
                <select id="statusFilter" class="form-select" aria-label="فلترة حسب الحالة">
                    <option value="">كل الحالات</option><option value="جديد">جديد</option><option value="قيد المعالجة">قيد المعالجة</option><option value="مكتمل">مكتمل</option><option value="مرفوض">مرفوض</option>
                </select>
            </div>
        </div>

        <div class="table-responsive needs-table-wrap">
            <table class="table needs-table" id="needsTable">
                <thead><tr>
                    <th>رقم الطلب</th><th>الأسرة</th><th>نوع الاحتياج</th><th>الأولوية</th>
                    @if (auth()->user()->role === 'admin')<th>الموظف المسؤول</th>@endif
                    <th>تاريخ التسجيل</th><th>الحالة</th><th class="actions-column">الإجراءات</th>
                </tr></thead>
                <tbody>
                    @php
                        $priorityBadge = ['عاجلة' => 'priority-urgent', 'متوسطة' => 'priority-medium', 'عادية' => 'priority-normal'];
                        $statusBadge = ['جديد' => 'status-new', 'قيد المعالجة' => 'status-processing', 'مكتمل' => 'status-completed', 'مرفوض' => 'status-rejected'];
                        $columnCount = auth()->user()->role === 'admin' ? 8 : 7;
                    @endphp
                    @forelse ($needGroups as $groupKey => $groupNeeds)
                        @if (auth()->user()->role === 'admin')
                            <tr class="employee-heading" data-owner-group="{{ $groupKey }}">
                                <td colspan="{{ $columnCount }}" style="background:#f3f6fa;font-weight:700;color:#344054;">
                                    <i class="bi bi-person-badge"></i>
                                    {{ optional($groupNeeds->first()->creator)->name ?? 'بيانات غير منسوبة لموظف' }}
                                    <span class="text-muted" style="font-weight:400;">({{ $groupNeeds->count() }} احتياج)</span>
                                </td>
                            </tr>
                        @endif
                        @foreach ($groupNeeds as $need)
                            @php
                                $historyData = $need->histories->map(function ($history) {
                                    $isEdit = !$history->old_status && is_string($history->note) && str_starts_with($history->note, 'تعديل بيانات الاحتياج:');
                                    return [
                                        'event' => $isEdit ? 'edit' : ($history->old_status ? 'status' : 'created'),
                                        'old_status' => $history->old_status,
                                        'new_status' => $history->new_status,
                                        'note' => $history->note,
                                        'user' => $history->user ? $history->user->name : 'حساب محذوف',
                                        'date' => $history->created_at ? $history->created_at->timezone('Asia/Gaza')->format('Y-m-d H:i') : '',
                                    ];
                                })->values()->toJson();
                            @endphp
                            <tr class="need-data-row" data-owner-group="{{ $groupKey }}" data-rejection-reason="{{ $need->rejection_reason }}">
                                <td><span class="request-number">#{{ $need->display_number }}</span></td>
                                <td><div class="family-cell"><span class="family-icon"><i class="bi bi-house-heart"></i></span><span>{{ $need->family ? $need->family->name : 'أسرة محذوفة' }}</span></div></td>
                                <td><span class="need-type">{{ $need->type }}</span></td>
                                <td><span class="need-badge {{ $priorityBadge[$need->priority] ?? 'priority-normal' }}"><span class="badge-dot"></span>{{ $need->priority }}</span></td>
                                @if (auth()->user()->role === 'admin')
                                    <td>{{ optional($need->creator)->name ?? 'غير محدد' }}</td>
                                @endif
                                <td>{{ $need->created_at ? $need->created_at->timezone('Asia/Gaza')->format('Y-m-d H:i') : '—' }}</td>
                                <td><span class="need-badge {{ $statusBadge[$need->status] ?? 'status-new' }}"><span class="badge-dot"></span>{{ $need->status }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn action-status" onclick="openNeedStatus(this, {{ $need->id }})" title="تغيير حالة الطلب"><i class="bi bi-arrow-repeat"></i><span>تغيير الحالة</span></button>
                                        <button type="button" class="action-btn action-edit"
                                            data-edit-id="{{ $need->id }}" data-edit-type="{{ $need->type }}"
                                            data-edit-priority="{{ $need->priority }}" onclick="openNeedEdit(this)"
                                            title="تعديل الاحتياج"><i class="bi bi-pencil"></i><span>تعديل</span></button>
                                        <button type="button" class="action-btn action-history" data-history="{{ $historyData }}" onclick="showNeedHistory(this)" title="عرض سجل الطلب"><i class="bi bi-clock-history"></i><span>السجل</span></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr id="emptyNeeds"><td colspan="{{ $columnCount }}"><div class="empty-state"><i class="bi bi-inbox"></i><h6>لا توجد احتياجات مسجلة</h6><p>يمكنك تسجيل أول احتياج باستخدام الزر بالأعلى.</p></div></td></tr>
                    @endforelse
                    <tr id="noNeedsResults" style="display:none"><td colspan="{{ $columnCount }}"><div class="empty-state"><i class="bi bi-search"></i><h6>لا توجد نتائج مطابقة</h6><p>جرّب تغيير كلمات البحث أو خيارات التصفية.</p></div></td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span><i class="bi bi-shield-check"></i> متابعة احتياجات الأسر المسجلة في المركز</span></div>
    </div>
</div>

<div class="modal fade" id="needHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content needs-modal">
            <div class="modal-header"><div><span class="modal-eyebrow">سجل المتابعة</span><h5 class="modal-title">سجل تتبّع الاحتياج</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button></div>
            <div class="modal-body"><h6 id="historyNeedName" class="history-request-name"></h6><ul class="list-group history-list" id="needHistoryList"></ul></div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">إغلاق</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="addNeedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-modal" method="POST" action="{{ url('/needs') }}">
            @csrf
            <div class="modal-header"><div><span class="modal-eyebrow">إدارة الاحتياجات</span><h5 class="modal-title">تسجيل احتياج جديد</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button></div>
            <div class="modal-body">
                <div class="form-field">
                    <label for="needFamily" class="form-label">الأسرة</label>
                    <select name="family_id" id="needFamily" class="form-select" required>
                        <option value="">اختر الأسرة</option>
                        @foreach ($families as $family)
                            <option value="{{ $family->id }}" {{ old('family_id') == $family->id ? 'selected' : '' }}>{{ $family->name }} — رب الأسرة: {{ $family->head_name }}</option>
                        @endforeach
                    </select>
                    @if ($families->isEmpty())<small class="text-danger">لا توجد أسر متاحة لحسابك. سجّل أسرة أولاً.</small>@endif
                </div>
                <div class="form-field"><label for="needType" class="form-label">نوع الاحتياج</label><input type="text" name="type" id="needType" class="form-control" placeholder="مثال: مواد غذائية" maxlength="150" value="{{ old('type') }}" required></div>
                <div class="form-field">
                    <label for="needPriority" class="form-label">الأولوية</label>
                    <select name="priority" id="needPriority" class="form-select" required>
                        <option value="عاجلة" {{ old('priority', 'عاجلة') === 'عاجلة' ? 'selected' : '' }}>عاجلة</option>
                        <option value="متوسطة" {{ old('priority') === 'متوسطة' ? 'selected' : '' }}>متوسطة</option>
                        <option value="عادية" {{ old('priority') === 'عادية' ? 'selected' : '' }}>عادية</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button><button type="submit" class="add-btn" {{ $families->isEmpty() ? 'disabled' : '' }}><i class="bi bi-check2-circle"></i> حفظ الاحتياج</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editNeedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-modal" id="editNeedForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <div><span class="modal-eyebrow">إدارة الاحتياجات</span><h5 class="modal-title">تعديل بيانات الاحتياج</h5></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="form-field">
                    <label for="editNeedType" class="form-label">نوع الاحتياج</label>
                    <input type="text" name="type" id="editNeedType" class="form-control" maxlength="150" required>
                </div>
                <div class="form-field">
                    <label for="editNeedPriority" class="form-label">الأولوية</label>
                    <select name="priority" id="editNeedPriority" class="form-select" required>
                        <option value="عاجلة">عاجلة</option>
                        <option value="متوسطة">متوسطة</option>
                        <option value="عادية">عادية</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="add-btn"><i class="bi bi-check2-circle"></i> حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="changeNeedStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-modal" id="changeNeedStatusForm" method="POST" action="">
            @csrf
            @method('PATCH')
            <div class="modal-header"><div><span class="modal-eyebrow">متابعة الطلب</span><h5 class="modal-title">تحديث حالة الاحتياج</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button></div>
            <div class="modal-body">
                <div class="form-field">
                    <label for="newNeedStatus" class="form-label">الحالة الجديدة</label>
                    <select name="status" id="newNeedStatus" class="form-select" required>
                        <option value="جديد">جديد</option><option value="قيد المعالجة">قيد المعالجة</option><option value="مكتمل">مكتمل</option><option value="مرفوض">مرفوض</option>
                    </select>
                </div>
                <div class="form-field" id="rejectionReasonField" style="display:none">
                    <label for="rejectionReason" class="form-label">سبب الرفض (إلزامي)</label>
                    <textarea name="rejection_reason" id="rejectionReason" class="form-control" rows="3" maxlength="2000" placeholder="اكتب سبب تعذر توفير الاحتياج..."></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button><button type="submit" class="add-btn"><i class="bi bi-check2-circle"></i> حفظ الحالة</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('needsTable');
        if (!table) return;

        const search = document.getElementById('needSearch');
        const priority = document.getElementById('priorityFilter');
        const status = document.getElementById('statusFilter');
        const visible = document.getElementById('visibleNeeds');
        const noResults = document.getElementById('noNeedsResults');
        const rows = Array.from(table.querySelectorAll('tbody tr.need-data-row'));
        const isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
        const statusColumn = isAdmin ? 6 : 5;

        function update() {
            let found = 0;
            let urgent = 0;
            let processing = 0;
            let completed = 0;
            rows.forEach(row => {
                const cells = row.cells;
                const p = cells[3].textContent.trim();
                const s = cells[statusColumn].textContent.trim();
                if (p === 'عاجلة') urgent++;
                if (s === 'قيد المعالجة') processing++;
                if (s === 'مكتمل') completed++;
                const matches = (cells[1].textContent + ' ' + cells[2].textContent).toLowerCase().includes(search.value.trim().toLowerCase())
                    && (!priority.value || p === priority.value)
                    && (!status.value || s === status.value);
                row.style.display = matches ? '' : 'none';
                if (matches) found++;
            });

            // إخفاء عنوان الموظف إذا لم يبقَ تحته أي طلب مطابق للبحث أو الفلاتر.
            table.querySelectorAll('tbody tr.employee-heading').forEach(heading => {
                const group = heading.dataset.ownerGroup;
                const hasVisibleRows = rows.some(row => row.dataset.ownerGroup === group && row.style.display !== 'none');
                heading.style.display = hasVisibleRows ? '' : 'none';
            });

            document.getElementById('totalNeeds').textContent = rows.length;
            document.getElementById('urgentNeeds').textContent = urgent;
            document.getElementById('processingNeeds').textContent = processing;
            document.getElementById('completedNeeds').textContent = completed;
            visible.textContent = found;
            noResults.style.display = found === 0 && rows.length ? '' : 'none';
        }

        search.addEventListener('input', update);
        priority.addEventListener('change', update);
        status.addEventListener('change', update);

        const statusModal = document.getElementById('changeNeedStatusModal');
        const statusForm = document.getElementById('changeNeedStatusForm');
        const statusSelect = document.getElementById('newNeedStatus');
        const reasonField = document.getElementById('rejectionReasonField');
        const reasonInput = document.getElementById('rejectionReason');

        function toggleRejectionReason() {
            const rejected = statusSelect.value === 'مرفوض';
            reasonField.style.display = rejected ? '' : 'none';
            reasonInput.required = rejected;
            if (!rejected) reasonInput.value = '';
        }

        statusSelect.addEventListener('change', toggleRejectionReason);

        window.openNeedEdit = function (button) {
            const editForm = document.getElementById('editNeedForm');
            editForm.action = '{{ url('/needs') }}/' + button.dataset.editId;
            document.getElementById('editNeedType').value = button.dataset.editType || '';
            document.getElementById('editNeedPriority').value = button.dataset.editPriority || 'عاجلة';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editNeedModal')).show();
        };

        window.openNeedStatus = function (button, needId) {
            const row = button.closest('tr');
            const currentStatus = row.cells[statusColumn].textContent.trim();
            statusForm.action = '{{ url('/needs') }}/' + needId + '/status';
            statusSelect.value = currentStatus;
            reasonInput.value = row.dataset.rejectionReason || '';
            toggleRejectionReason();
            bootstrap.Modal.getOrCreateInstance(statusModal).show();
        };

        window.showNeedHistory = function (button) {
            const row = button.closest('tr');
            document.getElementById('historyNeedName').textContent = 'الطلب ' + row.cells[0].textContent.trim() + ' — ' + row.cells[1].textContent.trim();
            const list = document.getElementById('needHistoryList');
            list.replaceChildren();
            let history = [];
            try { history = JSON.parse(button.dataset.history || '[]'); } catch (error) { history = []; }

            history.forEach(item => {
                const li = document.createElement('li');
                const title = document.createElement('div');
                const meta = document.createElement('div');
                if (item.event === 'edit') {
                    title.textContent = 'تم تعديل بيانات الاحتياج';
                } else if (item.event === 'status') {
                    title.textContent = 'تغيير الحالة: من ' + item.old_status + ' إلى ' + item.new_status;
                } else {
                    title.textContent = 'تم تسجيل الاحتياج: ' + item.new_status;
                }
                meta.className = 'need-history-meta';
                meta.textContent = 'بواسطة: ' + item.user + (item.date ? ' — ' + item.date : '');
                li.className = 'list-group-item';
                li.append(title, meta);
                if (item.note) {
                    const note = document.createElement('div');
                    note.className = 'need-history-note';
                    note.textContent = item.note;
                    li.appendChild(note);
                }
                list.appendChild(li);
            });

            if (!history.length) {
                const li = document.createElement('li');
                li.className = 'list-group-item text-secondary';
                li.textContent = 'لا يوجد سجل متابعة لهذا الاحتياج.';
                list.appendChild(li);
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('needHistoryModal')).show();
        };

        update();
    });
</script>
@endpush

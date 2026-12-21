@extends('layouts.layout')

@section('title', 'تفاصيل المرفق')
@section('header', 'تفاصيل المرفق')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>تفاصيل {{ $facility->name }}</h4>
        <p>معلومات المرفق والأسر المسجلة والمرتبطة به</p>
    </div>
    <a href="{{ url('/facilities') }}" class="back-btn"><i class="bi bi-arrow-right"></i> العودة إلى المرافق</a>
</div>

<div class="panel facility-info-panel">
    <div class="section-title"><i class="bi bi-building"></i> المعلومات الأساسية</div>
    <div class="facility-info-grid">
        <div class="info-item"><span>اسم المرفق</span><strong>{{ $facility->name }}</strong></div>
        <div class="info-item"><span>العنوان</span><strong>{{ $facility->address ?: 'غير محدد' }}</strong></div>
        <div class="info-item"><span>نوع المرفق</span><strong>{{ $facility->type }}</strong></div>
        <div class="info-item"><span>الحالة</span>
            <strong>
                @php
                    $displayStatus = \App\Support\FacilityCapacity::displayStatus($facility, $occupied);
                    $statusClass = $displayStatus === 'نشط' ? 'status-active' : ($displayStatus === 'ممتلئ' ? 'status-full' : 'status-maintenance');
                @endphp
                <span class="status-pill {{ $statusClass }}">{{ $displayStatus }}</span>
            </strong>
        </div>
        <div class="info-item"><span>السعة الكلية</span><strong>{{ $facility->capacity ?: 'غير محددة' }} {{ $facility->capacity ? 'فرد' : '' }}</strong></div>
        <div class="info-item"><span>الإشغال الحالي</span><strong>{{ $facility->type === 'خدمات' ? '—' : $occupied . ' فرد' }}</strong></div>
        <div class="info-item"><span>الأماكن المتبقية</span><strong>{{ $facility->type === 'خدمات' || $remaining === null ? 'غير محدد' : $remaining . ' فرد' }}</strong></div>
        <div class="info-item"><span>عدد الأسر المرتبطة المعروضة</span><strong>{{ $families->count() }} أسرة</strong></div>
    </div>
    @if ($facility->capacity && $facility->type !== 'خدمات')
        <div class="capacity-track" aria-label="نسبة الإشغال">
            <div style="width: {{ min(100, ($occupied / max(1, (int) $facility->capacity)) * 100) }}%"></div>
        </div>
        <small class="text-muted">نسبة الإشغال: {{ number_format(min(100, ($occupied / max(1, (int) $facility->capacity)) * 100), 1) }}%</small>
    @endif
</div>

<div class="panel families-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="mb-1">الأسر المرتبطة بالمرفق</h5>
            <small class="text-muted">تظهر لك الأسر التي تسمح صلاحيات حسابك بالاطلاع عليها.</small>
        </div>
        <span class="families-count">{{ $families->count() }} أسرة</span>
    </div>

    @if ($families->isEmpty())
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <p>لا توجد أسر مرتبطة بهذا المرفق ضمن البيانات المتاحة لحسابك.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle facility-families-table">
                <thead>
                    <tr>
                        <th>اسم الأسرة</th>
                        <th>رب الأسرة</th>
                        <th>رقم الهوية</th>
                        <th>رقم التواصل</th>
                        <th>عدد الأفراد وأسماؤهم</th>
                        <th>عنوان الأسرة</th>
                        <th>حالة الأسرة</th>
                        <th>آخر حركة</th>
                        <th>تاريخ التسجيل</th>
                        <th>الموظف المسجل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($families as $family)
                        <tr>
                            <td class="fw-semibold">{{ $family->name }}</td>
                            <td>{{ $family->head_name }}</td>
                            <td>{{ $family->national_id ?: '—' }}</td>
                            <td>{{ $family->phone ?: '—' }}</td>
                            <td>
                                <strong>{{ $family->individuals_count }} فرد</strong>
                                @if ($family->individuals->isNotEmpty())
                                    <ul class="members-list">
                                        @foreach ($family->individuals as $individual)
                                            <li>
                                                {{ $individual->name }}
                                                @if ($individual->age !== null || $individual->gender)
                                                    <small>({{ $individual->age !== null ? $individual->age . ' سنة' : '' }}{{ $individual->age !== null && $individual->gender ? '، ' : '' }}{{ $individual->gender }})</small>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted d-block">لا يوجد أفراد مسجلون</small>
                                @endif
                            </td>
                            <td>{{ $family->address ?: '—' }}</td>
                            <td>
                                <span class="status-pill {{ $family->display_status === 'مقيمة' ? 'status-active' : 'status-left' }}">
                                    {{ $family->display_status }}
                                </span>
                            </td>
                            <td>
                                @if ($family->latestArrival)
                                    {{ $family->latestArrival->type }}
                                    <small class="d-block text-muted">{{ $family->latestArrival->occurred_at ? $family->latestArrival->occurred_at->format('Y-m-d h:i A') : '—' }}</small>
                                @else
                                    <span class="text-muted">لا توجد حركة</span>
                                @endif
                            </td>
                            <td>{{ $family->created_at ? $family->created_at->format('Y-m-d') : '—' }}</td>
                            <td>{{ optional($family->creator)->name ?: 'غير محدد' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .back-btn { display:inline-flex; align-items:center; gap:7px; padding:9px 15px; border-radius:8px; background:#e8f4f3; color:#117c75; text-decoration:none; font-size:14px; font-weight:600; }
    .back-btn:hover { background:#d8eeeb; color:#0d665f; }
    .facility-info-panel, .families-panel { padding:22px; margin-bottom:20px; }
    .section-title { color:#17243a; font-size:17px; font-weight:700; margin-bottom:18px; }
    .section-title i { color:#159a91; margin-left:6px; }
    .facility-info-grid { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:14px; }
    .info-item { min-width:0; padding:13px 14px; border:1px solid #edf0f3; border-radius:10px; background:#fbfcfd; }
    .info-item span { display:block; color:#718096; font-size:12px; margin-bottom:7px; }
    .info-item strong { display:block; color:#263449; font-size:14px; overflow-wrap:anywhere; }
    .status-pill { display:inline-block; border-radius:20px; padding:5px 10px; font-size:12px; font-weight:700; white-space:nowrap; }
    .status-active { background:#e4f6ec; color:#18794e; }
    .status-full { background:#fff2d5; color:#956400; }
    .status-maintenance { background:#fde8e8; color:#b42318; }
    .status-left { background:#eef0f3; color:#596579; }
    .capacity-track { height:9px; background:#edf0f3; border-radius:10px; overflow:hidden; margin:18px 0 7px; }
    .capacity-track div { height:100%; background:#159a91; border-radius:10px; }
    .families-count { background:#e8f4f3; color:#117c75; border-radius:20px; padding:6px 12px; font-weight:700; font-size:13px; }
    .facility-families-table { min-width:1250px; font-size:13px; }
    .facility-families-table thead th { background:#f7f9fb; color:#344054; white-space:nowrap; }
    .facility-families-table td { vertical-align:top; }
    .members-list { margin:7px 0 0; padding-right:18px; min-width:145px; }
    .members-list li { margin-bottom:4px; }
    .members-list small { color:#718096; }
    .empty-state { text-align:center; padding:35px 15px; color:#718096; }
    .empty-state i { display:block; font-size:34px; color:#9aa6b2; margin-bottom:10px; }
    @media (max-width: 992px) { .facility-info-grid { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 576px) { .facility-info-grid { grid-template-columns:1fr; } .facility-info-panel, .families-panel { padding:15px; } }
</style>
@endpush

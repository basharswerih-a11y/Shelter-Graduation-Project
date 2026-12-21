@extends('layouts.layout')

@section('title', 'الرئيسية')
@section('header', 'الرئيسية')

@section('content')
<div class="dashboard-heading">
    <div>
        <h4>مرحبًا بك في الإيواء 👋</h4>
        <p>نظرة عامة مباشرة على الأسر والأفراد والاحتياجات وحركة المركز.</p>
    </div>
    <div class="dashboard-date">
        <i class="bi bi-calendar3 ms-1"></i>
        <span id="dashboardDate"></span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-success"><i class="bi bi-people"></i></div>
            <p>الأسر المسجلة</p>
            <h3>{{ number_format($familiesCount) }}</h3>
            <small>إجمالي الأسر المسجلة في النظام</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-primary"><i class="bi bi-person-vcard"></i></div>
            <p>إجمالي الأفراد</p>
            <h3>{{ number_format($individualsCount) }}</h3>
            <small>الأفراد المرتبطون بالأسر المسجلة</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-warning"><i class="bi bi-box-seam"></i></div>
            <p>الاحتياجات المعلقة</p>
            <h3>{{ number_format($pendingNeedsCount) }}</h3>
            <small>جديدة أو قيد المعالجة</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-danger"><i class="bi bi-exclamation-triangle"></i></div>
            <p>الاحتياجات العاجلة</p>
            <h3>{{ number_format($urgentNeedsCount) }}</h3>
            <small>عاجلة ولم تكتمل بعد</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-success"><i class="bi bi-house-check"></i></div>
            <p>الأسر الموجودة حاليًا</p>
            <h3>{{ number_format($residentFamiliesCount) }}</h3>
            <small>حسب آخر حركة مسجلة لكل أسرة</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-success"><i class="bi bi-check-circle"></i></div>
            <p>الاحتياجات المكتملة</p>
            <h3>{{ number_format($completedNeedsCount) }}</h3>
            <small>طلبات تم تسجيلها كمكتملة</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-primary"><i class="bi bi-box-arrow-in-left"></i></div>
            <p>حالات الوصول اليوم</p>
            <h3>{{ number_format($todayArrivalsCount) }}</h3>
            <small>حركات وصول بتاريخ اليوم</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon text-secondary"><i class="bi bi-door-open"></i></div>
            <p>حالات المغادرة اليوم</p>
            <h3>{{ number_format($todayDeparturesCount) }}</h3>
            <small>حركات مغادرة بتاريخ اليوم</small>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h5>حالة إشغال المركز</h5>
            @if($hasCapacity)
                <div class="d-flex justify-content-between align-items-end gap-2">
                    <strong class="occupancy-number">{{ $occupancyPercentage }}%</strong>
                    <span class="text-secondary small">السعة الإجمالية: {{ number_format($totalCapacity) }} شخص</span>
                </div>
                <div class="progress my-3" style="height: 11px;" role="progressbar" aria-valuenow="{{ $occupancyPercentage }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $occupancyPercentage }}%"></div>
                </div>
                <div class="d-flex justify-content-between small text-secondary">
                    <span>الموجودون: {{ number_format($occupiedPeople) }}</span>
                    <span>المتبقي: {{ number_format($remainingCapacity) }}</span>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-info-circle"></i>
                    <span>لا توجد سعة إجمالية محددة للمرافق النشطة حتى الآن.</span>
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <div class="panel-heading-row">
                <h5>آخر الأنشطة</h5>
                <a href="{{ url('/activity') }}">عرض الكل</a>
            </div>
            @forelse($recentActivities as $activity)
                <div class="dashboard-item">
                    <div class="activity-title">
                        <i class="bi bi-activity text-primary ms-2"></i>
                        <span>{{ $activity->activity_type }}</span>
                    </div>
                    <small class="d-block text-secondary mt-1">{{ $activity->actor_name ?: 'مستخدم غير محدد' }} · {{ $activity->created_at->copy()->timezone('Asia/Gaza')->format('Y-m-d، h:i A') }}</small>
                    @if($activity->description)
                        <p class="activity-description">{{ $activity->description }}</p>
                    @endif
                </div>
            @empty
                <div class="empty-state"><i class="bi bi-inbox"></i><span>لا توجد أنشطة مسجلة حتى الآن.</span></div>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <div class="panel-heading-row">
                <h5>الاحتياجات ذات الأولوية</h5>
                <a href="{{ url('/needs') }}">عرض الكل</a>
            </div>
            @forelse($priorityNeeds as $need)
                <div class="dashboard-item need-row">
                    <div>
                        <strong>{{ $need->type }}</strong>
                        <small class="d-block text-secondary">الأسرة: {{ $need->family->name ?? 'أسرة غير محددة' }} · {{ $need->created_at->copy()->timezone('Asia/Gaza')->format('Y-m-d') }}</small>
                    </div>
                    <span class="badge {{ $need->priority === 'عاجلة' ? 'bg-danger' : ($need->priority === 'متوسطة' ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ $need->priority }}</span>
                </div>
            @empty
                <div class="empty-state"><i class="bi bi-check2-circle"></i><span>لا توجد احتياجات معلقة حاليًا.</span></div>
            @endforelse
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h5>الإجراءات السريعة</h5>
            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/families') }}" class="quick-link"><i class="bi bi-people text-success ms-2"></i>إدارة الأسر</a>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/individuals') }}" class="quick-link"><i class="bi bi-person-vcard text-primary ms-2"></i>إدارة الأفراد</a>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/needs') }}" class="quick-link"><i class="bi bi-clipboard-check text-success ms-2"></i>متابعة الاحتياجات</a>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/arrivals') }}" class="quick-link"><i class="bi bi-arrow-left-right text-primary ms-2"></i>الوصول والمغادرة</a>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/facilities') }}" class="quick-link"><i class="bi bi-building text-success ms-2"></i>إدارة المرافق</a>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="{{ url('/reports') }}" class="quick-link"><i class="bi bi-file-earmark-bar-graph text-primary ms-2"></i>التقارير</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('dashboardDate').textContent = new Intl.DateTimeFormat('ar', {
        year: 'numeric', month: 'long', day: 'numeric', timeZone: 'Asia/Gaza'
    }).format(new Date());
</script>

@push('styles')
<style>
    .dashboard-heading { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; padding:28px; margin-bottom:25px; background:#17243a; color:#fff; border-radius:16px; border-right:5px solid #159a91; }
    .dashboard-heading h4 { color:#fff; font-weight:bold; margin-bottom:10px; }
    .dashboard-heading p { color:#c3d1df; font-size:14px; margin:0; line-height:1.8; }
    .dashboard-date { color:#d5deeb; font-size:13px; white-space:nowrap; }
    .stat-card { position:relative; overflow:hidden; background:#fff; border:1px solid #edf0f5; border-radius:14px; padding:20px; min-height:174px; height:100%; box-shadow:0 4px 15px rgba(30,50,80,.03); transition:transform .2s ease,box-shadow .2s ease; }
    .stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 22px rgba(30,50,80,.08); }
    .stat-icon { width:46px; height:46px; display:flex; align-items:center; justify-content:center; border-radius:12px; font-size:21px; margin-bottom:15px; }
    .stat-icon.text-success { background:#e5f7ef; color:#198754!important; }
    .stat-icon.text-primary { background:#e9f0ff; color:#3563c9!important; }
    .stat-icon.text-warning { background:#fff4d8; color:#b78103!important; }
    .stat-icon.text-danger { background:#ffe8e8; color:#dc3545!important; }
    .stat-icon.text-secondary { background:#edf0f5; color:#64748b!important; }
    .stat-card p { color:#7b8798; font-size:13px; margin-bottom:7px; }
    .stat-card h3 { color:#17243a; font-size:27px; font-weight:bold; margin:0 0 5px; }
    .stat-card small { color:#8994a4; font-size:11px; }
    .dashboard-panel { height:100%; background:#fff; padding:23px; border:1px solid #edf0f5; border-radius:14px; box-shadow:0 4px 15px rgba(30,50,80,.03); }
    .dashboard-panel h5 { color:#17243a; font-size:16px; font-weight:bold; margin:0 0 20px; }
    .panel-heading-row { display:flex; justify-content:space-between; align-items:center; gap:12px; border-bottom:1px solid #edf0f5; padding-bottom:13px; margin-bottom:8px; }
    .panel-heading-row h5 { margin:0; }
    .panel-heading-row a { color:#13877f; text-decoration:none; font-size:12px; white-space:nowrap; }
    .panel-heading-row a:hover { text-decoration:underline; }
    .dashboard-item { padding:12px 0; border-bottom:1px solid #f0f2f6; font-size:13px; line-height:1.8; }
    .dashboard-item:last-child { border-bottom:none; }
    .dashboard-item small { font-size:11px; }
    .dashboard-item .badge { font-weight:500; padding:7px 10px; border-radius:7px; white-space:nowrap; }
    .activity-title { display:flex; align-items:center; font-weight:600; color:#253247; }
    .activity-description { color:#788597; font-size:12px; margin:5px 0 0 27px; }
    .need-row { display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .need-row strong { color:#253247; font-size:13px; }
    .dashboard-panel .progress { background:#e9edf3; border-radius:20px; overflow:hidden; }
    .dashboard-panel .progress-bar { border-radius:20px; background-color:#159a91!important; }
    .occupancy-number { color:#17243a; font-size:32px; }
    .empty-state { display:flex; align-items:center; gap:10px; padding:18px 4px; color:#8290a2; font-size:13px; }
    .empty-state i { font-size:19px; color:#159a91; }
    .quick-link { display:flex; align-items:center; min-height:58px; padding:14px; gap:8px; background:#f7f9fc; border:1px solid #edf0f5; border-radius:10px; color:#253247; text-decoration:none; font-size:13px; transition:all .2s ease; }
    .quick-link i { font-size:19px; }
    .quick-link:hover { background:#eaf7f5; border-color:#159a91; color:#117a73; transform:translateY(-2px); }
    @media(max-width:768px) { .dashboard-heading { padding:22px 18px; border-radius:13px; } .dashboard-date { white-space:normal; } .stat-card { padding:17px; min-height:160px; } .stat-card h3 { font-size:24px; } .dashboard-panel { padding:18px; } }
</style>
@endpush
@endsection

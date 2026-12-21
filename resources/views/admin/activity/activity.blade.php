@extends('layouts.layout')

@section('title', 'الأنشطة')
@section('header', 'سجل الأنشطة')

@section('content')
<div class="activities-page">
    <div class="activity-heading">
        <div class="heading-content">
            <div>
                <h4>سجل الأنشطة</h4>
                <p>متابعة العمليات والتغييرات التي ينفذها المستخدمون داخل النظام.</p>
            </div>
            <div class="heading-icon"><i class="bi bi-clock-history"></i></div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="activity-stat">
                <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <p class="text-secondary mb-1">عمليات اليوم</p>
                    <h4 class="fw-bold mb-0">{{ number_format($todayCount) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="activity-stat">
                <div class="stat-icon blue-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div>
                    <p class="text-secondary mb-1">إجمالي العمليات المسجلة</p>
                    <h4 class="fw-bold mb-0">{{ number_format($totalCount) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="activity-stat">
                <div class="stat-icon purple-icon"><i class="bi bi-people"></i></div>
                <div>
                    <p class="text-secondary mb-1">المستخدمون أصحاب الأنشطة</p>
                    <h4 class="fw-bold mb-0">{{ number_format($activeUsersCount) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="activity-panel">
        <div class="panel-heading">
            <div>
                <h5>قائمة الأنشطة</h5>
                <p>ابحث باسم المستخدم أو وصف العملية، أو حدّد نوع النشاط وتاريخه.</p>
            </div>
            <span class="activity-count"><i class="bi bi-list-check"></i> {{ $activities->total() }} نشاط</span>
        </div>

        <form method="GET" action="{{ url('/activity') }}" class="filters-row">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث باسم النشاط أو المستخدم">
            </div>
            <div>
                <select name="type" class="form-select">
                    <option value="">كل الأنشطة</option>
                    @foreach($types as $activityType)
                        <option value="{{ $activityType }}" {{ request('type') === $activityType ? 'selected' : '' }}>{{ $activityType }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel"></i> تطبيق</button>
                <a href="{{ url('/activity') }}" class="btn btn-light">إعادة ضبط</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle activity-table">
                <thead class="table-light">
                    <tr>
                        <th>النشاط</th>
                        <th>المستخدم</th>
                        <th>التاريخ والوقت</th>
                        <th>التفاصيل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td><span class="activity-type">{{ $activity->activity_type }}</span></td>
                            <td>{{ $activity->actor_name ?: (optional($activity->actor)->name ?? 'مستخدم غير معروف') }}</td>
                            <td dir="ltr">{{ $activity->created_at->timezone('Asia/Gaza')->format('Y-m-d H:i') }}</td>
                            <td class="activity-description">{{ $activity->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-clipboard2-x"></i>
                                    <p>لا توجد أنشطة مسجلة تطابق معايير البحث.</p>
                                    @if(request()->hasAny(['search', 'type', 'date']))
                                        <a href="{{ url('/activity') }}" class="btn btn-sm btn-outline-secondary mt-3">عرض جميع الأنشطة</a>
                                    @else
                                        <small>ستظهر هنا العمليات الجديدة التي ينفذها المستخدمون بعد تفعيل سجل الأنشطة.</small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <div class="activity-pagination mt-3">{{ $activities->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
</div>

@push('styles')
<style>
.activities-page{color:#253247}.activities-page .activity-heading{background:#17243a;color:#fff;border-right:4px solid #159a91;padding:24px;border-radius:14px;margin-bottom:22px}.activities-page .heading-content{display:flex;align-items:center;justify-content:space-between;gap:16px}.activities-page .activity-heading h4{color:#fff;font-size:23px;font-weight:700;margin-bottom:9px}.activities-page .activity-heading p{color:#cbd5e1;font-size:14px;margin-bottom:0}.activities-page .heading-icon{display:flex;align-items:center;justify-content:center;width:54px;height:54px;flex-shrink:0;border-radius:13px;background:rgba(255,255,255,.09);color:#67d4c6;font-size:27px}.activities-page .activity-stat{display:flex;align-items:center;gap:15px;height:100%;padding:20px;background:#fff;border:1px solid #e8edf3;border-radius:13px;box-shadow:0 3px 12px rgba(23,36,58,.04)}.activities-page .stat-icon{width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;border-radius:12px;background:#e4f6f3;color:#159a91;font-size:22px}.activities-page .blue-icon{background:#eaf1ff;color:#3974d8}.activities-page .purple-icon{background:#f4eafa;color:#9551ac}.activities-page .activity-stat p{color:#788497;font-size:13px;margin-bottom:6px}.activities-page .activity-stat h4{color:#17243a;font-size:24px;font-weight:700;margin:0}.activities-page .activity-panel{padding:22px;background:#fff;border:1px solid #e8edf3;border-radius:14px;box-shadow:0 3px 14px rgba(23,36,58,.04)}.activities-page .panel-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:22px}.activities-page .panel-heading h5{color:#17243a;font-size:17px;font-weight:700;margin-bottom:7px}.activities-page .panel-heading p{color:#8490a2;font-size:13px;margin-bottom:0}.activities-page .activity-count{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border-radius:8px;background:#e4f6f3;color:#117c75;font-size:12px;font-weight:600}.activities-page .filters-row{display:grid;grid-template-columns:minmax(220px,2fr) minmax(160px,1fr) minmax(160px,1fr) auto;gap:12px;margin-bottom:22px}.activities-page .search-field{position:relative}.activities-page .search-field>i{position:absolute;top:50%;right:13px;transform:translateY(-50%);color:#8490a2;z-index:1}.activities-page .search-field input{padding-right:38px}.activities-page .filters-row .form-control,.activities-page .filters-row .form-select{min-height:43px;border:1px solid #e0e6ed;border-radius:9px;background-color:#f9fafc;color:#455267;font-size:13px}.activities-page .filters-row .form-control:focus,.activities-page .filters-row .form-select:focus{border-color:#159a91;box-shadow:0 0 0 3px rgba(21,154,145,.12)}.activities-page .filter-actions{display:flex;gap:7px}.activities-page .activity-table{margin-bottom:0;min-width:680px}.activities-page .activity-table thead th{padding:14px 12px;background:#f5f7fa;color:#66748a;border-bottom:1px solid #e6ebf1;font-size:12px;font-weight:700}.activities-page .activity-table tbody td{padding:15px 12px;color:#455267;border-bottom:1px solid #edf0f4;font-size:13px}.activities-page .activity-table tbody tr:last-child td{border-bottom:none}.activities-page .activity-table tbody tr:hover td{background:#fafcfd}.activities-page .activity-type{display:inline-block;padding:6px 10px;border-radius:7px;background:#e4f6f3;color:#117c75;font-size:12px;font-weight:600}.activities-page .activity-description{white-space:normal;min-width:260px;text-align:right}.activities-page .empty-state{padding:35px 15px;text-align:center;color:#8490a2}.activities-page .empty-state i{display:block;margin-bottom:10px;font-size:30px;color:#aab5c4}.activities-page .empty-state p{margin:0 0 7px;font-size:13px}.activities-page .empty-state small{font-size:12px}.activities-page .activity-pagination nav{display:flex;justify-content:center}.activities-page .activity-pagination p{margin-bottom:0}@media(max-width:992px){.activities-page .filters-row{grid-template-columns:1fr 1fr}.activities-page .filter-actions{grid-column:1/-1}}@media(max-width:768px){.activities-page .activity-heading{padding:18px}.activities-page .activity-heading h4{font-size:20px}.activities-page .heading-icon{width:44px;height:44px;font-size:22px}.activities-page .filters-row{grid-template-columns:1fr}.activities-page .filter-actions{grid-column:auto}.activities-page .activity-panel{padding:15px}.activities-page .panel-heading{align-items:flex-start}}
</style>
@endpush
@endsection

@extends('layouts.layout')

@section('title', 'التقارير')
@section('header', 'التقارير')

@section('content')
<style>
    .reports-page { width: 100%; }
    .reports-page .page-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; }
    .reports-page .page-heading h4 { color:#17243a; font-weight:800; }
    .reports-page .page-heading p { color:#7b8798; margin:0; }
    .reports-filter { background:#fff; border:1px solid #edf0f5; border-radius:14px; padding:20px; margin-bottom:22px; }
    .reports-filter label { font-size:13px; color:#667085; font-weight:700; margin-bottom:7px; }
    .reports-filter .form-control, .reports-filter .form-select { min-height:42px; border-color:#e2e8f0; }
    .report-stat { background:#fff; border:1px solid #edf0f5; border-radius:14px; padding:19px; height:100%; box-shadow:0 4px 15px rgba(30,50,80,.03); }
    .report-stat .stat-top { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:14px; }
    .report-stat .stat-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; margin:0; }
    .report-stat .stat-label { color:#7b8798; font-size:13px; margin:0; }
    .report-stat h3 { color:#17243a; font-size:27px; font-weight:800; margin:0; }
    .report-section { background:#fff; border:1px solid #edf0f5; border-radius:14px; padding:22px; margin-top:22px; }
    .report-section h5 { color:#17243a; font-size:17px; font-weight:800; margin-bottom:5px; }
    .report-section .section-note { color:#8993a3; font-size:12px; margin-bottom:18px; }
    .report-chart { position:relative; min-height:260px; width:100%; }
    .report-table { vertical-align:middle; font-size:13px; }
    .report-table thead th { background:#f7f9fc; color:#667085; font-weight:700; white-space:nowrap; border-bottom:1px solid #e8edf4; }
    .report-table td { color:#344054; }
    .report-badge { display:inline-block; padding:5px 9px; border-radius:20px; font-size:11px; font-weight:700; background:#eef2f7; color:#475467; }
    .report-progress { height:8px; background:#edf1f6; border-radius:20px; overflow:hidden; min-width:85px; }
    .report-progress span { display:block; height:100%; background:#159a91; border-radius:20px; }
    .report-substats { display:flex; flex-wrap:wrap; gap:10px; margin-top:14px; }
    .report-substats span { background:#f6f8fb; color:#475467; padding:8px 11px; border-radius:9px; font-size:12px; }
    .report-empty { color:#98a2b3; text-align:center; padding:22px !important; }
    .btn-report { background:#159a91; color:#fff; border:0; border-radius:9px; padding:9px 15px; font-size:13px; }
    .btn-report:hover { background:#117e77; color:#fff; }
    @media print {
        body { background:#fff !important; }
        .sidebar, .topbar, .overlay, .reports-filter, .no-print { display:none !important; }
        .main { margin:0 !important; }
        .content { padding:0 !important; }
        .report-section, .report-stat { break-inside:avoid; box-shadow:none; }
        .reports-page .page-heading { margin-bottom:15px; }
        .report-chart { min-height:220px; }
    }
</style>

<div class="reports-page">
    <div class="page-heading">
        <div>
            <h4>التقارير والإحصائيات</h4>
            <p>ملخص وتحليل بيانات المركز حسب الفترة الزمنية المحددة.</p>
        </div>
        <button type="button" class="btn-report no-print" onclick="window.print()">
            <i class="bi bi-printer ms-1"></i> طباعة التقرير
        </button>
    </div>

    <div class="reports-filter no-print">
        <form method="GET" action="{{ url('/reports') }}" id="reportsFilterForm">
            <div class="row g-3 align-items-end">
                <div class="col-md-4 col-lg-3">
                    <label for="period">الفترة الزمنية</label>
                    <select name="period" id="period" class="form-select">
                        <option value="all" {{ $period === 'all' ? 'selected' : '' }}>جميع الفترات</option>
                        <option value="today" {{ $period === 'today' ? 'selected' : '' }}>اليوم</option>
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}>هذا الأسبوع</option>
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}>هذا الشهر</option>
                        <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>فترة مخصصة</option>
                    </select>
                </div>
                <div class="col-md-3 col-lg-3 custom-date-field" style="{{ $period === 'custom' ? '' : 'display:none;' }}">
                    <label for="date_from">من تاريخ</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $from ? $from->format('Y-m-d') : request('date_from') }}">
                </div>
                <div class="col-md-3 col-lg-3 custom-date-field" style="{{ $period === 'custom' ? '' : 'display:none;' }}">
                    <label for="date_to">إلى تاريخ</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $to ? $to->format('Y-m-d') : request('date_to') }}">
                </div>
                <div class="col-md-5 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn-report flex-grow-1"><i class="bi bi-funnel ms-1"></i> تطبيق</button>
                    <a href="{{ url('/reports') }}" class="btn btn-light border">إعادة ضبط</a>
                </div>
            </div>
        </form>
        <div class="small text-secondary mt-3">الفترة المعروضة: <strong>{{ $periodLabel }}</strong> — التواريخ محسوبة بتوقيت غزة.</div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">يرجى التأكد من صحة الفترة الزمنية المدخلة.</div>
    @endif

    <div class="row g-3">
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">إجمالي الأسر المسجلة</p><span class="stat-icon" style="background:#e0f5f1;color:#159a91"><i class="bi bi-people"></i></span></div>
                <h3>{{ number_format($totalFamilies) }}</h3>
                <div class="small text-secondary mt-2">{{ number_format($familyCountInPeriod) }} أسرة أضيفت خلال الفترة</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">إجمالي الأفراد</p><span class="stat-icon" style="background:#e7efff;color:#3974d8"><i class="bi bi-person-vcard"></i></span></div>
                <h3>{{ number_format($totalIndividuals) }}</h3>
                <div class="small text-secondary mt-2">{{ number_format($insideIndividuals) }} فرداً داخل المركز حالياً</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">حركات الوصول</p><span class="stat-icon" style="background:#f0e8ff;color:#8756c5"><i class="bi bi-box-arrow-in-left"></i></span></div>
                <h3>{{ number_format($arrivalCounts['وصول']) }}</h3>
                <div class="small text-secondary mt-2">خلال الفترة المحددة</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">الاحتياجات المسجلة</p><span class="stat-icon" style="background:#fff0d8;color:#c78618"><i class="bi bi-clipboard-check"></i></span></div>
                <h3>{{ number_format($needsInPeriod->count()) }}</h3>
                <div class="small text-secondary mt-2">{{ number_format($needPriorityCounts['عاجلة']) }} احتياج عاجل</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">حركات المغادرة</p><span class="stat-icon" style="background:#fff0e9;color:#d97757"><i class="bi bi-box-arrow-right"></i></span></div>
                <h3>{{ number_format($arrivalCounts['مغادرة']) }}</h3>
                <div class="small text-secondary mt-2">خلال الفترة المحددة</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="report-stat">
                <div class="stat-top"><p class="stat-label">عدد المرافق</p><span class="stat-icon" style="background:#e9f0fb;color:#4569a8"><i class="bi bi-buildings"></i></span></div>
                <h3>{{ number_format($facilities->count()) }}</h3>
                <div class="small text-secondary mt-2">ضمن نطاق الصلاحية</div>
            </div>
        </div>
    </div>

    <section class="report-section">
        <h5><i class="bi bi-people ms-2" style="color:#159a91"></i>تقرير الأسر والأفراد</h5>
        <div class="section-note">حالة الأسر الحالية وجميع الأفراد المسجلين ضمن نطاق صلاحيتك.</div>
        <div class="report-substats">
            <span>داخل المركز: <strong>{{ number_format($insideFamilies->count()) }}</strong> أسرة</span>
            <span>غادرت: <strong>{{ number_format($departedFamilies->count()) }}</strong> أسرة</span>
            <span>دون حركة مسجلة: <strong>{{ number_format($notArrivedFamilies->count()) }}</strong> أسرة</span>
        </div>
        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <h6 class="fw-bold small mb-3">التوزيع حسب الجنس</h6>
                <div class="report-chart"><canvas id="genderChart"></canvas></div>
            </div>
            <div class="col-lg-6">
                <h6 class="fw-bold small mb-3">التوزيع حسب الفئة العمرية</h6>
                <div class="report-chart"><canvas id="ageChart"></canvas></div>
            </div>
        </div>
    </section>

    <section class="report-section">
        <h5><i class="bi bi-arrow-left-right ms-2" style="color:#159a91"></i>تقرير الوصول والمغادرة</h5>
        <div class="section-note">عدد الحركات المسجلة خلال الفترة، مع مقارنة الوصول بالمغادرة.</div>
        <div class="report-substats">
            <span>إجمالي الوصول: <strong>{{ number_format($arrivalCounts['وصول']) }}</strong></span>
            <span>إجمالي المغادرة: <strong>{{ number_format($arrivalCounts['مغادرة']) }}</strong></span>
        </div>
        <div class="report-chart mt-3"><canvas id="movementChart"></canvas></div>
        <div class="table-responsive mt-3">
            <table class="table report-table">
                <thead><tr><th>التاريخ والوقت</th><th>نوع الحركة</th><th>الأسرة</th><th>رب الأسرة</th><th>الموظف المسجل</th></tr></thead>
                <tbody>
                    @forelse ($arrivalsInPeriod->take(10) as $movement)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($movement->occurred_at)->timezone('Asia/Gaza')->format('Y-m-d h:i A') }}</td>
                            <td><span class="report-badge">{{ $movement->type }}</span></td>
                            <td>{{ optional($movement->family)->name ?? 'أسرة محذوفة' }}</td>
                            <td>{{ optional($movement->family)->head_name ?? '—' }}</td>
                            <td>{{ optional($movement->user)->name ?? 'غير محدد' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="report-empty">لا توجد حركات مسجلة خلال هذه الفترة.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($arrivalsInPeriod->count() > 10)<div class="small text-secondary">يعرض الجدول أحدث 10 حركات من أصل {{ $arrivalsInPeriod->count() }} حركة.</div>@endif
        </div>
    </section>

    <section class="report-section">
        <h5><i class="bi bi-clipboard2-pulse ms-2" style="color:#159a91"></i>تقرير الاحتياجات</h5>
        <div class="section-note">حالات وأولويات الاحتياجات التي تم تسجيلها خلال الفترة.</div>
        <div class="row g-4">
            <div class="col-lg-6">
                <h6 class="fw-bold small mb-3">الاحتياجات حسب الحالة</h6>
                <div class="report-chart"><canvas id="needStatusChart"></canvas></div>
            </div>
            <div class="col-lg-6">
                <h6 class="fw-bold small mb-3">الاحتياجات حسب الأولوية</h6>
                <div class="report-chart"><canvas id="needPriorityChart"></canvas></div>
            </div>
        </div>
        <div class="table-responsive mt-3">
            <table class="table report-table">
                <thead><tr><th>نوع الاحتياج</th><th>عدد الطلبات</th></tr></thead>
                <tbody>
                    @forelse ($needTypeCounts as $type => $count)
                        <tr><td>{{ $type }}</td><td>{{ number_format($count) }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="report-empty">لا توجد احتياجات مسجلة خلال هذه الفترة.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="report-section">
        <h5><i class="bi bi-buildings ms-2" style="color:#159a91"></i>تقرير المرافق والمخيمات</h5>
        <div class="section-note">الإشغال محسوب من الأفراد في الأسر التي آخر حركة مسجلة لها هي الوصول.</div>
        <div class="table-responsive">
            <table class="table report-table">
                <thead><tr><th>اسم المرفق</th><th>النوع</th><th>الأسر المرتبطة</th><th>الإشغال الحالي</th><th>السعة</th><th>المتبقي</th><th>نسبة الإشغال</th><th>الحالة</th></tr></thead>
                <tbody>
                    @forelse ($facilities as $facility)
                        <tr>
                            <td class="fw-bold">{{ $facility->name }}</td>
                            <td>{{ $facility->type }}</td>
                            <td>{{ number_format($facility->report_families) }}</td>
                            <td>{{ number_format($facility->report_occupied) }}</td>
                            <td>{{ $facility->capacity !== null ? number_format($facility->capacity) : 'غير محددة' }}</td>
                            <td>{{ $facility->report_remaining !== null ? number_format($facility->report_remaining) : '—' }}</td>
                            <td>
                                @if ($facility->report_occupancy_percent !== null)
                                    <div class="d-flex align-items-center gap-2"><div class="report-progress flex-grow-1"><span style="width:{{ $facility->report_occupancy_percent }}%"></span></div><small>{{ $facility->report_occupancy_percent }}%</small></div>
                                @else — @endif
                            </td>
                            <td><span class="report-badge">{{ $facility->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">لا توجد مرافق مرتبطة بالبيانات المتاحة.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($isAdmin)
    <section class="report-section">
        <h5><i class="bi bi-person-workspace ms-2" style="color:#159a91"></i>تقرير أداء الموظفين</h5>
        <div class="section-note">مقارنة عدد الأسر والاحتياجات وحركات الوصول والمغادرة التي سجلها كل مسؤول مخيم خلال الفترة.</div>
        <div class="table-responsive">
            <table class="table report-table">
                <thead><tr><th>اسم الموظف</th><th>الأسر المسجلة</th><th>الأفراد ضمن الأسر</th><th>الاحتياجات المسجلة</th><th>حركات الوصول</th><th>حركات المغادرة</th><th>إجمالي الحركات</th></tr></thead>
                <tbody>
                    @forelse ($employeePerformance as $employee)
                        <tr>
                            <td class="fw-bold">{{ $employee->name }}</td>
                            <td>{{ number_format($employee->report_families) }}</td>
                            <td>{{ number_format($employee->report_individuals) }}</td>
                            <td>{{ number_format($employee->report_needs) }}</td>
                            <td>{{ number_format($employee->report_arrivals) }}</td>
                            <td>{{ number_format($employee->report_departures) }}</td>
                            <td>{{ number_format($employee->report_arrivals + $employee->report_departures) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="report-empty">لا يوجد موظفون مسجلون لعرض أدائهم.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const period = document.getElementById('period');
        const dateFields = document.querySelectorAll('.custom-date-field');
        function toggleCustomDates() {
            dateFields.forEach(function (field) {
                field.style.display = period.value === 'custom' ? '' : 'none';
            });
        }
        period.addEventListener('change', toggleCustomDates);
        toggleCustomDates();

        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family = 'Tahoma, Arial, sans-serif';
        Chart.defaults.color = '#667085';
        const makeChart = function (id, config) {
            const canvas = document.getElementById(id);
            if (canvas) new Chart(canvas, config);
        };
        const gender = @json($genderCounts);
        const ages = @json($ageCounts);
        const statuses = @json($needStatusCounts);
        const priorities = @json($needPriorityCounts);

        makeChart('genderChart', {
            type: 'doughnut',
            data: { labels: Object.keys(gender), datasets: [{ data: Object.values(gender), backgroundColor: ['#3974d8', '#e58ab2'], borderWidth: 2, borderColor: '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
        makeChart('ageChart', {
            type: 'bar',
            data: { labels: Object.keys(ages), datasets: [{ label: 'عدد الأفراد', data: Object.values(ages), backgroundColor: '#159a91', borderRadius: 7 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
        });
        makeChart('movementChart', {
            type: 'line',
            data: { labels: @json($labels), datasets: [
                { label: 'وصول', data: @json($arrivalTrend), borderColor: '#159a91', backgroundColor: 'rgba(21,154,145,.12)', fill: true, tension: .3 },
                { label: 'مغادرة', data: @json($departureTrend), borderColor: '#d97757', backgroundColor: 'rgba(217,119,87,.08)', fill: true, tension: .3 }
            ] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { position: 'bottom' } } }
        });
        makeChart('needStatusChart', {
            type: 'bar',
            data: { labels: Object.keys(statuses), datasets: [{ label: 'عدد الطلبات', data: Object.values(statuses), backgroundColor: ['#3974d8', '#d69b36', '#159a91', '#d9534f'], borderRadius: 7 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
        });
        makeChart('needPriorityChart', {
            type: 'doughnut',
            data: { labels: Object.keys(priorities), datasets: [{ data: Object.values(priorities), backgroundColor: ['#d9534f', '#d69b36', '#159a91'], borderWidth: 2, borderColor: '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    });
</script>
@endpush

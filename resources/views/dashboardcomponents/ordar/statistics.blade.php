@extends('dashboard.dashboardlayout')

@section('contact')

<div class="container-fluid">
    <h4 class="mb-4 text-right">إحصائيات الطلبات</h4>

    <!-- البطاقات الإحصائية -->
    <div class="row text-center mb-4">
        <div class="col-md-2">
            <div class="card p-3 shadow-sm bg-light">
                <strong><i class="bi bi-list-check me-1 text-secondary"></i> إجمالي الطلبات</strong>
                <p class="mt-2">{{ $totalOrders }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 shadow-sm" style="background-color: #fff3cd;">
                <strong><i class="bi bi-hourglass-split me-1 text-warning"></i> قيد الانتظار</strong>
                <p class="mt-2 text-warning">{{ $pendingOrders }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 shadow-sm" style="background-color: #e7f1ff;">
                <strong><i class="bi bi-gear-fill me-1 text-primary"></i> قيد المعالجة</strong>
                <p class="mt-2 text-primary">{{ $processingOrders }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 shadow-sm" style="background-color: #d4edda;">
                <strong><i class="bi bi-truck me-1 text-success"></i> تم الشحن</strong>
                <p class="mt-2 text-success">{{ $shippedOrders }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 shadow-sm" style="background-color: #e2e3e5;">
                <strong><i class="bi bi-box-seam me-1 text-muted"></i> تم التوصيل</strong>
                <p class="mt-2 text-muted">{{ $deliveredOrders }}</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 shadow-sm" style="background-color: #f8d7da;">
                <strong><i class="bi bi-x-circle-fill me-1 text-danger"></i> تم الإلغاء</strong>
                <p class="mt-2 text-danger">{{ $canceledOrders }}</p>
            </div>
        </div>
    </div>

    <!-- مجموع المرابح -->
    <div class="card mb-4 p-4 shadow-sm">
        <h5 class="text-right mb-3"><i class="bi bi-cash-coin me-1 text-success"></i> إجمالي المرابح</h5>
        <p class="text-center h4 text-success">{{ number_format($totalProfit, 2) }} ل.س</p>
    </div>

    <!-- المخطط البياني -->
    <div class="card p-4 shadow-sm">
        <div style="max-width: 500px; margin: 0 auto;">
            <canvas id="orderStatusChart" height="300"></canvas>
        </div>
    </div>
</div>

<!-- مكتبة Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('orderStatusChart').getContext('2d');
    const orderStatusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['قيد الانتظار', 'قيد المعالجة', 'تم الشحن', 'تم التوصيل', 'تم الإلغاء'],
            datasets: [{
                label: 'عدد الطلبات',
                data: [{{ $pendingOrders }}, {{ $processingOrders }}, {{ $shippedOrders }}, {{ $deliveredOrders }}, {{ $canceledOrders }}],
                backgroundColor: ['#ffc107', '#007bff', '#28a745', '#6c757d', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'توزيع حالات الطلبات'
                }
            }
        }
    });
</script>

@endsection

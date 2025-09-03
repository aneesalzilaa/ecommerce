@extends('dashboard.dashboardlayout')

@section('contact')
<style>
    /* إعدادات الطباعة */
    @media print {
        /* إخفاء الأزرار والروابط أثناء الطباعة */
        .no-print, .btn, .navbar {
            display: none !important;
        }

        /* إخفاء الكروت أثناء الطباعة */
        .before-print {
            display: none !important;
        }

        /* إظهار المعلومات المتصلة مع الجدول في كارد واحد أثناء الطباعة */
        .print-card {
            padding: 15px;
            border: 1px solid #ddd;
            margin: 10px auto;
            border-radius: 8px;
            width: 90%;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .print-card h4 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .print-card p {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .table-responsive {
            margin-top: 15px;
        }
    }
</style>

<div class="container-fluid bg-light py-5">
    <div class="container shadow p-5 rounded bg-white">
        <h2 class="text-center mb-5 text-primary">تفاصيل الطلب</h2>

        <!-- تفاصيل العميل، الفرع، والطلب (قبل الطباعة) -->
        <div class="before-print">
            <div class="row">
                <!-- معلومات العميل -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h4 class="card-title text-info mb-3">معلومات العميل</h4>
                            <p><strong>الاسم:</strong> {{ $order->customer->name }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ $order->customer->email }}</p>
                            <p><strong>رقم الهاتف:</strong> {{ $order->customer->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- معلومات الفرع -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h4 class="card-title text-info mb-3">معلومات الفرع</h4>
                            <p><strong>اسم الفرع:</strong> {{ $order->branch->name }}</p>
                            <p><strong>عنوان الفرع:</strong> {{ $order->branch->location }}</p>
                        </div>
                    </div>
                </div>

                <!-- معلومات الطلب -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h4 class="card-title text-info mb-3">معلومات الطلب</h4>
                            <p><strong>رقم الطلب:</strong> {{ $order->id }}</p>
                            <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
                            <p><strong>حالة الطلب:</strong>
                                <!-- عرض حالة الطلب الحالية -->
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-primary">قيد المعالجة</span>
                                        @break
                                    @case('shipped')
                                        <span class="badge bg-success">تم الشحن</span>
                                        @break
                                    @case('delivered')
                                        <span class="badge bg-info">تم التسليم</span>
                                        @break
                                    @case('canceled')
                                        <span class="badge bg-danger">ملغي</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">غير محدد</span>
                                @endswitch
                            </p>

                            <!-- نموذج تعديل حالة الطلب -->
                            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="status">تحديد حالة الطلب</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>قيد المعالجة</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                        <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>ملغي</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success mt-3">تعديل الحالة</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- تفاصيل الطلب في كارد واحد أثناء الطباعة -->
        <div class="print-card">
            <h4 class="text-info">معلومات العميل</h4>
            <p><strong>الاسم:</strong> {{ $order->customer->name }}</p>
            <p><strong>البريد الإلكتروني:</strong> {{ $order->customer->email }}</p>
            <p><strong>رقم الهاتف:</strong> {{ $order->customer->phone }}</p>

            <h4 class="text-info">معلومات الفرع</h4>
            <p><strong>اسم الفرع:</strong> {{ $order->branch->name }}</p>
            <p><strong>عنوان الفرع:</strong> {{ $order->branch->location }}</p>

            <h4 class="text-info">معلومات الطلب</h4>
            <p><strong>رقم الطلب:</strong> {{ $order->id }}</p>
            <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
            <p><strong>حالة الطلب:</strong>
                @switch($order->status)
                    @case('pending')
                        <span class="badge bg-warning text-dark">قيد الانتظار</span>
                        @break
                    @case('processing')
                        <span class="badge bg-primary">قيد المعالجة</span>
                        @break
                    @case('shipped')
                        <span class="badge bg-success ">تم الشحن</span>
                        @break
                    @case('delivered')
                        <span class="badge  bg-info ">تم التسليم</span>
                        @break
                    @case('canceled')
                        <span class="badge bg-danger">ملغي</span>
                        @break
                    @default
                        <span class="badge bg-secondary">غير محدد</span>
                @endswitch
            </p>

            <!-- جدول الطلب -->
<!-- جدول الطلب -->
<h4 class="text-info">المنتجات في هذا الطلب</h4>
<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $orderItem)
                <tr>
                    <td>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <img src="{{ asset('storage/' . $orderItem->product->image) }}"
                                 alt="{{ $orderItem->product->name }}"
                                 width="50"
                                 height="50"
                                 class="rounded border">
                            <span>{{ $orderItem->product->name }}</span>
                        </div>
                    </td>
                    <td>{{ $orderItem->quantity }}</td>
                    <td>{{ number_format($orderItem->price, 2) }} ل.س</td>
                    <td>{{ number_format($orderItem->quantity * $orderItem->price, 2) }} ل.س</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


            <!-- الإجمالي الكلي -->
            <div class="order-total mt-4 text-end">
                <h5 class="text-primary">
                    <strong>الإجمالي الكلي:</strong>
                    {{ number_format($order->total_price, 2) }} ل.س
                </h5>
            </div>
        </div>

        <div class="mt-4 text-center no-print">
            <button onclick="window.print()" class="btn btn-success px-4">🖨️ طباعة الطلب</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary px-5">رجوع إلى الطلبات</a>
        </div>
    </div>
</div>
@endsection

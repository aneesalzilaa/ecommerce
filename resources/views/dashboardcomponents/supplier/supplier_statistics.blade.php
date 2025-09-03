@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">
    <div class="card shadow rounded-4 border-0">
        <div class="card-body">
            <h2 class="mb-4 text-primary text-center">📊 إحصائيات الموردين</h2>

            <form action="{{ route('supplier.statistics') }}" method="GET" class="row g-3 align-items-center mb-4">
                <div class="col-md-8">
                    <label for="supplier" class="form-label fw-bold">اختر المورد:</label>
                    <select name="supplier_id" id="supplier" class="form-select form-select-lg shadow-sm" onchange="this.form.submit()">
                        <option value="">-- اختر المورد --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            @if($selectedSupplier)
                <div class="mt-4">
                    <h4 class="text-success mb-3">🧾 المنتجات الخاصة بالمورد: <strong>{{ $selectedSupplier->name }}</strong></h4>

                    <!-- عرض إجمالي عدد المنتجات المباعة والمربح -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card shadow-sm rounded-3 p-3">
                                <h5 class="fw-bold">إجمالي عدد المنتجات المباعة</h5>
                                <p class="fs-5">{{ $totalSold }} منتج</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm rounded-3 p-3">
                                <h5 class="fw-bold">إجمالي المربح</h5>
                                <p class="fs-5">{{ number_format($totalProfit, 2) }} ل.س</p>
                            </div>
                        </div>
                    </div>

                    @if($products->isEmpty())
                        <div class="alert alert-warning text-center p-4 rounded-3">
                            لا توجد منتجات مرتبطة بهذا المورد.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle text-center shadow-sm rounded">
                                <thead class="table-primary">
                                    <tr>
                                        <th>اسم المنتج</th>
                                        <th>الكمية</th>
                                        <th>سعر الشراء</th>
                                        <th>القسم</th>
                                        <th>الحجم</th>
                                        <th>سعر البيع</th>
                                        <th>المربح</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td class="fw-semibold">{{ $product->name }}</td>
                                            <td>{{ $product->quantity }}</td>
                                            <td>{{ $product->purchase_price }} ل.س</td>
                                            <td>{{ $product->section->name ?? '---' }}</td>
                                            <td>{{ $product->size ?? '---' }}</td>
                                            <td>{{ $product->sale_price }}</td>
                                            <td>{{ $product->profit }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

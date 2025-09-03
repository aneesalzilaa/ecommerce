@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">

    {{-- ✅ رسالة نجاح --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    {{-- ✅ زر لإضافة منتج جديد --}}
    <div class="d-flex justify-content-end mb-3 col-12">
        <a href="{{ route('products.create') }}" class="btn btn-success">+ إضافة منتج جديد</a>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="بحث عن المنتج..." style="width: 100%;">
    </div>

    {{-- ✅ جدول عرض المنتجات --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">قائمة المنتجات</h5>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="productsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المنتج</th>
                            <th>القسم</th>
                            <th>المورد</th>
                            <th>سعر الشراء</th>
                            <th>سعر البيع</th>
                            <th>الربح</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->section->name }}</td> <!-- قسم المنتج -->
                                <td>{{ $product->supplier->name }}</td> <!-- مورد المنتج -->
                                <td>{{ number_format($product->purchase_price, 2) }}</td> <!-- سعر الشراء -->
                                <td>{{ number_format($product->sale_price, 2) }}</td> <!-- سعر البيع -->
                                <td>{{ number_format($product->profit, 2) }}</td> <!-- الربح -->
                                <td class="text-center">
                                    {{-- زر تعديل --}}
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                                    {{-- زر حذف --}}
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Script for search functionality --}}
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase(); // أخذ قيمة النص المدخل في حقل البحث
        let rows = document.querySelectorAll('#productsTable tbody tr'); // تحديد جميع الصفوف في جدول المنتجات
        let visibleCount = 0;

        rows.forEach(row => {
            let productName = row.cells[1].textContent.toLowerCase(); // الحصول على اسم المنتج في العمود الثاني (index 1)
            let sectionName = row.cells[2].textContent.toLowerCase(); // الحصول على القسم في العمود الثالث (index 2)
            let supplierName = row.cells[3].textContent.toLowerCase(); // الحصول على المورد في العمود الرابع (index 3)

            // إذا كان النص المدخل يحتوي على اسم المنتج أو القسم أو المورد
            if (productName.includes(filter) || sectionName.includes(filter) || supplierName.includes(filter)) {
                row.style.display = ''; // إظهار الصف
                visibleCount++;
            } else {
                row.style.display = 'none'; // إخفاء الصف
            }
        });

        // عرض أو إخفاء رسالة "لا توجد نتائج"
        let noResultsMessage = document.getElementById('noResultsMessage');
        if (visibleCount === 0) {
            if (!noResultsMessage) {
                noResultsMessage = document.createElement('tr');
                noResultsMessage.id = 'noResultsMessage';
                noResultsMessage.innerHTML = '<td colspan="8" class="text-center text-muted">لا توجد منتجات تطابق البحث</td>';
                document.querySelector('#productsTable tbody').appendChild(noResultsMessage);
            }
        } else {
            if (noResultsMessage) {
                noResultsMessage.remove();
            }
        }
    });
</script>

@endsection

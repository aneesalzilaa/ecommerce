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

    {{-- ✅ زر لإضافة مورد جديد --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('suppliers.create') }}" class="btn btn-success">+ إضافة مورد جديد</a>
    </div>

    {{-- ✅ حقل البحث --}}
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="🔍 ابحث عن مورد بالاسم...">
    </div>

    {{-- ✅ رسالة لا يوجد نتائج --}}
    <div id="noResultsMessage" class="text-center text-danger my-3" style="display: none;">
        لا يوجد مورد بهذا الاسم.
    </div>

    {{-- ✅ جدول عرض الموردين --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">قائمة الموردين</h5>
            <div id="suppliersTable" class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المورد</th>
                            <th>رقم الهاتف</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $supplier->name }}</td>
                                <td>{{ $supplier->email }}</td>
                                <td>{{ $supplier->phone }}</td>
                                <td class="text-center">
                                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المورد؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">لا توجد بيانات موردين حالياً.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ✅ سكربت البحث --}}
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#suppliersTable tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            let supplierName = row.cells[1].textContent.toLowerCase();
            if (supplierName.includes(filter)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('noResultsMessage').style.display = (visibleCount === 0) ? 'block' : 'none';
    });
</script>
@endsection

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

    {{-- ✅ زر لإضافة فرع جديد --}}
    <div class="d-flex justify-content-end mb-3 col-12">
        <a href="{{ route('branches.create') }}" class="btn btn-success">+ إضافة فرع جديد</a>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="بحث عن الفرع..." style="width: 100%;">
    </div>

    {{-- ✅ جدول عرض الفروع --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">قائمة الفروع</h5>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="branchesTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الفرع</th>
                            <th>الموقع</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($branches as $branch)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $branch->name }}</td>
                                <td>{{ $branch->location }}</td>
                                <td class="text-center">
                                    {{-- زر تعديل --}}
                                    <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                                    {{-- زر حذف --}}
                                    <form action="{{ route('branches.destroy', $branch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الفرع؟');">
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
        let rows = document.querySelectorAll('#branchesTable tbody tr'); // تحديد جميع الصفوف في جدول الفروع
        let visibleCount = 0;

        rows.forEach(row => {
            let branchName = row.cells[1].textContent.toLowerCase(); // الحصول على اسم الفرع في العمود الثاني (index 1)
            let location = row.cells[2].textContent.toLowerCase(); // الحصول على الموقع في العمود الثالث (index 2)

            // إذا كان النص المدخل يحتوي على اسم الفرع أو الموقع
            if (branchName.includes(filter) || location.includes(filter)) {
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
                noResultsMessage.innerHTML = '<td colspan="4" class="text-center text-muted">لا توجد فروع تطابق البحث</td>';
                document.querySelector('#branchesTable tbody').appendChild(noResultsMessage);
            }
        } else {
            if (noResultsMessage) {
                noResultsMessage.remove();
            }
        }
    });
</script>

@endsection

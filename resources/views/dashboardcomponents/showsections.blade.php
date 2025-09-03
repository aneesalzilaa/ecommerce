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

    {{-- ✅ عرض أخطاء التحقق --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ زر لإضافة قسم جديد --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('section.addindex') }}" class="btn btn-success">+ إضافة قسم جديد</a>
    </div>

    {{-- ✅ حقل البحث --}}
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن قسم..." />
    </div>

    {{-- ✅ جدول عرض الأقسام --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">قائمة الأقسام</h5>
            <div class="table-responsive">
                <table id="sectionsTable" class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم القسم</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sections as $section)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $section->name }}</td>
                                <td class="text-center">
                                    {{-- زر تعديل --}}
                                    <a href="{{ route('sections.edit', $section->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                                    {{-- زر حذف --}}
                                    <form action="{{ route('sections.destroy', $section->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">لا توجد أقسام بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ✅ رسالة لا توجد نتائج --}}
    <div id="noResultsMessage" style="display:none; text-align: center; color: red;">
        لا توجد أقسام مطابقة لبحثك.
    </div>

</div>

<script>
    // إضافة الحدث عند الكتابة في حقل البحث
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase(); // أخذ قيمة النص المدخل في حقل البحث
        let rows = document.querySelectorAll('#sectionsTable tbody tr'); // تحديد جميع الصفوف في جدول الأقسام
        let visibleCount = 0;

        rows.forEach(row => {
            let sectionName = row.cells[1].textContent.toLowerCase(); // الحصول على اسم القسم في العمود الثاني (index 1)
            if (sectionName.includes(filter)) {
                row.style.display = ''; // إظهار الصف إذا كان الاسم يحتوي على النص المدخل
                visibleCount++;
            } else {
                row.style.display = 'none'; // إخفاء الصف إذا كان الاسم لا يحتوي على النص المدخل
            }
        });

        // عرض أو إخفاء رسالة "لا توجد قسم"
        document.getElementById('noResultsMessage').style.display = (visibleCount === 0) ? 'block' : 'none';
    });
</script>

@endsection

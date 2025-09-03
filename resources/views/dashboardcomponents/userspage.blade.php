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

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">

          <h5 class="card-title d-flex justify-content-between align-items-center">
            قائمة المستخدمين
            <a href="{{ route('register') }}" class="btn btn-primary">+ إضافة مستخدم</a>
          </h5>

          {{-- ✅ حقل البحث --}}
          <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن اسم المستخدم...">
          </div>

          <div class="table-responsive">
            <table class="table text-nowrap align-middle mb-0" id="usersTable">
              <thead>
                <tr class="border-2 border-bottom border-primary border-0">
                  <th>الاسم</th>
                  <th>البريد الإلكتروني</th>
                  <th class="text-center">الدور</th>
                  <th class="text-center">الإجراءات</th>
                </tr>
              </thead>
              <tbody class="table-group-divider">
                @foreach ($users as $user)
                  <tr>
                    <td class="fw-medium">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">{{ $user->role }}</td>
                    <td class="text-center">
                      <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                      <a href="{{ route('users.destroy', $user->id) }}"
                         onclick="event.preventDefault(); if(confirm('هل أنت متأكد من الحذف؟')) document.getElementById('delete-user-{{ $user->id }}').submit();"
                         class="btn btn-sm btn-danger">حذف</a>

                      <form id="delete-user-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                      </form>
                    </td>
                  </tr>
                @endforeach

                @if ($users->isEmpty())
                  <tr>
                    <td colspan="4" class="text-center text-muted">لا يوجد مستخدمون بعد.</td>
                  </tr>
                @endif
              </tbody>
            </table>

            {{-- ✅ رسالة لا توجد نتائج --}}
            <div id="noResultsMessage" class="text-center text-danger mt-3" style="display: none;">
              لا يوجد مستخدم بهذا الاسم.
            </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</div>

{{-- ✅ JavaScript للبحث --}}
<script>
  document.getElementById('searchInput').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#usersTable tbody tr');
    let visibleCount = 0;

    rows.forEach(row => {
      let name = row.cells[0].textContent.toLowerCase();
      if (name.includes(filter)) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    // عرض أو إخفاء رسالة "لا يوجد مستخدم"
    document.getElementById('noResultsMessage').style.display = (visibleCount === 0) ? 'block' : 'none';
  });
</script>
@endsection

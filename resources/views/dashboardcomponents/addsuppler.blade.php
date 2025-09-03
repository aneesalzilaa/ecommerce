@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">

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

    {{-- ✅ فورم إضافة مورد --}}
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">إضافة مورد جديد</h5>
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">اسم المورد</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>


                <div class="mb-3">
                    <label for="phone" class="form-label">رقم الهاتف</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">حفظ المورد</button>
            </form>
        </div>
    </div>

</div>
@endsection

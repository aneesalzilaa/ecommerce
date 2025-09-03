@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">
    <h1 class="mb-4">إضافة منتج جديد</h1>

    {{-- ✅ رسالة نجاح --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    {{-- ✅ النموذج --}}
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            {{-- اسم المنتج --}}
            <div class="col-md-6 mb-3">
                <label for="name">اسم المنتج</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            {{-- سعر الشراء --}}
            <div class="col-md-6 mb-3">
                <label for="purchase_price">سعر الشراء</label>
                <input type="number" step="0.01" class="form-control" id="purchase_price" name="purchase_price" required>
            </div>

            {{-- سعر المبيع --}}
            <div class="col-md-6 mb-3">
                <label for="sale_price">سعر المبيع</label>
                <input type="number" step="0.01" class="form-control" id="sale_price" name="sale_price" required>
            </div>

            {{-- المورد --}}
            <div class="col-md-6 mb-3">
                <label for="supplier_id">المورد</label>
                <select class="form-control" id="supplier_id" name="supplier_id" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- القسم --}}
            <div class="col-md-6 mb-3">
                <label for="section_id">القسم</label>
                <select class="form-control" id="section_id" name="section_id" required>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- القياسات --}}
            <div class="col-md-6 mb-3">
                <label for="sizes">القياسات</label>
                <input type="text" class="form-control" id="sizes" name="sizes">
            </div>

            {{-- الكمية --}}
            <div class="col-md-6 mb-3">
                <label for="quantity">الكمية</label>
                <input type="number" class="form-control" id="quantity" name="quantity" required>
            </div>

            {{-- صورة المنتج --}}
            <div class="col-md-6 mb-3">
                <label for="image">صورة المنتج</label>
                <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png">
            </div>

            {{-- زر الإرسال --}}
            <div class="col-12 mb-3">
                <button type="submit" class="btn btn-success">إضافة المنتج</button>
            </div>
        </div>
    </form>
</div>
@endsection

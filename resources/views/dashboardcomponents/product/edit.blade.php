<!-- resources/views/dashboardcomponents/product/edit.blade.php -->

@extends('dashboard.dashboardlayout')

@section('contact')

<div class="container">
    <h1>تعديل المنتج</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- اسم المنتج --}}
        <div class="form-group mb-3">
            <label for="name">اسم المنتج</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
        </div>

        {{-- سعر الشراء --}}
        <div class="form-group mb-3">
            <label for="purchase_price">سعر الشراء</label>
            <input type="number" step="0.01" class="form-control" id="purchase_price" name="purchase_price" value="{{ $product->purchase_price }}" required>
        </div>

        {{-- سعر المبيع --}}
        <div class="form-group mb-3">
            <label for="sale_price">سعر المبيع</label>
            <input type="number" step="0.01" class="form-control" id="sale_price" name="sale_price" value="{{ $product->sale_price }}" required>
        </div>

        {{-- المورد --}}
        <div class="form-group mb-3">
            <label for="supplier_id">المورد</label>
            <select class="form-control" id="supplier_id" name="supplier_id" required>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- القسم --}}
        <div class="form-group mb-3">
            <label for="section_id">القسم</label>
            <select class="form-control" id="section_id" name="section_id" required>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ $product->section_id == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- القياسات --}}
        <div class="form-group mb-3">
            <label for="sizes">القياسات</label>
            <input type="text" class="form-control" id="sizes" name="sizes" value="{{ $product->sizes }}">
        </div>

        {{-- الكمية --}}
        <div class="form-group mb-3">
            <label for="quantity">الكمية</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}" required>
        </div>

        {{-- صورة المنتج --}}
        <div class="form-group mb-3">
            <label for="image">صورة المنتج</label>
            <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png">
        </div>

        {{-- زر التحديث --}}
        <button type="submit" class="btn btn-success mt-3">تحديث المنتج</button>
    </form>
</div>

@endsection

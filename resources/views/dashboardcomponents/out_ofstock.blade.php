@extends('dashboard.dashboardlayout')

@section('contact')
<div class="container-fluid">
    <div class="container mt-4">
        <h4 class="mb-4 text-center">المنتجات الغير متوفرة في المخزون</h4>

        <!-- شريط البحث -->
        <div class="mb-4">
            <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن المنتج..." onkeyup="searchProducts()" />
        </div>

        @if($products->isEmpty())
            <div class="alert alert-info text-center">لا توجد منتجات غير متوفرة حالياً.</div>
        @else
            <div class="row" id="productList">
                @foreach($products as $product)
                    <div class="col-md-4 mb-4 product-card" data-name="{{ $product->name }}">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <div class="text-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="صورة المنتج" style="height: 200px; width: 100%; object-fit: cover; border-radius: 8px;">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" class="card-img-top" alt="بدون صورة" style="height: 200px; width: 100%; object-fit: cover; border-radius: 8px;">
                                    @endif
                                </div>
                                <h5 class="card-title text-center mt-3">{{ $product->name }}</h5>
                                <div class="card-text">
                                    <p><strong>القسم:</strong> {{ $product->section->name ?? 'غير محدد' }}</p>
                                    <p><strong>المورد:</strong> {{ $product->supplier->name ?? 'غير محدد' }}</p>
                                    <p><strong>السعر:</strong> {{ number_format($product->sale_price, 2) }} ريال</p>
                                    <div class="d-flex justify-content-center">
                                        <span class="badge bg-danger">الكمية: 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
    function searchProducts() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let productCards = document.querySelectorAll('.product-card');

        productCards.forEach(function(card) {
            let productName = card.getAttribute('data-name').toLowerCase();
            if (productName.indexOf(input) > -1) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>

@endsection

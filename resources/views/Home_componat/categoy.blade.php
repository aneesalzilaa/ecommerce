@extends('Homelayout.Homelayout')

@section('contact')
<div class="container my-5">

    <!-- 🔍 Search bar -->
    <div class="mb-4">
        <input type="text" id="searchInput" class="form-control" placeholder="Search for a product...">
    </div>

    <!-- 🛒 Product list -->
    <div class="row" id="product-list">
        @forelse($products as $product)
            <div class="col-md-4 mb-4 product-card">
                <div class="card h-100 shadow-sm rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img-top product-image">
                    <div class="card-body d-flex flex-column justify-content-between text-center">
                        <h5 class="card-title text-truncate">{{ $product->name }}</h5>
                        <p class="price fw-bold text-dark">$ {{ $product->sale_price }}</p>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary btn-sm mb-3">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No products available in this section currently.</p>
        @endforelse
    </div>
</div>

<!-- 💡 Product filter script -->
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            card.style.display = title.includes(searchValue) ? 'block' : 'none';
        });
    });
</script>

@endsection

@push('styles')
<style>
    /* Enhance card appearance */
    .product-card {
        transition: transform 0.3s ease;
        height: 100%;
    }

    .product-card:hover {
        transform: scale(1.05);
    }

    .product-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.1);
    }

    /* Enhance text sizes */
    .card-title {
        font-size: 1.1rem;
        font-weight: bold;
    }

    .card-text {
        font-size: 0.9rem;
    }

    .price {
        font-size: 1.4rem;  /* Increase font size */
        font-weight: 600;
        color: #333;  /* Price in black */
    }

    /* Button styling */
    .btn-outline-secondary {
        background-color: transparent;
        border-color: #6c757d;
        color: #6c757d;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }

    /* Add space between icon and text in button */
    .btn i {
        margin-right: 8px;
    }

    /* Enhance layout */
    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .text-truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
@endpush

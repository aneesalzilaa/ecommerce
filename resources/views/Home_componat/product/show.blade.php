@extends('Homelayout.Homelayout')

@section('contact')

<!-- Product Page Section Begin -->
<section class="product-page">
    <div class="container">
        <div class="row">

            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="product-slider owl-carousel">
                    <div class="product-img">
                        <figure>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            <div class="p-status">New</div>
                        </figure>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="product-content mb-3">
                    <h2>{{ $product->name }}</h2>
                    <div class="pc-meta">
                        <h5>${{ number_format($product->sale_price, 2) }}</h5>
                    </div>
                    <p>{{ $product->description }}</p>
                    <ul class="tags">
                        <li><span>Category :</span> {{ $product->section->name }}</li>
                    </ul>

                    <!-- Product Sizes -->
                    @if ($sizes && count($sizes) > 0)
                        <div class="product-sizes mb-3">
                            <h5>Available Sizes:</h5>
                            <select name="size" id="size" class="form-control" required>
                                <option value="" disabled selected>Select a size</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size }}">{{ $size }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <p>No sizes available.</p>
                    @endif

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.add', ['productId' => $product->id]) }}" method="POST">
                        @csrf
                        <div class="product-quantity mb-3">
                            <label for="quantity" class="form-label fw-bold">Quantity</label>
                            <div class="input-group" style="max-width: 200px;">
                                <button type="button" class="btn btn-outline-secondary" id="decrease-btn">-</button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" id="quantity" class="form-control text-center">
                                <button type="button" class="btn btn-outline-secondary" id="increase-btn">+</button>
                            </div>
                            <small id="quantity-alert" class="text-danger d-none">
                                You've reached the maximum quantity available in stock ({{ $product->quantity }}).
                            </small>
                        </div>

                        <!-- Hidden Fields -->
                        <input type="hidden" name="size" id="hidden-size" value="{{ $sizes[0] ?? '' }}">
                        <input type="hidden" name="quantity" id="hidden-quantity" value="1">

                        <button type="submit" class="primary-btn pc-btn mb-3">Add to cart</button>
                    </form>

                    <!-- Rating Section -->
                    @if(auth()->guard('customer')->check())
                        <form id="rating-form" action="{{ route('ratings.store', ['product' => $product->id]) }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="rating" id="rating-input" value="">
                            <label for="rating" class="form-label fw-bold">Your Rating:</label>
                            <div class="star-rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <span class="star" data-value="{{ $i }}">★</span>
                                @endfor
                            </div>
                        </form>
                    @else
                        <p class="text-muted mt-3">You must be logged in to rate this product.</p>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>
<!-- Product Page Section End -->

<!-- Related Product Section Begin -->
<section class="related-product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Related Products</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($sameSectionProducts as $relatedProduct)
                <div class="col-lg-3 col-sm-6">
                    <div class="single-product-item shadow-sm p-3 mb-5 bg-white rounded text-center">
                        <figure>
                            <a href="{{ route('products.show', $relatedProduct->id) }}">
                                <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" class="img-fluid" style="height: 250px; object-fit: cover;">
                            </a>
                            <div class="p-status">New</div>
                        </figure>
                        <div class="product-text">
                            <h6 class="fw-bold">{{ $relatedProduct->name }}</h6>
                            <p class="text-muted">${{ number_format($relatedProduct->sale_price, 2) }}</p>
                            <a href="{{ route('products.show', $relatedProduct->id) }}" class="btn btn-dark btn-sm">view product</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Related Product Section End -->

<!-- Product Comments Section Begin -->
<section class="product-comments py-4" style="background-color: #f0f0f0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="mb-4">Customer Reviews</h3>

                <!-- Display Comments -->
                <div class="comments-list">
                    @forelse ($product->comments as $index => $comment)
                        <div class="bg-white border rounded px-4 py-3 mb-3" style="background-color: {{ $index % 2 == 0 ? '#e0e0e0' : '#f9f9f9' }};">
                            <div class="d-flex justify-content-between mb-1">
                                <strong class="text-dark">{{ $comment->customer->name }}</strong>
                                <span class="text-muted" style="font-size: 0.9rem;">— {{ $comment->created_at->format('F d, Y') }}</span>
                            </div>

                            <div class="text-secondary" style="line-height: 1.7; font-size: 1rem;">
                                {{ $comment->content }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No reviews yet. Be the first to write one!</p>
                    @endforelse
                </div>

                <!-- Add Comment Form -->
                @if (auth()->check())
                    <div class="add-comment-form mt-5">
                        <h5>Add Your Review</h5>
                        <form action="{{ route('comments.store', ['product' => $product->id]) }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="form-group">
                                <textarea name="content" class="form-control" rows="3" placeholder="Write your comment here..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark mt-2">
                                <i class="fa fa-paper-plane"></i> Submit Review
                            </button>
                        </form>
                    </div>
                @else
                    <p class="mt-3 text-muted">You must be logged in to add a review.</p>
                @endif

            </div>
        </div>
    </div>
</section>
<!-- Product Comments Section End -->

@endsection

@push('styles')
<style>
    body {
        background-color: #f5f5f5;
    }

    .comments-list {
        margin-top: 30px;
    }

    .add-comment-form textarea.form-control {
        border-radius: 10px;
        padding: 15px;
        border: 1px solid #ccc;
        resize: none;
    }

    .add-comment-form h5 {
        margin-bottom: 15px;
        font-weight: bold;
    }

    .add-comment-form button {
        background-color: #6c63ff;
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        border: none;
        font-size: 1rem;
        transition: background-color 0.3s;
    }

    .add-comment-form button:hover {
        background-color: #574dd8;
    }

    .product-comments {
        background-color: #f0f0f0;
    }

    .comments-list .bg-white {
        background-color: #f9f9f9;
    }

    .comments-list .bg-white:nth-child(odd) {
        background-color: #e0e0e0;
    }

    /* ⭐ ستايل النجوم */
    .star-rating {
        direction: rtl;
        display: inline-flex;
        gap: 5px;
    }

    .star-rating .star {
        font-size: 2rem;
        color: #ccc;
        cursor: pointer;
        transition: color 0.3s;
    }

    .star-rating .star:hover,
    .star-rating .star:hover ~ .star {
        color: #ffc107;
    }
</style>
@endpush
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const decreaseBtn = document.getElementById('decrease-btn');
        const increaseBtn = document.getElementById('increase-btn');
        const quantityInput = document.getElementById('quantity');
        const hiddenQuantityInput = document.getElementById('hidden-quantity');
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        const minQuantity = parseInt(quantityInput.getAttribute('min'));
        const quantityAlert = document.getElementById('quantity-alert');

        decreaseBtn.addEventListener('click', function () {
            let quantity = parseInt(quantityInput.value);
            if (quantity > minQuantity) {
                quantity--;
                quantityInput.value = quantity;
                hiddenQuantityInput.value = quantity;
            }

            if (quantity < maxQuantity) {
                quantityAlert.classList.add('d-none');
            }
        });

        increaseBtn.addEventListener('click', function () {
            let quantity = parseInt(quantityInput.value);
            if (quantity < maxQuantity) {
                quantity++;
                quantityInput.value = quantity;
                hiddenQuantityInput.value = quantity;
            }

            if (quantity === maxQuantity) {
                quantityAlert.classList.remove('d-none');
            } else {
                quantityAlert.classList.add('d-none');
            }
        });

        quantityInput.addEventListener('input', function () {
            let quantity = parseInt(quantityInput.value);

            if (quantity >= maxQuantity) {
                quantityInput.value = maxQuantity;
                hiddenQuantityInput.value = maxQuantity;
                quantityAlert.classList.remove('d-none');
            } else {
                hiddenQuantityInput.value = quantity;
                quantityAlert.classList.add('d-none');
            }
        });

        // إرسال التقييم تلقائيًا عند اختيار النجمة
        const stars = document.querySelectorAll('.star-rating .star');
        const ratingInput = document.getElementById('rating-input');
        const form = document.getElementById('rating-form');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const rating = this.getAttribute('data-value');
                ratingInput.value = rating;
                form.submit();
            });
        });
    });
</script>


@extends('Homelayout.Homelayout')

@section('contact')

<!-- Displaying Session Messages -->
<div class="d-flex justify-content-center">
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif
</div>

<!-- Hero Slider Begin -->
<section>
    <div class="hero-items owl-carousel">
        <div class="single-slider-item set-bg" data-setbg="img/slider-1.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>2019</h1>
                        <h2>Lookbook.</h2>
                        <a href="#" class="primary-btn">See More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="single-slider-item set-bg" data-setbg="img/slider-2.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>2019</h1>
                        <h2>Lookbook.</h2>
                        <a href="#" class="primary-btn">See More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="single-slider-item set-bg" data-setbg="img/slider-3.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>2019</h1>
                        <h2>Lookbook.</h2>
                        <a href="#" class="primary-btn">See More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Slider End -->

<!-- Features Section Begin -->
<section class="features-section spad ">
    <div class="features-ads">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="single-features-ads first">
                        <img src="img/icons/f-delivery.png" alt="">
                        <h4>Free shipping</h4>
                        <p>Fusce urna quam, euismod sit amet mollis quis, vestibulum quis velit. Vesti bulum mal
                            esuada aliquet libero viverra cursus. </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-features-ads second">
                        <img src="img/icons/coin.png" alt="">
                        <h4>100% Money back </h4>
                        <p>Urna quam, euismod sit amet mollis quis, vestibulum quis velit. Vesti bulum mal esuada
                            aliquet libero viverra cursus. </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-features-ads">
                        <img src="img/icons/chat.png" alt="">
                        <h4>Online support 24/7</h4>
                        <p>Urna quam, euismod sit amet mollis quis, vestibulum quis velit. Vesti bulum mal esuada
                            aliquet libero viverra cursus. </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Features Section End -->

<!-- Complaints Section Begin -->

<!-- Complaints Section End -->

<!-- Latest Product Begin -->
<section class="latest-products spad section-background">
    <div class="container">
        <div class="product-filter">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="section-title">
                        <h2>Latest Products</h2>
                    </div>

                    @php
                        function sectionClass($name) {
                            return '.' . strtolower(str_replace(' ', '-', $name));
                        }
                    @endphp

                    <ul class="product-controls">
                        <li class="active" data-filter="*">All</li>
                        @foreach ($sections as $section)
                            <li data-filter="{{ sectionClass($section->name) }}">{{ $section->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="row" id="product-list">
            @foreach ($products as $product)
                @php
                    $sectionClass = strtolower(str_replace(' ', '-', $product->section->name));
                @endphp
                <div class="col-lg-3 col-sm-6 mix {{ $sectionClass }}">
                    <div class="single-product-item shadow-sm p-3 bg-white rounded text-center">
                        <figure class="mb-3 position-relative">
                            <a href="#"><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="height: 250px; object-fit: cover;"></a>
                        </figure>
                        <div class="product-text">
                            <h6 class="fw-bold">{{ $product->name }}</h6>
                            <p class="text-muted">${{ number_format($product->sale_price, 2) }}</p>
                            <div class="d-grid gap-2 mt-3">
                                <a href="{{ route('products.show',$product->id) }}" class="btn btn-outline-secondary btn-sm mb-3">Product Details</a>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm mb-3">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Latest Product End -->

<!-- Most Rated Products Section Begin -->
<section class="most-rated-products spad ">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <div class="section-title">
                    <h2>Most Rated Products</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($mostRatedProducts as $product)
                <div class="col-lg-3 col-sm-6">
                    <div class="single-product-item shadow-sm p-3 bg-white rounded text-center">
                        <figure class="mb-3 position-relative">
                            <a href="#"><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="height: 250px; object-fit: cover;"></a>
                        </figure>
                        <div class="product-text">
                            <h6 class="fw-bold">{{ $product->name }}</h6>
                            <p class="text-muted">${{ number_format($product->sale_price, 2) }}</p>
                            <div class="d-grid gap-2 mt-3">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary btn-sm mb-3">Product Details</a>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm mb-3">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Most Rated Products Section End -->

<!-- Most Sold Products Section Begin -->
<section class="most-sold-products spad section-background">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title mb-5">
                    <h2>Most Sold Products</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($mostSoldProducts as $product)
                <div class="col-lg-3 col-sm-6">
                    <div class="single-product-item shadow-sm p-3 bg-white rounded text-center">
                        <figure class="mb-3 position-relative">
                            <a href="#"><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="height: 250px; object-fit: cover;"></a>
                        </figure>
                        <div class="product-text">
                            <h6 class="fw-bold">{{ $product->name }}</h6>
                            <p class="text-muted">${{ number_format($product->sale_price, 2) }}</p>
                            <div class="d-grid gap-2 mt-3">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary btn-sm mb-3">Product Details</a>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm mb-3">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Most Sold Products Section End -->
<section class="complaints-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Submit Your Complaints</h2>
                    <p>If you have any concerns or issues, feel free to submit your complaints via our social media platforms. We’re here to help!</p>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-3 mb-4">
                <div class="complaints-item text-center">
                    <a href="https://www.facebook.com" target="_blank" class="d-block">
                        <i class="fab fa-facebook-f fa-3x mb-2 icon-facebook"></i>
                        <h5>Facebook</h5>
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="complaints-item text-center">
                    <a href="https://www.instagram.com" target="_blank" class="d-block">
                        <i class="fab fa-instagram fa-3x mb-2 icon-instagram"></i>
                        <h5>Instagram</h5>
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="complaints-item text-center">
                    <a href="tel:+1234567890" class="d-block">
                        <i class="fas fa-phone-alt fa-3x mb-2 icon-phone"></i>
                        <h5>Phone</h5>
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="complaints-item text-center">
                    <a href="https://wa.me/+1234567890" target="_blank" class="d-block">
                        <i class="fab fa-whatsapp fa-3x mb-2 icon-whatsapp"></i>
                        <h5>WhatsApp</h5>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .icon-facebook {
        color: #3b5998;
        transition: color 0.3s ease;
    }

    .icon-facebook:hover {
        color: #1877f2;
    }

    .icon-instagram {
        color: #e1306c;
        transition: color 0.3s ease;
    }

    .icon-instagram:hover {
        color: #c13584;
    }

    .icon-phone {
        color: #34b7f1;
        transition: color 0.3s ease;
    }

    .icon-phone:hover {
        color: #128c7e;
    }

    .icon-whatsapp {
        color: #25d366; /* اللون المميز لواتساب */
        transition: color 0.3s ease;
    }

    .icon-whatsapp:hover {
        color: #128c7e; /* اللون الأخضر الداكن عند التفاعل */
    }

    .complaints-item a {
        text-decoration: none;
    }

    .complaints-item h5 {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-top: 10px;
    }

    .row > .col-md-3 {
        margin-bottom: 30px; /* المسافة بين الأعمدة */
    }
</style>


@endsection

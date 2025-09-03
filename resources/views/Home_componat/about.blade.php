@extends('Homelayout.Homelayout')

@section('contact')

<!-- Services Section Begin -->
<section class="services-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Our Services</h2>
                    <p>We provide a wide range of services to ensure the best shopping experience for our customers.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Service 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item card shadow-sm rounded">
                    <div class="service-icon">
                        <i class="fas fa-truck fa-4x text-dark"></i>
                    </div>
                    <h4>Fast & Reliable Delivery</h4>
                    <p>We offer fast and reliable delivery services to ensure your products reach you in the shortest time possible.</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item card shadow-sm rounded">
                    <div class="service-icon">
                        <i class="fas fa-undo fa-4x text-dark"></i>
                    </div>
                    <h4>Easy Returns & Exchanges</h4>
                    <p>If you're not satisfied with your purchase, we offer easy returns and exchanges within 30 days.</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-item card shadow-sm rounded">
                    <div class="service-icon">
                        <i class="fas fa-headset fa-4x text-dark"></i>
                    </div>
                    <h4>24/7 Customer Support</h4>
                    <p>Our dedicated support team is available 24/7 to assist you with any questions or concerns you may have.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Services Section End -->

<!-- About Us Section Begin -->
<section class="about-us-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>About Us</h2>
                    <p>We are an e-commerce platform dedicated to providing a wide variety of high-quality products at competitive prices.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="about-content">
                    <h4>Our Mission</h4>
                    <p>Our mission is to offer our customers the best shopping experience by providing a wide selection of quality products and excellent customer service.</p>
                    <h4>Our Vision</h4>
                    <p>To become a global leader in the e-commerce industry, known for our customer-centric approach and innovative solutions.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="img/depositphotos_49080337-stock-photo-about-us.jpg" alt="About Us">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Us Section End -->

@endsection

@section('styles')
<style>
    /* Add some margin between the cards */
    .service-item {
        margin-bottom: 30px;
        border-radius: 15px; /* Add rounded corners */
    }

    /* Make sure the cards are responsive on mobile */
    .service-item .service-icon {
        margin-bottom: 20px;
    }

    /* Apply padding for better appearance */
    .service-item .card {
        padding: 20px;
        border-radius: 15px; /* Rounded corners for the cards */
    }

    /* Adjust the spacing for smaller screens */
    @media (max-width: 768px) {
        .service-item {
            margin-bottom: 20px; /* Less space between cards on smaller screens */
        }

        .service-item .card {
            padding: 15px; /* Reduce padding for smaller screens */
        }
    }
</style>
@endsection

@extends('Homelayout.Homelayout')

@section('contact')

<div class="container text-center mt-5">
    <h2 class="mb-4">Contact Us</h2>
    <p class="mb-5">We are a delivery company in Syria offering fast and reliable delivery services. Feel free to reach out to us through the social media links below or by using the contact form.</p>

    <!-- Social Media Links -->
    <div class="social-links mb-5">
        <a href="https://www.facebook.com/yourpage" target="_blank" class="social-icon facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://twitter.com/yourprofile" target="_blank" class="social-icon twitter">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="https://www.instagram.com/yourprofile" target="_blank" class="social-icon instagram">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://wa.me/yourwhatsappnumber" target="_blank" class="social-icon whatsapp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* تنسيق النص */
    h2 {
        font-size: 2rem;
        font-weight: bold;
        color: #333;
    }

    p {
        font-size: 1.1rem;
        color: #777;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }

    .social-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #f1f1f1;
        font-size: 1.5rem;
        color: #333;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .social-icon:hover {
        background-color: #333;
        color: white;
        transform: scale(1.1);
    }

    .facebook:hover {
        background-color: #3b5998;
    }

    .twitter:hover {
        background-color: #1DA1F2;
    }

    .instagram:hover {
        background-color: #E4405F;
    }

    .whatsapp:hover {
        background-color: #25D366;
    }
</style>
@endsection

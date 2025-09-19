@extends('layouts.website.master')
@section('title', $page_title)
@section('content')
<style>
    .paddings{ padding:50px 0; }
    h2.fs-40{ font-size: 4rem !important; }
    @media (max-width: 767.98px) { .card{ padding:1.5rem !important; } }
</style>

<!-- Banner Section -->

@if (!empty($banner->image))
        <section class="inner-banner registration-banner"
            style="background-image: url('{{ asset('public/admin/assets/images/banner') }}/{{ $banner->image }}');">
        @else
        <section class="inner-banner registration-banner" 
            style="background-image: url('{{ asset('public/admin/assets/images/images.png') }}');" style="width:100%">
    @endif
        <div class="banner-wrapper position-relative z-1">
            <div class="container">
                <div class="row"> 
                    <div class="col-lg-12 col-xl-12 text-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
                        @if (isset($banner))
                            <h1 class="title-theme-gradient banner-title">{{ $banner->name }}</h1>
                        @endif
                    </div>
                </div> 
            </div>
        </div>
    </section>
<!-- Signup Form Section -->
<section class="paddings auth-section" id="signup-form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">
                <div class="signup-form auth-card shadow-lg border-0 rounded-4 p-4 p-md-5" data-aos="flip-left" data-aos-easing="linear"
                data-aos-duration="1500">
                    <h2 class="mb-4 text-center heading text-uppercase fw-bold text-black fs-40"><span>Integrity Development Registration</span></h2>   
                    <form method="POST" action="{{ route('user.register.store') }}" id="subscription-form" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden Inputs -->
                        @php
                            // Define the mapping of package_for IDs to role names
                            $roleMapping = [
                                1 => 'User',
                                2 => 'Electrician',
                                // Add more mappings if needed
                            ];

                            // Get the role name based on the package_for ID
                            $roleName = $roleMapping[$package->package_for] ?? 'Unknown';
                        @endphp
                        <input type="hidden" name="amount" value="{{ $package->price ?? 0 }}">
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        <input type="hidden" name="package_description" value="{{ $package->description }}">
                        <input type="hidden" name="role" value="{{ $roleName }}">
                        <div class="row g-3">
                            <!-- First Name -->
                            <div class="col-12 col-md-6">
                                <input type="text" class="form-control input-field fs-16 @error('name') is-invalid @enderror" name="name" id="input1" placeholder="First Name" value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <!-- Last Name -->
                            <div class="col-12 col-md-6">
                                <input type="text" class="form-control input-field fs-16 @error('last_name') is-invalid @enderror" name="last_name" id="input2" placeholder="Last Name" value="{{ old('last_name') }}" required>
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <!-- Phone -->
                            <div class="col-12 col-md-6">
                                <input type="text" class="form-control input-field fs-16 @error('phone') is-invalid @enderror" name="phone" id="input4" placeholder="Phone" value="{{ old('phone') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <!-- Email -->
                            <div class="col-12 col-md-6">
                                <input type="email" class="form-control input-field fs-16 @error('email') is-invalid @enderror" name="email" id="input3" placeholder="Email" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <!-- Password -->
                            <div class="col-12 col-md-6">
                                <input type="password" class="form-control input-field fs-16 @error('password') is-invalid @enderror" name="password" id="input5" placeholder="Password" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <!-- Confirm Password -->
                            <div class="col-12 col-md-6">
                                <input type="password" class="form-control input-field fs-16 @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="input6" placeholder="Confirm Password" required>
                                @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                             
                            <!-- Payment Amount & Stripe -->
                            @if($package->price != 0)
                            <div class="col-12">
                                <div class="alert alert-info text-center mb-2 rounded-3" style="background:#e3f6fc; color:#1a355e;">
                                    <strong>Package:</strong> {{ $package->title }}<br>
                                    <strong> Payment Amount:</strong> ${{ $package->price }} {{ $package->period }}
                                </div>
                                <div class="mb-3 p-3 border rounded bg-light" id="card-element"></div>
                            </div>
                            @endif
                            <!-- Terms and Conditions -->
                            <div class="col-12 d-flex align-items-center flex-wrap">
                                <input type="checkbox" class="form-check-input me-2" name="terms" id="Check1" required>
                                <label class="form-check-label text-white" for="Check1">
                                    I agree to the <a href="#" class="text-decoration-underline" style="color: #075eff">Terms & Conditions</a> and <a href="#" class="text-decoration-underline" style="color: #075eff">Privacy Policy</a>
                                </label>
                                @error('terms') <div class="invalid-feedback d-block ms-2">{{ $message }}</div> @enderror
                            </div>
                            <!-- Payment Methods Image -->
                            @if($package->price != 0)
                            <div class="col-12 text-end">
                                <img src="{{ asset('public/assets/website/images/stripe_secure.png') }}" alt="Pay-methods" class="img-fluid" style="width:140px;">
                            </div>
                            @endif
                            <!-- Submit Button -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn-dark-pill w-100 py-3 fs-18 fw-bold text-uppercase" id="register-btn">
                                    <span id="register-spinner" class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                                    Register Now
                                </button>
                            </div>
                        </div>
                        @if($errors->has('error'))
                            <div class="alert alert-danger mt-3">{{ $errors->first('error') }}</div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@if($package->price != 0)
<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Stripe
        var stripe = Stripe("{{ config('services.stripe.key') }}");
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element');

        // Handle form submission
        var form = document.getElementById('subscription-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            document.getElementById('register-btn').disabled = true;
            document.getElementById('register-spinner').classList.remove('d-none');
            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    alert(result.error.message);
                    document.getElementById('register-btn').disabled = false;
                    document.getElementById('register-spinner').classList.add('d-none');
                } else {
                    stripeTokenHandler(result.token);
                }
            });
        });
        function stripeTokenHandler(token) {
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'stripeToken');
            hiddenInput.setAttribute('value', token.id);
            form.appendChild(hiddenInput);
            form.submit();
        }
    });
</script>
@endif
<script>
    document.getElementById('subscription-form').addEventListener('submit', function() {
        document.getElementById('register-btn').disabled = true;
        document.getElementById('register-spinner').classList.remove('d-none');
    });
</script>
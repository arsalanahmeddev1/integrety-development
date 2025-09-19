@extends('layouts.website.master')
@section('title', $page_title)
@section('content')
<style>
    .hero-slide {
        width: 100%;
        height: 100vh;
        min-height: 600px;
        background-size: cover;
        background-position: bottom;
        background-repeat: no-repeat;
        position: relative;
    }
</style>
    <!-- Hero Banner Slider -->
    <section class="hero-banner position-relative">
        <div class="swiper hero-banner">
            <div class="swiper-wrapper"> 
                @foreach($homesliders as $slider)
                    <div class="swiper-slide">
                        <div class="hero-slide d-flex align-items-center position-relative"
                            style="background-image: url('{{ asset('public/admin/assets/images/HomeSlider/' . $slider->image) }}');">
                            <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay"></div>
                            <div class="container position-relative">
                                <div class="row justify-content-center">
                                    <div class="col-12 col-lg-10 text-center text-white py-5" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
                                        <h1 class="hero-title fw-bold lh-1 mb-3">
                                            @if($slider->heading)
                                                <span class="d-block">{!! $slider->heading !!}</span>
                                            @else
                                                <span class="d-block">Simplify Submittals</span>
                                                <span class="d-block">Streamline Projects</span>
                                            @endif
                                        </h1>
                                        @if($slider->description)
                                            <p class="hero-subtext opacity-75 mb-4">{{ $slider->description }}</p>
                                        @else
                                            <p class="hero-subtext opacity-75 mb-4">Project Management Support built for Electrical Contractors.</p>
                                        @endif
                                        <a href="{{ route('registration') }}" class="btn-cta">Create Account</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>    
        </div>
    </section>

    <section id="how-it-works" class="hiw-section py-80">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="hiw-title title-theme-gradient" data-aos="flip-left" data-aos-easing="linear"
                    data-aos-duration="1500">How It Works</h2>
                </div>
            </div>
            <div class="row g-4 hiw-grid justify-content-center">
                <div class="col-6 col-md-3 text-center">
                    <div class="hiw-item">
                        <div class="hiw-icon">
                            <img src="{{ asset('public/assets/website/images/icons/1.png') }}" alt="Create Projects & Upload Specs">
                            <!-- <i class="fa-solid fa-pen"></i> -->
                        </div>
                        <div class="hiw-caption">Create Projects &<br/>Upload Specs</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="hiw-item">
                        <div class="hiw-icon">
                            <img src="{{ asset('public/assets/website/images/icons/2.png') }}" alt="Auto‑Build Submittals from Specifications">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                        </div>
                        <div class="hiw-caption">Auto‑Build Submittals<br/>from Specifications</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="hiw-item">
                        <div class="hiw-icon">
                            <img src="{{ asset('public/assets/website/images/icons/3.png') }}" alt="Track Status: Pending, Approved, Revise">
                            <!-- <i class="fa-solid fa-magnifying-glass"></i> -->
                        </div>
                        <div class="hiw-caption">Track Status: Pending,<br/>Approved, Revise</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="hiw-item">
                        <div class="hiw-icon">
                            <img src="{{ asset('public/assets/website/images/icons/4.png') }}" alt="Send Submittals & Email Vendors">
                            <!-- <i class="fa-regular fa-envelope"></i> -->
                        </div>
                        <div class="hiw-caption">Send Submittals &<br/>Email Vendors</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- key features -->
    <section id="key-features" class="kf-section py-80">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="kf-title title-theme-gradient" data-aos="flip-left" data-aos-easing="linear"
                    data-aos-duration="1500">Key Features</h2>
                </div>
            </div>

			<div class="row g-4 kf-grid justify-content-center">
				@foreach ($key_features as $feature)
					@php
						$positionInRow = $loop->index % 3;
						$remainder = $loop->count % 3;
						$aos = $positionInRow === 0 ? 'fade-left' : ($positionInRow === 1 ? 'fade-up' : 'fade-right');
						if ($remainder === 2 && $loop->last && $positionInRow === 1) {
							$aos = 'fade-right';
						}
						if ($remainder === 1 && $loop->last) {
							$aos = 'fade';
						}
					@endphp
					<div class="col-12 col-md-6 col-lg-4" data-aos="{{ $aos }}" data-aos-easing="linear" data-aos-duration="1500">
						<div class="kf-card h-100">
							<h3 class="kf-card-title title-theme-gradient">
								 {{ $feature->title }} 
							</h3>
							<p class="kf-card-text">{{ $feature->description }}</p>
						</div>
					</div>
				@endforeach
			</div>
        </div>
    </section>
    <!-- end key features -->

    <!-- about us -->
    @if(isset($home_page_data['about_status']) && $home_page_data['about_status'] == 1)
    <section id="about-integrity" class="about-integrity-section py-80">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <h2 class="about-title mb-4 title-theme-gradient" data-aos="fade-down" data-aos-easing="linear"
                    data-aos-duration="1500"> {{ $home_page_data['home_about_heading'] }} </h2>
                    <div class="about-subtext" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">{!! $home_page_data['home_about_description'] !!}</div>
                </div>
                <div class="col-lg-6">
                    <div>
                        <img src="{{ asset('/public/admin/assets/images/page/'.$home_page_data['home_about_image']) }}" alt="Integrity Development" class="img-fluid" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
    <!-- end about us -->

    <!-- testimonials -->
    <section id="testimonials" class="testimonials-section py-80">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="testimonials-title title-theme-gradient" data-aos="flip-left" data-aos-easing="linear"
                data-aos-duration="1500">Testimonials</h2>
                </div>
            </div>
 
            <div class="row g-4 justify-content-center">
				@forelse($testimonials as $t)
					@php
						$positionInRow = $loop->index % 3;
						$remainder = $loop->count % 3;
						$aos = $positionInRow === 0 ? 'fade-left' : ($positionInRow === 1 ? 'fade-up' : 'fade-right');
						if ($remainder === 2 && $loop->last && $positionInRow === 1) {
							$aos = 'fade-right';
						}
						if ($remainder === 1 && $loop->last) {
							$aos = 'fade-up';
						}
					@endphp
					<div class="col-12 col-lg-4" data-aos="{{ $aos }}" data-aos-easing="linear" data-aos-duration="1500">
                        <div class="tmn-card h-100">
                            <div class="tmn-header">
                                <div class="tmn-avatar">
                                    <img src="{{ !empty($t->image) ? asset('public/admin/assets/images/testimonials/' . $t->image) : asset('public/admin/assets/img/dummy-user.png') }}"
                                        alt="{{ $t->name }}">
                                </div>
                                <div>
                                    <div class="tmn-name">{{ $t->name }}</div>
                                    @if (!empty($t->designation))
                                        <div class="tmn-role">{{ $t->designation }}</div>
                                    @endif
                                </div>
                            </div>
                            <p class="tmn-text">{!! $t->comment !!}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 col-lg-8">
                        <div class="tmn-card h-100">
                            <p class="tmn-text text-center">No testimonials found.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    <a href="{{ route('testimonials') }}" class="btn-ghost">View All</a>
                </div>
            </div>
        </div>
    </section>
    <!-- end testimonials -->

@endsection

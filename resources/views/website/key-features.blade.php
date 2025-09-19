@extends('layouts.website.master')
@section('title', $page_title)
@section('content')
    @if (!empty($banner->image))
        <section class="inner-banner key-features-banner"
            style="background-image: url('{{ asset('public/admin/assets/images/banner') }}/{{ $banner->image }}');">
        @else
            <section class="inner-banner key-features-banner"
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
@endsection

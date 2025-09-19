@extends('layouts.website.master')
@section('title', $page_title)
@section('content')
    @if (!empty($banner->image))
        <section class="inner-banner testimonials-banner"
            style="background-image: url('{{ asset('public/admin/assets/images/banner') }}/{{ $banner->image }}');">
        @else
            <section class="inner-banner testimonials-banner"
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
        </div>
    </section>
    <!-- end testimonials -->
@endsection

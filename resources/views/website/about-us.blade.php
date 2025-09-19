@extends('layouts.website.master')
@section('title', $page_title)
@section('content')
    @if (!empty($banner->image))
        <section class="inner-banner about-us-banner"
            style="background-image: url('{{ asset('public/admin/assets/images/banner') }}/{{ $banner->image }}');">
        @else
            <section class="inner-banner about-us-banner"
                style="background-image: url('{{ asset('public/admin/assets/images/images.png') }}');" style="width:100%">
    @endif
    <div class="banner-wrapper position-relative z-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-xl-12 text-center" data-aos="fade-up" data-aos-easing="linear"
                    data-aos-duration="1500">
                    @if (isset($banner))
                        <h1 class="title-theme-gradient banner-title">{{ $banner->name }}</h1>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </section>

    <!-- About Hero Section -->
    <section class="about-hero-section py-80" style="background: #0f0f0f;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">
                    <div class="about-hero-content">
                        <h2 class="about-hero-title title-theme-gradient" style="font-size: 48px; font-weight: 700; margin-bottom: 30px;">
                           {{ $home_page_data['about_title'] }}
                        </h2>
                        <p class="about-hero-text" style="color: #bdbdbd; font-size: 18px; line-height: 1.7; margin-bottom: 30px;">
                            {{ $home_page_data['about_description'] }}
                        </p>
                        <p class="about-hero-text" style="color: #bdbdbd; font-size: 18px; line-height: 1.7; margin-bottom: 40px;">
                            {{ $home_page_data['about_description_two'] }}
                        </p>
                        <div class="about-stats d-flex gap-4">
                            <div class="stat-item title-theme-gradient text-center">
                                <h3 style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $home_page_data['projects_completed'] }}</h3>
                                <p style="font-size: 14px; margin: 0;">Projects Completed</p>
                            </div>
                            <div class="stat-item title-theme-gradient text-center">
                                <h3 style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $home_page_data['team_members'] }}</h3>
                                <p style=" font-size: 14px; margin: 0;">Team Members</p>
                            </div>
                            <div class="stat-item title-theme-gradient text-center">
                                <h3 style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $home_page_data['years_experience'] }}</h3>
                                <p style=" font-size: 14px; margin: 0;">Years Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">
                    <div class="about-hero-image">
                        @if (!empty($home_page_data['about_us_image']))
                            <img src="{{ asset('/public/admin/assets/images/page/' . $home_page_data['about_us_image']) }}"
                                class="img-fluid rounded-3" style="box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="About Integrity Development">
                        @else
                            <img src="{{ asset('public/admin/assets/images/images.png') }}"
                                class="img-fluid rounded-3" style="box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="About Integrity Development">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section py-80" style="background: #000;">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="services-title title-theme-gradient" style="font-size: 48px; font-weight: 700; margin-bottom: 20px;">
                        Our <span>Services</span>
                    </h2>
                    <p class="services-subtitle" style="color: #bdbdbd; font-size: 18px; max-width: 600px; margin: 0 auto;">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                </div>
            </div>
            
            <div class="row g-4 services-grid">
                @foreach ($services as $service)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card title-theme-gradient">
                        <div class="service-icon title-theme-gradient">
                            <img src="{{ asset('public/admin/assets/images/services') }}/{{ $service->icon }}" alt="{{ $service->title }}" style="width: 32px; height: 32px;">
                        </div>
                        <h3 class="service-card-title title-theme-gradient">{{ $service->title }}</h3>
                        <div class="service-card-text title-theme-gradient">{!! $service->description !!}</div>
                    </div>
                </div>
                @endforeach 
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section py-80" style="background: #0f0f0f;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">
                    <div class="mission-content">
                        <h2 class="mission-title title-theme-gradient" style="font-size: 48px; font-weight: 700; margin-bottom: 30px;">
                            {{ $home_page_data['our_mission_title'] }}
                        </h2>
                        <p class="mission-text" style="color: #bdbdbd; font-size: 18px; line-height: 1.7; margin-bottom: 30px;">
                            {{ $home_page_data['our_mission_description'] }}
                        </p>
                        <div class="mission-points">
                            @if (!empty($home_page_data['first_our_mission_title']))
                            <div class="mission-point">
                                <div class="point-number">1</div>
                                <div class="point-content">
                                    <h4 style="color: #e6e6e6; font-size: 20px; font-weight: 600; margin-bottom: 10px;">{{ $home_page_data['first_our_mission_title'] }}</h4>
                                    <p style="color: #bdbdbd; font-size: 16px; margin: 0;">{{ $home_page_data['first_our_mission_description'] }}</p>
                                </div>
                            </div>
                            @endif
                            @if (!empty($home_page_data['second_our_mission_title']))
                            <div class="mission-point">
                                <div class="point-number">2</div>
                                <div class="point-content">
                                    <h4 style="color: #e6e6e6; font-size: 20px; font-weight: 600; margin-bottom: 10px;">{{ $home_page_data['second_our_mission_title'] }}</h4>
                                    <p style="color: #bdbdbd; font-size: 16px; margin: 0;">{{ $home_page_data['second_our_mission_description'] }}</p>
                                </div>
                            </div>
                            @endif
                            @if (!empty($home_page_data['third_our_mission_title']))
                                <div class="mission-point">
                                <div class="point-number">3</div>
                                <div class="point-content">
                                    <h4 style="color: #e6e6e6; font-size: 20px; font-weight: 600; margin-bottom: 10px;">{{ $home_page_data['third_our_mission_title'] }}</h4>
                                    <p style="color: #bdbdbd; font-size: 16px; margin: 0;">{{ $home_page_data['third_our_mission_description'] }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">
                    <div class="mission-image">
                      @if (!empty($home_page_data['our_mission_image']))
                        <img src="{{ asset('/public/admin/assets/images/page/' . $home_page_data['our_mission_image']) }}"
                            class="img-fluid rounded-3" style="box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="Our Mission">
                        @else
                            <img src="{{ asset('public/admin/assets/images/images.png') }}"
                                class="img-fluid rounded-3" style="box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="Our Mission">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section py-80" style="background: #000;">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="team-title title-theme-gradient" style="font-size: 48px; font-weight: 700; margin-bottom: 20px;">
                        Meet Our <span>Team</span>
                    </h2>
                    <p class="team-subtitle" style="color: #bdbdbd; font-size: 18px; max-width: 600px; margin: 0 auto;">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                </div>
            </div>
            
            <div class="row g-4 team-grid">
                @foreach ($teams as $team)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="team-card">
                            <div class="team-image">
                                <img src="{{ asset('public/admin/assets/images/team') }}/{{ $team->image }}"
                                    class="img-fluid" alt="{{ $team->name }}">
                            </div>
                            <div class="team-content">
                                <h3 class="team-name" style="font-size: 24px; font-weight: 700; margin-bottom: 10px;">{{ $team->name }}</h3>
                                <p class="team-designation" style=" font-size: 16px; font-weight: 600; margin-bottom: 15px;">{{ $team->designation }}</p>
                                <p class="team-description" style=" font-size: 14px; line-height: 1.6; margin: 0;">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

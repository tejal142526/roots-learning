@extends('web.app-master')
@section('pagemeta')
    <title>{{ $homepage[0]->meta_title ?? 'Default Title' }}</title>
    <meta name="description" content="{{ $homepage[0]->meta_description ?? 'Default Description' }}">
    <meta name="keywords" content="{{ $homepage[0]->meta_keywords ?? '' }}">
    <meta name="focus-keyword" content="{{ $homepage[0]->focus_phrase ?? '' }}">
    <link rel="canonical" href="{{ $homepage[0]->canonical_url ?? url()->current() }}">
    <script type="application/ld+json">
        {!! $homepage[0]->schema ?? '' !!}
    </script>
   
@endsection
@section('content')
<div class="homePage">
    <section class="home-banner">
        <title>{{ $mainbanner[0]->meta_title ?? 'Default Title' }}</title>
        <meta name="description" content="{{ $mainbanner[0]->meta_description ?? 'Default Description' }}">
        <meta name="keywords" content="{{ $mainbanner[0]->meta_tags ?? '' }}">
        <meta name="focus-keyword" content="{{ $mainbanner[0]->focus_phrase ?? '' }}">
        <link rel="canonical" href="{{ $mainbanner[0]->canonical_url ?? url()->current() }}">
        <script type="application/ld+json">
            {!! $mainbanner[0]->schema ?? '' !!}
        </script>
        <!-- <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-6">
                    <div class="banner-content" data-aos="fade-right" data-aos-duration="3000" >
                        {{-- <h2 class="banner-title">Powering Resilient Organizations and Leaders</h2>
                        <p class="banner-text">Roots is a learning platform that helps changemakers in the social impact
                            space build capabilities.</p>
                        <a href="#" class="btn btn-custom">
                            Know More
                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                        </a> --}}
                    </div>
                </div>
                <div class="col-12 col-md-6" data-aos="fade-left" data-aos-duration="3000">
                    <div class="banner-img">
                        <img src="{{asset('assets/images/hm-img.png')}}" alt="" />
                    </div>
                </div>
            </div>
        <div> -->
        <div class="banner-slider " id="mainbanner">
            {{-- <div class="item" style="background-image: url('assets/images/about-us.png');">
                <div class="container">
                <div class="row postion-relative align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="banner-content" data-aos="fade-right" data-aos-duration="3000" >
                            <h2 class="banner-title">Powering Resilient Organizations and Leaders</h2>
                            <p class="banner-text">Roots is a learning platform that helps changemakers in the social impact
                                space build capabilities.</p>
                            <a href="#" class="btn btn-custom">
                                Know More
                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" data-aos="fade-left" data-aos-duration="3000">
                        <div class="banner-img">
                            <img src="{{asset('assets/images/hm-img.png')}}" alt="" />
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="item" style="background-image: url('assets/images/about-us.png');">
                <div class="container">
                <div class="row postion-relative align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="banner-content" data-aos="fade-right" data-aos-duration="3000" >
                            <h2 class="banner-title">Powering Resilient Organizations and Leaders</h2>
                            <p class="banner-text">Roots is a learning platform that helps changemakers in the social impact
                                space build capabilities.</p>
                            <a href="#" class="btn btn-custom">
                                Know More
                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" data-aos="fade-left" data-aos-duration="3000">
                        <div class="banner-img">
                            <img src="{{asset('assets/images/hm-img.png')}}" alt="" />
                        </div>
                    </div>
                </div>
                </div>
            </div> --}}
        </div>
    </section>

    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12 text-center">
                    <h2 class="title">Upcoming Events</h1>
                        <p class="sub-title">Roots understands that peers form a significant component of learning.<br> 
                            Hence, by design, the platform brings together participants from various organizations in small and large group modes to <br>
                            learn from each other and share good practices and important lessons.
                           </p>
                </div>
                <div class="col-12 col-md-12 mt-4 mt-md-5">
                    <div class="slider slider-for">
                        {{-- <div>
                            <div class="upcoming-event-wrapper row" id="upcoming-events">
                                <div class="col-md-6 px-0">
                                    <div class="upcoming-img">
                                        <img src="{{asset('assets/images/workshop.png')}}" alt="" class="w-100" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="content">
                                        <h4 class="title-3">Workshop : Me and My Time</h4>
                                        <p class="date">October 23</p>
                                        <p class="reg-text">Registration is Open</p>
                                        <p class="text mb-4">Are you feeling overwhelmed by endless meetings, distractions,
                                            and a day that seems to slip
                                            away too quickly? This program will help you regain control of your time and
                                            focus on what
                                            truly matters.</p>
                                        <a href="#" class="btn btn-custom">
                                            Know More
                                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2"
                                                alt="" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="upcoming-event-wrapper row">
                                <div class="col-md-6 px-0">
                                    <div class="upcoming-img">
                                        <img src="{{asset('assets/images/ai-image.png')}}" alt="" class="w-100" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="content">
                                        <h4 class="title-3">Workshop : AI work for you</h4>
                                        <p class="date">October 23</p>
                                        <p class="reg-text">Registration is Open</p>
                                        <p class="text mb-4">Are you feeling overwhelmed by endless meetings, distractions,
                                            and a day that seems to slip
                                            away too quickly? This program will help you regain control of your time and
                                            focus on what
                                            truly matters.</p>
                                        <a href="#" class="btn btn-custom">
                                            Know More
                                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2"
                                                alt="" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    <div class="slider slider-nav">
                        {{-- <div class="slider-nav-content" style="background-image: url('assets/images/workshop.png')">
                            <p>Workshop: Me and My Time</p>
                        </div>
                        <div class="slider-nav-content" style="background-image: url('assets/images/ai-image.png')">
                            <p>Workshop : Let AI Work for You</p>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div>
    </section>

    <section class="work-shop-section">
        <title>{{ $Hpbanner[0]->meta_title ?? 'Default Title' }}</title>
        <meta name="description" content="{{ $Hpbanner[0]->meta_description ?? 'Default Description' }}">
        <meta name="keywords" content="{{ $Hpbanner[0]->meta_keywords ?? '' }}">
        <meta name="focus-keyword" content="{{ $Hpbanner[0]->focus_phrase ?? '' }}">
        <link rel="canonical" href="{{ $Hpbanner[0]->canonical_url ?? url()->current() }}">
        <script type="application/ld+json">
            {!! $Hpbanner[0]->schema ?? '' !!}
        </script>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="workshop-slider">
                        {{-- <div class="item">
                            <h3>Capacity building support for senior leaders, mid-level managers, field staff and community
                                changemakers</h3>
                            <img src="{{asset('assets/images/works-img.png')}}" alt="" />
                        </div>
                        <div class="item">
                            <h3>Workshops, peer sharing-learning, expert talks, panel discussions, specialized guidance and a vibrant Resource Hub</h3>
                            <img src="{{asset('assets/images/works-img-1.jpg')}}" alt="" />
                        </div> --}}
                    </div>
                </div>
            </div>
        <div>
    </section>

    <section class="bg-white browse-resource-section">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-6">
                    <h2 class="title">Browse the <br> Resource Hub</h1>
                        <p class="sub-title mb-4">The Phicus Resource Hub is your go-to place for self-paced skill building!​Find a variety of resources which will help you build personal and professional skills and progress towards your own goals!</p>
                </div>
                <div class="col-12 col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="flip-card" tabIndex="0">
                                <a href="https://www.phicus.org/resource-hub-ecosystem-management">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front">
                                            <span>
                                                <img src="{{asset('assets/images/icons/ecosystem.svg')}}" alt="" />
                                            </span>
                                            <h3>Ecosystem</h3>
                                        </div>
                                        <div class="flip-card-back">
                                            <span>
                                                <img src="{{asset('assets/images/icons/arrow-right.svg')}}" alt="" />
                                            </span>
                                            <h3>Ecosystem</h3>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="flip-card" tabIndex="0">
                                <a href="https://www.phicus.org/resource-hub-institution-building">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front">
                                            <span>
                                                <img src="{{asset('assets/images/icons/institutional.svg')}}" alt="" />
                                            </span>
                                            <h3>Institutional</h3>
                                        </div>
                                        <div class="flip-card-back">
                                            <span>
                                                <img src="{{asset('assets/images/icons/arrow-right.svg')}}" alt="" />
                                            </span>
                                            <h3>Institutional</h3>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="flip-card" tabIndex="0">
                                <a href="https://www.phicus.org/resource-hub-team-management">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front">
                                            <span>
                                                <img src="{{asset('assets/images/icons/team.svg')}}" alt="" />
                                            </span>
                                            <h3>Team</h3>
                                        </div>
                                        <div class="flip-card-back">
                                            <span>
                                                <img src="{{asset('assets/images/icons/arrow-right.svg')}}" alt="" />
                                            </span>
                                            <h3>Team</h3>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="flip-card" tabIndex="0">
                                <a href="https://www.phicus.org/resource-hub-personal-mastery">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front">
                                            <span>
                                                <img src="{{asset('assets/images/icons/personal.svg')}}" alt="" />
                                            </span>
                                            <h3>Personal</h3>
                                        </div>
                                        <div class="flip-card-back">
                                            <span>
                                                <img src="{{asset('assets/images/icons/arrow-right.svg')}}" alt="" />
                                            </span>
                                            <h3>Personal</h3>
                                        </div>
                                    </div>  
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-dark-orange">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="about-roots-img">
                        <img src="{{asset('assets/images/about-roots.png')}}" alt="" />
                        <div class="about-roots-content">
                            <span><img src="{{asset('assets/images/icons/events-hosted.svg')}}" alt="" /></span>
                            <div>
                                <h4>20+</h4>
                                <p>Events Hosted</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mt-md-0 mt-4">
                    <h2 class="title">About Roots</h1>
                        <ul class="about-roots-list">
                            <li>Online Learning <br> Event Calendar</li>
                            <li>Role-Based <br> Learning Journey</li>
                            <li>Phicus <br>Resource Hub</li>
                        </ul>
                        <p class="sub-title mb-4">Roots is a Capacity Building Platform for Social Impact Organizations in
                            South and South East Asia. Roots focuses on augmenting the resilience of Civil Society
                            Organizations (CSOs), Community Organizations (COs) and Social Enterprises (SEs) through a suite
                            of capacity building solutions for senior leaders, mid-level managers, young leaders, field
                            staff and volunteers within these organizations. Roots also supports Change Makers in
                            Communities through resilience building capacity solutions.  Roots is designed and hosted by
                            Phicus Social Solutions, funded by the David and Lucile Packard Foundation and supported by the
                            Public Health Institute.</p>
                        <a href="{{route('about_us')}}" class="btn btn-custom">
                            Know More
                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                        </a>
                </div>

            </div>
        </div>
    </section>

    <section class="power-behind-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-12 mb-md-4 col-lg-4">
                    <h2 class="title">The Power Behind Roots</h1>
                        <p class="sub-title mb-4">Roots has three main channels to build capacity.</p>
                        <a href="{{route('about_us')}}#behindRoots" class="btn btn-custom">
                            Know More
                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                        </a>
                </div>
                <div class="col-12 col-md-12 col-lg-8">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="roots-item">
                                <img src="{{asset('assets/images/phicus.png')}}" alt="" />
                                <div class="content">
                                    <p>Phicus Social <br> Solutions</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="roots-item">
                                <img src="{{asset('assets/images/thedavid.png')}}" alt="" />
                                <div class="content">
                                    <p>The David and Lucile Packard Foundation</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="roots-item">
                                <img src="{{asset('assets/images/public.png')}}" alt="" />
                                <div class="content">
                                    <p>Public Health <br> Institute</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="self-assessment-section">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <div class="self-assessment-content">
                        <h2 class="title">Self Assessment <br> Tools </h2>
                        <ul class="assessment-list" id = "assessment_list">
                            {{-- <li>
                                <a href="javascript:void(0)">
                                    <span><img src="{{asset('assets/images/icons/senior-leader.svg')}}" alt="" /></span>
                                    Senior Leader <br>
                                    Self Assessment
                                    <img src="{{asset('assets/images/icons/angle-right-black.svg')}}" class="right-arrow-icon" alt="" />
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)">
                                    <span><img src="{{asset('assets/images/icons/mid-level.svg')}}" alt="" /></span>
                                    Mid-Level Manager <br>
                                    Self Assessment
                                    <img src="{{asset('assets/images/icons/angle-right-black.svg')}}" class="right-arrow-icon" alt="" />
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)">
                                    <span><img src="{{asset('assets/images/icons/field-staff.svg')}}" alt="" /></span>
                                    Field Staff <Br>
                                    Self Assessment
                                    <img src="{{asset('assets/images/icons/angle-right-black.svg')}}" class="right-arrow-icon" alt="" />
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="assessment-img">
                        <img src="{{asset('assets/images/self-assessment.png')}}" alt="" />
                    </div>
                </div>
            </div>
    </section>


</div>

<div class="modal fade page-open-popup" id="indexModal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close-modal" data-bs-dismiss="modal">
            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='#fff'><path d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/></svg>
          </button>
        </div>
        <div class="modal-body">
            @if(isset($url) && $url->url)
            <a href="{{ $url->url }}" target="_blank">
                <img src="{{ asset('assets/images/pop-up.jpg') }}" alt="rootlearning" />
            </a>
            @else
                <img src="{{ asset('assets/images/pop-up.jpg') }}" alt="rootlearning" />
            @endif
        </div>
      </div>
    </div>
  </div>
@endsection
@section('pagejsinner')

<script>
// $('.workshop-slider').slick({
//     dots: false,
//     infinite: true,
//     autoplay: true,
//     speed: 300,
//     slidesToShow: 1,
//     adaptiveHeight: true
// });

// $('.banner-slider').slick({
//     dots: false,
//     infinite: true,
//     autoplay: true,
//     speed: 300,
//     slidesToShow: 1,
//     adaptiveHeight: true,
//     arrows: false
// });

$('.slider-for').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    fade: true,
    asNavFor: '.slider-nav'
});
$('.slider-nav').slick({
    slidesToShow: 2,
    slidesToScroll: 1,
    asNavFor: '.slider-for',
    dots: false,
    arrows: false,
    focusOnSelect: true
});

$('a[data-slide]').click(function(e) {
    e.preventDefault();
    var slideno = $(this).data('slide');
    $('.slider-nav').slick('slickGoTo', slideno - 1);
});
$(document).ready(function () {
    // $('#indexModal').modal('show');
    if (!sessionStorage.getItem('modalShown')) {
            $('#indexModal').modal('show');
            //  flag in session storage
            sessionStorage.setItem('modalShown', 'true');
        }
        $('#indexModal').on('hidden.bs.modal', function () {
            window.location.href = '/';
        });
});
$(document).ready(function() {
    $('.workshop-slider').slick({
        dots: false,  // Disable dots here
        infinite: true,
        autoplay: true,
        speed: 300,
        slidesToShow: 1,
        adaptiveHeight: true
    });

    // for Banner
        $.ajax({
            url: APP_URL +'api/v1/fetchbanner',
            method: 'GET',
            headers: {
                'Access-Control-Allow-Origin': '*', 
                'Authorization': 'Bearer YOUR_TOKEN_HERE',  
                'X-Requested-With': 'XMLHttpRequest'   
            },
            success: function(data) {
                let sliderContent = '';
                // data.forEach(function(item) {
                //     let imageUrl = item.image_url;
                   
                //     sliderContent += `
                //         <div class="item">
                //             <h3>${item.title}</h3>
                //             <img src="${imageUrl}" alt="${item.seo_alt_text}" title="${item.seo_image_title}" name="${item.seo_image_name}" />
                //         </div>`;
                // });
                
                if (data.length === 0) {
                    sliderContent = `
                        <div class="item">
                                        <h3>Capacity building support for senior leaders, mid-level managers, field staff and community
                                            changemakers</h3>
                                        <img src="{{asset('assets/images/works-img.png')}}" alt="" />
                                    </div>
                                    <div class="item">
                                        <h3>Workshops, peer sharing-learning, expert talks, panel discussions, specialized guidance and a vibrant Resource Hub</h3>
                                        <img src="{{asset('assets/images/works-img-1.jpg')}}" alt="" />
                                    </div>
                        `;
                } else {
                    data.forEach(function(item) {
                        let imageUrl = item.image_url;
                        sliderContent += `
                            <div class="item">
                                <h3>${item.title}</h3>
                                <img src="${imageUrl}" alt="${item.seo_alt_text}" title="${item.seo_image_title}" name="${item.seo_image_name}" />
                            </div>`;
                    });
                }
                
                
                $('.workshop-slider').html(sliderContent);
                if ($('.workshop-slider').hasClass('slick-initialized')) {
                    $('.workshop-slider').slick('unslick');
                }
                $('.workshop-slider').slick({
                dots: false,
                infinite: true,
                autoplay: true,
                speed: 300,
                slidesToShow: 1,
                adaptiveHeight: true
            });
    
            },
            error: function(error) {
                console.error('Error fetching banners:', error);
            }
        });

        // for main banner
        $.ajax({
            url: APP_URL + 'api/v1/fetchmainbanner',
            method: 'GET',
            success: function (response) {
                if (response.length > 0) {
                    let bannerHTML = '';

                    response.forEach(function (banner) {
                        const bannerBackground = `url('${banner.image_url}')`;
                        const description = banner.article_contents.length > 0 
                            ? banner.article_contents[0].description 
                            : 'No description available';
                        const videoURL = banner.video_url || '#';
                        const seo_alt_text = banner.seo_alt_text || '#';
                        const seo_image_name = banner.seo_image_name || '#';
                        const seo_image_title = banner.seo_image_title || '#';

                        bannerHTML += `
                            <div class="item" style="background-image: ${bannerBackground}; alt="${seo_alt_text}" title="${seo_image_title}" name="${seo_image_name}">
                                <div class="container">
                                    <div class="row postion-relative align-items-center">
                                        <div class="col-12 col-md-6">
                                            <div class="banner-content" data-aos="fade-right" data-aos-duration="3000">
                                                <h2 class="banner-title">${banner.title}</h2>
                                                <p class="banner-text">${description}</p>
                                                <a href="${videoURL}" class="btn btn-custom" target="_blank">
                                                    Know More
                                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6" data-aos="fade-left" data-aos-duration="3000">
                                            <div class="banner-img">
                                                <img src="{{asset('assets/images/hm-img.png')}}" alt="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    $('#mainbanner').html(bannerHTML);
                    if ($('#mainbanner').hasClass('slick-initialized')) {
                        $('#mainbanner').slick('unslick');
                        }
                    $('.banner-slider').slick({
                        dots: false,
                        infinite: true,
                        autoplay: true,
                        speed: 300,
                        slidesToShow: 1,
                        adaptiveHeight: true,
                        arrows: false
                    });
                } else {
                    $('#mainbanner').html('<p>No banners available at the moment.</p>');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching banner data:', error);
                $('#mainbanner').html('<p>Failed to load banner content. Please try again later.</p>');
            }
        });

        // for Upcoming Events
        $.ajax({
                url: APP_URL +'api/v1/fetchEventsData', 
                method: 'GET',
                success: function (response) {
                    if (response && response.length > 0) {
                    let sliderHTML = '';
                    let sliderNavHTML = '';


                    response.forEach(function (event, index) {
                        const description = event.article_contents[0].description || 'No description available';
                        const formattedDate = event.formatted_start_date || 'Date not available';
                        const imageURL = event.image_url || '';

                        sliderHTML += `
                            <div>
                                <div class="upcoming-event-wrapper row">
                                    <div class="col-md-6 px-0">
                                        <div class="upcoming-img">
                                            <img src="${imageURL}" alt="${event.title}" class="w-100" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="content">
                                            <h4 class="title-3">${event.title}</h4>
                                            <p class="date">${formattedDate}</p>
                                            <p class="reg-text">Registration is Open</p>
                                            <p class="text mb-4">${description}</p>
                                            <a href="" class="btn btn-custom" id="btn-custom-${event.id}" data-event-id="${event.id}">
                                                Know More
                                                <img src="assets/images/icons/angle-right.svg" class="ms-2" alt="" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        if (index < 2) {
                            sliderNavHTML += `
                                <div class="slider-nav-content" style="background-image: url('${imageURL}')">
                                    <p>${event.title}</p>
                                </div>
                            `;
                        }
                    });

                    $('.slider-for').html(sliderHTML);
                    $('.slider-nav').html(sliderNavHTML);

                    $('.slider-for').slick('refresh');
                    $('.slider-nav').slick('refresh');
                    } else {
                        $('.slider-for').html('<p>No upcoming events available at the moment.</p>');
                        $('.slider-nav').html('<p>No navigation items available.</p>');
                    }
                },
                error: function () {
                    $('.slider-for').html('<p>Failed to load events. Please try again later.</p>');
                    $('.slider-nav').html('<p>Failed to load navigation items.</p>');
                }
        });

        // For assestment Form 
        $.ajax({
          url: APP_URL +'api/v1/SelfAssessmentListing',  
            type: 'GET',
            success: function(response) {
                if (response && response.length > 0) {
                    var assessmentListHtml = '';

                    $.each(response, function(index, assessment) {
                        assessmentListHtml += `
                            <li>
                                <a href="javascript:void(0)" class="assessment-link" data-id="${assessment.id}">
                                    <span><img src="{{asset('assets/images/icons/senior-leader.svg')}}" alt="" /></span>
                                    ${assessment.name} <br>
                                    Self Assessment
                                    <img src="{{asset('assets/images/icons/angle-right-black.svg')}}" class="right-arrow-icon" alt="" />
                                </a>
                            </li>
                        `;
                    });

                    $('#assessment_list').html(assessmentListHtml);
                }
            },
            error: function() {
                alert('Failed to load assessments');
            }
        });

    $(document).on('click', '.assessment-link', function() {
        var assessmentId = $(this).data('id');  

        var routeUrl = '{{ route("senior_self_assessment") }}' + '?id=' + assessmentId;

        // Redirect to the generated URL
        window.location.href = routeUrl;
    }); 
});


$(document).on('click', '[id^=btn-custom-]', function(e) {
    e.preventDefault();

    var eventId = $(this).data('event-id');  

    $.ajax({
        url:  APP_URL +'api/v1/SpecficEvents',
        method: 'POST',
        data: { id: eventId }, 
        success: function(response) {
            if (response) {
                window.location.href = '/learning-details?id=' + eventId;
            }
        },
        error: function() {
            alert('Failed to fetch event data. Please try again.');
        }
    });
});
</script>
@endsection
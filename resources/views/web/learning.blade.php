@extends('web.app-master')
@section('pagemeta')
    <title>{{ $learning[0]->meta_title ?? 'Default Title' }}</title>
    <meta name="description" content="{{ $learning[0]->meta_description ?? 'Default Description' }}">
    <meta name="keywords" content="{{ $learning[0]->meta_keywords ?? '' }}">
    <meta name="focus-keyword" content="{{ $learning[0]->focus_phrase ?? '' }}">
    <link rel="canonical" href="{{ $learning[0]->canonical_url ?? url()->current() }}">
    <script type="application/ld+json">
        {!! $learning[0]->schema ?? '' !!}
    </script>
@endsection
@section('content')
<div class="learningPage">

    <section class="page-home-banner" id="learningimage" style="background-image: url('assets/images/about-us.png');"alt="" title="" name="">
        <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-12">
                    <div class="banner-content">
                        <h2 class="page-title" id= "title">Upcoming Events</h2>
                    </div>
                </div>
            </div>
        <div>
    </section>

    <section class="bg-white py-0">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12" id = "event_details">
                    <div class="post-card-event card-2">
                        <div class="post-card-image">
                            <img src="{{asset('assets/images/ai.png')}}" alt="" />
                        </div>
                        <div class="post-card-content">
                            <div class="inner-content">
                                <div>
                                    <h5>Your AI Advantage: Dive In, Create More, Stress Less!</h5>
                                    <span><strong>Thu, Nov 14, 3:00 PM - 5:00 PM GMT+5:30  &nbsp; |  &nbsp; </strong> Zoom Meeting</span>
                                    <p>Decode the World of Artificial Intelligence in this hands-on, interactive workshop led by Shabbir Haider (Founder, Futurelab Studios). From creative applications to analytical tools, discover how AI is revolutionizing the way we work, think, and create.</p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a href="" class="btn btn-view-details me-2">
                                        Register
                                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                    </a>
                                    <a href="#" class="btn btn-custom ms-2">
                                        Nominate
                                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="post-card-event card-2">
                        <div class="post-card-image">
                            <img src="{{asset('assets/images/climate.png')}}" alt="" />
                        </div>
                        <div class="post-card-content">
                            <div class="inner-content">
                                <div>
                                    <h5>Climate Change: A Humanitarian Crisis</h5>
                                    <span><strong>Thu, Nov 14, 3:00 PM - 5:00 PM GMT+5:30  &nbsp; |  &nbsp; </strong> Zoom Meeting</span>
                                    <p>In this session, we will learn about Net-Zero pathways, Climate Change Adaptation and Mitigation programs and the role of each individual, institution and organisation, in saving our home planet. Sign up to start taking affirmative Climate Action.</p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a href="" class="btn btn-view-details me-2">
                                        Register
                                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                    </a>
                                    <a href="#" class="btn btn-custom ms-2">
                                        Nominate
                                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-4 text-center">
                    <h2 class="title">Past Events</h1>
                </div>
                <div class="col-12">
                    <div class="row" id="past-event">
                        <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="col-12 col-md-6 mb-4 card-top">
                            <div class="post-card-event">
                                <div class="post-card-image">
                                    <img src="{{asset('assets/images/disruptivo.png')}}" alt="" />
                                </div>
                                <div class="post-card-content">
                                    <div class="inner-content">
                                        <div>
                                            <span>Thu, Sep 26 | Zoom Meeting</span>
                                            <p>In Conversation: What Keeps a 20 Year Old 200+ Member Network Together</p>
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-view-details btn-sm">
                                            View  Details
                                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="col-12 text-center mt-4 md-mt-5">
                    <a href="javascript:void(0)" class="btn btn-custom mx-auto" id="loadMore" tabindex="0">
                    Load More
                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="work-shop-section bg-white pt-0">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="workshop-slider quotes-slider">
                        <div class="item">
                            <div class="quotes-content">
                                <h4 class="author-quotes">“Education is the kindling of a flame, not the filling of a vessel.”</h4>
                                <h5 class="author-name">-Socrates</h5>
                            </div>
                            <img src="{{asset('assets/images/socrates.png')}}" alt="" />
                        </div>

                        <div class="item">
                            <div class="quotes-content">
                                <h4 class="author-quotes">“Education is the kindling of a flame, not the filling of a vessel.”</h4>
                                <h5 class="author-name">-Socrates</h5>
                            </div>
                            <img src="{{asset('assets/images/socrates.png')}}" alt="" />
                        </div>

                        <div class="item">
                            <div class="quotes-content">
                                <h4 class="author-quotes">“Education is the kindling of a flame, not the filling of a vessel.”</h4>
                                <h5 class="author-name">-Socrates</h5>
                            </div>
                            <img src="{{asset('assets/images/socrates.png')}}" alt="" />
                        </div>
                    </div>
                    
                </div>
            </div>
        <div>
    </section>

    <section class="bg-dark-orange">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-12 text-center">
                    <h2 class="title">Making the Most of Roots</h1>
                    <p class="sub-title mb-4 dark-clr">Roots is a Learning Platform created for YOU.</p>
                    <p class="sub-title mb-4 dark-clr">It has been crafted to cover a range of skills which people at various levels within impact organizations require.  We have also created multiple pathways to access this learning ranging from live workshops and sessions to self-paced content on the Phicus Resource Hub.</p>
                    <p class="sub-title mb-4 dark-clr">We propose a simple approach to help you get started on your Roots journey.</p>
                </div>
                <div class="col-12 col-md-12 mt-4">
                    <div class="row">
                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/reflect-2.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Reflect</h3>
                                    <p>Start by mapping your own skill levels through a simple self assessment, using the tools below. The idea is to create the space for some introspection around one’s own strengths and opportunities for strengthening.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/prioritize-2.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Prioritize</h3>
                                    <p>Pick 2 – 3 skills you would like to work on over the next 6 – 12 months.  Remember – these don’t necessarily have to be areas of improvement! Oftentimes, you may also choose to further strengthen a skill you are already good at or even one you are just curious about!</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/upskill-2.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Upskill</h3>
                                    <p>Please visit this website regularly to learn about upcoming interactive Roots events.  Do also visit the Phicus Resource Hub to access a host of self-paced learning resources.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="self-assessment-section bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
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
                <div class="col-12 col-md-6">
                    <div class="assessment-img">
                        <img src="{{asset('assets/images/self-assessment.png')}}" alt="" />
                    </div>
                </div>
            </div>
            <div>
    </section>
    
</div>

@endsection
@section('pagejsinner')

<script>
    $(document).ready(function () {
//   let visibleCards = 4; // Number of cards to show initially
//   const increment = 4; // Number of cards to show on each click

//     // Show the initial set of cards
//     $(".card-top").slice(0, visibleCards).show();

//     // Click event for the "Load More" button
//     $("#loadMore").click(function () {
//         visibleCards += increment;
//         $(".card-top").slice(0, visibleCards).slideDown();

//         // Hide the button if all cards are shown
//         if (visibleCards >= $(".card-top").length) {
//         $(this).hide();
//         }
//     });
    });
    $('.workshop-slider').slick({
        dots: false,
        infinite: true,
        autoplay: true,
        speed: 300,
        slidesToShow: 1,
        adaptiveHeight: true
    });
    $(document).ready(function () {
       
        function fetchEventDetails() {
            $.ajax({
                url: APP_URL + 'api/v1/fetchEventsData', 
                type: 'GET',
                success: function (response) {
                    
                    if (response && Array.isArray(response)) {
                        let eventDetailsHTML = '';

                        // response.forEach(event => {

                            $.each(response, function(index, event) {
                            eventDetailsHTML += `
                                <div class="post-card-event card-2" id="event-card-${event.id}">
                                    <div class="post-card-image">
                                        <img src="${event.image_url }" alt="${event.seo_alt_text}" title="${event.seo_image_title}" name="${event.seo_image_name}"/>
                                    </div>
                                    <div class="post-card-content">
                                        <div class="inner-content">
                                            <div>
                                                <h5>${event.title || 'Event Title'}</h5>
                                                <span><strong>${event.formatted_start_date_day || 'Event Date'} &nbsp; |  &nbsp; </strong> Zoom Meeting</span>
                                                <p>${event.article_contents[0].description || 'Event Description'}</p>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="" id="registerBtn-${event.id}" class="btn btn-view-details me-2">
                                                    Register
                                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                                </a>
                                                <a href="" id="nominateBtn-${event.id}" class="btn btn-custom ms-2">
                                                    Nominate
                                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });

                        $('#event_details').html(eventDetailsHTML);
                    } else {
                        $('#event_details').html('<p>No event details available.</p>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching event details:', error);
                    $('#event_details').html('<p>Failed to load event details. Please try again later.</p>');
                }
            });
        }   

        fetchEventDetails();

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
        
    $(document).on('click', '[id^="event-card-"]', function() {
        var eventId = $(this).attr('id').split('event-card-')[1];  

        $(`#registerBtn-${eventId}`).attr('href', 'register-form?id=' + eventId);  
        $(`#nominateBtn-${eventId}`).attr('href', 'nomination-form?id=' + eventId);

        $.ajax({
            url: APP_URL + 'api/v1/SpecficEvents',
            method: 'POST',
            data: { id: eventId },
            success: function(response) {
                if (response) {
                    window.location.href = '/learning-details?id=' + eventId;  
                } else {
                    alert('Event not found.');
                }
            },
            error: function() {
                alert('Failed to fetch event data. Please try again.');
            }
        });
    });

    let visibleCards = 4;
    const increment = 4;
    function fetchPastEvents() {
        $.ajax({
            url: APP_URL + 'api/v1/pastevents', 
            type: 'GET', 
            success: function(response) {
                if (response && response.length > 0) {
                    var eventsContainer = $('#past-event');
                    eventsContainer.empty();  

                    
                    $.each(response, function(index, event) {
                        // var eventCard = $('<div>', { class: 'col-12 col-md-6 mb-4' });
                            let eventCard = $('<div>', {
                            class: 'col-12 col-md-6 mb-4 card-top',
                            style: 'display: none;' // Hide initially
                        });
                        eventCard.html(`
                        <div class="post-card-event">
                            <div class="post-card-image">
                                <img src="${event.image_url ? event.image_url : '{{asset('assets/images/disruptivo.png')}}' }" alt="${event.seo_alt_text}" title="${event.seo_image_title}" name="${event.seo_image_name}"/>
                            </div>
                            <div class="post-card-content">
                                <div class="inner-content">
                                    <div>
                                        <span>${event.formatted_end_date_day} | Zoom Meeting</span>
                                        <p>${event.title}</p>
                                    </div>
                                    <div>
                                    <a href="#" id="data-${event.id}" class="btn btn-view-details btn-sm" data-event-id="${event.id}">
                                            View Details
                                            <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            </div>
                        `);

                        eventsContainer.append(eventCard);
                    });
                        // $(".card-top").slice(0, 4).slideDown();
                        $(".card-top").slice(0, visibleCards).slideDown();

                        if (response.length > visibleCards) {
                            $("#loadMore").show();
                        } else {
                            $("#loadMore").hide();
                        }
                    } else {
                        $('#past-event').append('<p>No events available</p>');
                        $("#loadMore").hide();
                    }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching events:', error);
                $('#past-event').append('<p>Error fetching events. Please try again later.</p>');
                $("#loadMore").hide();
            }
        });
    }
        $("#loadMore").click(function () {
        visibleCards += increment;
        $(".card-top").slice(0, visibleCards).slideDown();

        // Hide the button if all cards are shown
        if (visibleCards >= $(".card-top").length) {
            $(this).hide();
        }
    });
    fetchPastEvents();

});
$(document).on('click', '[id^="data-"]', function (e) {
    e.preventDefault(); 
  
    const eventId = $(this).attr('id').split('data-')[1]; 

    $.ajax({
        url: APP_URL + 'api/v1/SpecficEvents',
        method: 'POST',
        data: { id: eventId },
        success: function (response) {
            if (response) {
                window.location.href = '/learning-details?id=' + eventId;
            } else {
                alert('Event not found.');
            }
        },
        error: function () {
            alert('Failed to fetch event data. Please try again.');
        }
    });
});

$(document).ready(function() {
        $.ajax({
            url:  APP_URL +'api/v1/FetchLearningData',  
            method: 'GET',
            success: function(response) {
                if (response && response.length > 0) {
                    var learning = response[0];  

                    $('#title').text(learning.title);

                    $('#learningimage')
                    .css('background-image', `url(${learning.image_url})`)
                    .attr('alt', learning.seo_alt_text || 'Default Alt Text')  
                    .attr('title', learning.seo_image_title || 'Default Title')  
                    .attr('name', learning.seo_image_name || 'Default Image Name'); 
 

                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching About Us data: ", error);
            }
        });
    });



</script>
@endsection
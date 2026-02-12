@extends('web.app-master')
 @section('pagemeta')
    <title>{{ $event_data[0]->meta_title ?? 'Default Title' }}</title>
    <meta name="description" content="{{ $event_data[0]->meta_description ?? 'Default Description' }}">
    <meta name="keywords" content="{{ $event_data[0]->meta_tags ?? '' }}">
    <meta name="focus-keyword" content="{{ $event_data[0]->focus_phrase ?? '' }}">
    <link rel="canonical" href="{{ $event_data[0]->canonical_url ?? url()->current() }}">
    <script type="application/ld+json">
        {!! $event_data[0]->schema ?? '' !!}
    </script>
@endsection
@section('content')

<div class="learningPage">
    <section class="event-details-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-7 order-2 order-lg-1">
                    <div class="details-content">
                        <h1 class="title"  id="eventTitle">Your AI Advantage: Dive In, Create More, Stress Less!</h1>
                        <div>
                            <h4>Time and Location</h4>
                            <span><strong id="eventDate">Thu, Nov 14, 3:00 PM – 5:00 PM GMT+5:30 &nbsp; | &nbsp; </strong> &nbsp; | &nbsp;Zoom Meeting</span>
                            <p id="eventDescription">Decode the World of Artificial Intelligence in this hands-on, interactive workshop led by Shabbir Haider (Founder, Futurelab Studios). From creative applications to analytical tools, discover how AI is revolutionizing the way we work, think, and create.</p>
                        </div>
                        {{-- <div>
                            <h4 class="mb-4">About the event</h4>
                            <span><strong>Thu, Nov 14, 3:00 PM – 5:00 PM GMT+5:30 &nbsp; | &nbsp; </strong>Zoom Meeting</span>
                            <p>To provide participants with a comprehensive, practical understanding of generative AI tools and their applications in professional settings, enabling them to leverage AI effectively for enhanced productivity, creativity, and decision-making.</p>
                        </div> --}}

                        <div>
                            <h4 class="mb-3">About the event</h4>
                            {{-- <h6 class="mb-0" >Session Objective:</h6> --}}
                            <p class="mt-0" id="eventAbout">To provide participants with a comprehensive, practical understanding of generative AI tools and their applications in professional settings, enabling them to leverage AI effectively for enhanced productivity, creativity, and decision-making.</p>
                        </div>

                        {{-- <div>
                            <h6 class="mb-0">Session Outcome:</h6>
                            <p class="my-1" id = "sessionoutcome">By the end of this workshop, participates will be able to:</p>
                            <ul>
                                <li>Understand the fundamental concepts and capabilities of generative AI.</li>
                                <li>Navigate and utilize AI tools for content creation, data analysis, and research.</li>
                                <li>Apply AI-powered solutions to enhance critical tanking and problem-solving.</li>
                                <li>Develop strategies for incorporating AI into their daily professional workflows.</li>
                                <li>Identify opportunities and potential challenge in the AI landscape.</li>
                                <li>Make informed decision about AI adoption in their specific contexts...</li>
                            </ul>
                        </div>
                        <div>
                        <div class="d-flex mb-1 mt-4">
                            <span class="">Facilitator:</span>
                                <span id="author"></span>
                        </div>
                            <span >Facilitator:</span> <span id="authorName">Shabbir Haider</span>
                            <p class="mb-4 mt-0"  id="faldesc">Shabbir Haider is a management professional and technology transformation expert with over 12 years of experience working with India's leading brands including Amul, Wipro, Quantum, PepsiCo, and Mondelez. As a facilitator, he combines his extensive industry experience with a passion for emerging technologies and educational innovation.</p>
                            <p class="mb-4">His passion for leveraging Emerging Technologies and Education as a tool for organizational and social ​transformation inspired him to build FutureLab Studios. Shabbir is an alumnus of Jadavpur University, Kolkata and the Institute of Rural Management, Anand (IRMA)</p>
                        </div> --}}
                    </div>
                    <div class="d-flex align-items-center bg-white py-3 justify-content-between w-100 flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <a href=""  id="registerBtn" class="btn btn-view-details me-2">
                                Register
                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                            </a>
                            <a href="#" id="nominateBtn" class="btn btn-custom ms-2">
                                Nominate
                                <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="">
                            </a>
                        </div>
                        <div class="share-wrap">
                            <a href="javascript:void(0)" class="share-link">
                                <img src="{{asset('assets/images/icons/share.svg')}}" alt="">
                            </a>
                            <ul class="share-link-list">
                                <li><a href=""><img src="{{asset('assets/images/icons/share-facebook.svg')}}" alt=""></a></li>
                                <li><a href=""><img src="{{asset('assets/images/icons//share-x.svg')}}" alt=""></a></li>
                                <li><a href=""><img src="{{asset('assets/images/icons/share-linkdin.svg')}}" alt=""></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-5 order-1 order-lg-2">
                    <div class="event-details-image">
                        <img id="eventImage" alt="" title="" name=""  />
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4 text-center">
                <h2 class="title">Upcoming Events</h1>
            </div>
            <div class="col-12">
                <div class="row"id="events-container" >
                    {{-- <div class="col-12 col-md-6 mb-4" >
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

                        {{-- <div class="col-12 col-md-6 mb-4">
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

                        {{-- <div class="col-12 col-md-6 mb-4">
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

                    {{-- <div class="col-12 col-md-6 mb-4">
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
            <div class="col-12 text-center mt-4 md- mt-5">
                <a href="#" class="btn btn-custom mx-auto"  id="loadMore" tabindex="0">
                Load More
                    <img src="http://127.0.0.1:8000/assets/images/icons/angle-right.svg" class="ms-2" alt="">
                </a>
            </div>
        </div>
    </div>
</section>

</div>
@endsection
@section('pagejsinner')

<script>
   
    var urlParams = new URLSearchParams(window.location.search);
    var eventId = urlParams.get('id');
    const baseURL = 'http://13.203.76.115';
    // for event details 
    if (eventId) {

        $.ajax({
            url: APP_URL + 'api/v1/SpecficEvents',  
            method: 'POST',
            headers: {
                'Accept': 'application/json',
            }, 
            data: JSON.stringify({
            id: eventId  
        }),
            success: function(response) {
                if (response && response.length > 0) {
                    var eventData = response[0];  
                  
                
                    $('#eventTitle').text(eventData.title);
                    $('#eventDate').text(eventData.formatted_time_location);
                    $('#eventDescription').text(eventData.description || 'No description available');
                    $('#eventAbout').html(eventData.about_us || 'No additional details available');
                 
                    // $('#eventImage').attr('src', eventData.image_url);
                    $('#eventImage')
                        .attr('src', eventData.image_url) 
                        .attr('alt', eventData.seo_alt_text || 'Default Alt Text') 
                        .attr('title', eventData.seo_image_title || 'Default Title') 
                        .attr('name', eventData.seo_image_name || 'Default Image Name'); 


                    // $('#registerBtn').attr('href', 'register-form?id=' + eventId);  
                    // $('#nominateBtn').attr('href', 'nomination-form?id=' + eventId);
                    
                    var currentDate = new Date();
                    var eventEndDate = new Date(eventData.end_date);

                    if (eventEndDate <= currentDate) {
                        // If event has ended, hide the buttons
                        $('#registerBtn').hide();
                        $('#nominateBtn').hide();
                    } else {
                     
                        $('#registerBtn').attr('href', 'register-form?id=' + eventId).show();
                        $('#nominateBtn').attr('href', 'nomination-form?id=' + eventId).show();
                    }

                      // Update the meta tags dynamically
                    // $('meta[property="og:title"]').attr('content-id', eventData.title);
                    // $('meta[property="og:description"]').attr('content-id', eventData.description || 'Event Details');
                    // $('meta[property="og:image"]').attr('content-id', eventData.image_url || 'default-image.jpg');
                    // $('meta[property="og:type"]').attr('content-id', 'website');

                    var shareUrl = encodeURIComponent (baseURL +'/learning-details?id=' + eventId ) ;
                    var shareText = encodeURIComponent(eventData.title);
                    var shareImage = encodeURIComponent(eventData.image_url);
                    
                    $('.share-link-list').html(`
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=${shareUrl}&quote=${shareText}" target="_blank"><img src="{{ asset('assets/images/icons/share-facebook.svg') }}" alt="Share on Facebook"></a></li>
                        <li><a href="https://twitter.com/intent/tweet?url=${shareUrl}&text=${shareText}" target="_blank"><img src="{{ asset('assets/images/icons/share-x.svg') }}" alt="Share on Twitter"></a></li>
                        <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=${shareUrl}&title=${shareText}" target="_blank"><img src="{{ asset('assets/images/icons/share-linkdin.svg') }}" alt="Share on LinkedIn"></a></li>
                    `);

                } else {
                    toastr.error('Event data not found.');
                }
            },
            error: function() {
                toastr.error('Failed to fetch event data. Please try again.');
            }
        });
    } else {
        toastr.error('Event ID is missing.');
    }


    // for upcoming events
    let visibleCards = 4; // Number of cards to show initially
    const increment = 4; // Number of cards to show on each click

    function fetchEvents() {
        $.ajax({
            url: APP_URL + 'api/v1/fetchEventsData', 
            type: 'GET',  // Using GET request
            success: function(response) {
                if (response && response.length > 0) {
                    var eventsContainer = $('#events-container');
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
                                <img src="${event.image_url}" alt="${event.title}" />
                            </div>
                            <div class="post-card-content">
                                <div class="inner-content">
                                    <div>
                                        <span>${event.formatted_start_date_day} | Zoom Meeting</span>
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
                    $(".card-top").slice(0, 4).slideDown();
                    

                            if (response.length > visibleCards) {
                                $("#loadMore").show();
                            } else {
                                $("#loadMore").hide();
                            }
                        } else {
                            $('#events-container').append('<p>No events available</p>');
                            $("#loadMore").hide();
                        }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching events:', error);
                $('#events-container').append('<p>Error fetching events. Please try again later.</p>');
                $("#loadMore").hide();
            }
        });
    }

        // Fetch events on page load
        fetchEvents();
        $("#loadMore").click(function () {
            $("#loadMore").click(function () {
                visibleCards += increment;
            $(".card-top").slice(0, visibleCards).slideDown();

            if (visibleCards >= $(".card-top").length) {
                $(this).hide();
            }
        });
        });
    $(document).on('click', '[id^=data-]', function (e) {
    e.preventDefault(); 

     
    const eventId = $(this).data('event-id'); 

    if (!eventId) {
        toastr.error('Event ID is missing.');
        return;
    }

    $.ajax({
        url: APP_URL + 'api/v1/SpecficEvents',
        method: 'POST',
        data: { id: eventId }, 
        success: function (response) {
            if (response) {
                window.location.href = '/learning-details?id=' + eventId;
            } else {
                toastr.error('Event not found.');
            }
        },
        error: function () {
            toastr.error('Failed to fetch event data. Please try again.');
        }
    });
});

$(document).ready(function () {
  let visibleCards = 4;
  const increment = 4;

  $(".card-top").slice(0, visibleCards).show();

  $("#loadMore").click(function () {
    visibleCards += increment;
    $(".card-top").slice(0, visibleCards).slideDown();

    if (visibleCards >= $(".card-top").length) {
      $(this).hide();
    }
  });
});

</script>
@endsection
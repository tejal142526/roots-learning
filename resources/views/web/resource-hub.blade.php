@extends('web.app-master')
@section('pagemeta')
<title>{{ $resource[0]->meta_title ?? 'Default Title' }}</title>
<meta name="description" content="{{ $resource[0]->meta_description ?? 'Default Description' }}">
<meta name="keywords" content="{{ $resource[0]->meta_keywords ?? '' }}">
<meta name="focus-keyword" content="{{ $resource[0]->focus_phrase ?? '' }}">
<link rel="canonical" href="{{ $resource[0]->canonical_url ?? url()->current() }}">
<script type="application/ld+json">
    {!! $resource[0]->schema ?? '' !!}
</script>
@endsection
@section('content')

<div class="resourcePage">
    <section class="page-home-banner" id="aboutImage" style="background-image: url('assets/images/about-us.png');"alt="" title="" name="">
        <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-12">
                    <div class="banner-content">
                        <h2 class="page-title" id= "Title">Resource Hub</h2>
                    </div>
                </div>
            </div>
        <div>
    </section>

    <section class="bg-white resources-section">
        <div class="container">
            <div class="row align-items-center own-place-gutter-x">
                <div class="col-12 col-md-6">
                    <h2 class="title">Learn At Your <br> Own Pace!</h1>
                    <p class="sub-title mb-4">The Phicus Resource Hub is your go-to place for self-paced skill building!</p>
                    <p class="sub-title mb-4">Find a variety of resources which will help you build personal and professional skills and progress towards your own goals!</p>
                    <a href="https://www.phicus.org/resource-hub" target="_blank" class="btn btn-custom">
                        Explore Resource Hub
                        <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                    </a>
                </div>
                <div class="col-12 col-md-6">
                    <div class="about-roots-img">
                        <div class="about-roots-content top"  style="background-color:#FC9418;">
                            <span><img src="{{asset('assets/images/icons/resources.svg')}}" alt="" /></span>
                            <div>
                                <h4>1000+</h4>
                                <p>Resources Shared</p>
                            </div>
                        </div>
                        <img src="{{asset('assets/images/why-root.png')}}" alt="" />
                        <div class="about-roots-content about-roots-content-2" style="background-color:#116B6A;">
                            <span><img src="{{asset('assets/images/icons/hosted.svg')}}" alt="" /></span>
                            <div>
                                <h4>20+</h4>
                                <p>Events Hosted</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="bg-dark-orange">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-12 col-lg-12 mx-auto text-center">
                    <div class="video-container active">
                        <video src="{{asset('assets/images/videoplayback.mp4')}}" controls></video>
                        <button class="play-button" onclick="togglePlay()"></button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
@section('pagejsinner')

<script>
     const video = document.querySelector('video');
    const playButton = document.querySelector('.play-button');

    function togglePlay() {
      if (video.paused) {
        video.play();
        playButton.style.display = 'none';
        $(".video-container").removeClass("active");
      } else {
        video.pause();
        playButton.style.display = 'flex';
        $(".video-container").addClass("active");
      }
    }
    video.addEventListener('play', () => {
      playButton.style.display = 'none';
      $(".video-container").removeClass("active");
    });
    video.addEventListener('pause', () => {
      playButton.style.display = 'flex';
      $(".video-container").addClass("active");
    });


    $(document).ready(function() {
        $.ajax({
            url:  APP_URL +'api/v1/FetchResourceData',  
            method: 'GET',
            success: function(response) {
                if (response && response.length > 0) {
                    var resource = response[0];  

                    $('#Title').text(resource.title);

                    $('#aboutImage')
                    .css('background-image', `url(${resource.image_url})`)
                    .attr('alt', resource.seo_alt_text || 'Default Alt Text')  
                    .attr('title', resource.seo_image_title || 'Default Title')  
                    .attr('name', resource.seo_image_name || 'Default Image Name'); 
 

                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching About Us data: ", error);
            }
        });
    });
</script>

@endsection
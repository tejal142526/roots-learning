<!DOCTYPE html>
<html language="en">
  <head>
    <noscript>
        <meta http-equiv="refresh" content="">
    </noscript>
    <meta charset="utf-8" />
    <meta name="MobileOptimized" content="320">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <link href="{{ asset('assets/images/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sen:wght@400;400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/aos.css')}}">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css')}}">
    {{-- <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> --}}

    @yield('pagemeta')
  </head>

  <body class="page-inner">
      <div class="preloader"></div>
      {{-- <div id="google_translate_element" style="display: none;"></div> --}}
      
      <header class="position-fixed w-100 transition">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <a href="/"><img class="logo transition" src="{{asset('assets/images/icons/logo.svg')}}" alt=""></a>
                <ul class="d-flex align-items-center header-menu">
                    <li>
                        <a href="{{route ('home')}}" class="homeNav">Home</a>
                    </li>
                    <li>
                        <a href="{{route('about_us')}}" class="aboutNav">About</a>
                    </li>
                    <li>
                        <a href="{{route('learning')}}" class="learningNav">Learning</a>
                    </li>
                    <li class="">
                        <a href="{{route('resource_hub')}}" class="resourceNav">Resource Hub</a>
                    </li>
                    <li class="">
                        <a href="{{route('contact_us')}}" class="contactNav">Contact Us</a>
                    </li>
                    <li>
                        <div class="dropdown language-dropdown" >
                            <button class="dropbtn"><img src="{{asset('assets/images/icons/lang.svg')}}" alt=""></button>
                            <div class="dropdown-content" id="google_translate_element">
                                <div class="language-option" data-lang="en">English</div>
                                <div class="language-option" data-lang="hi">हिन्दी</div>
                            </div>
                        </div>
                    </div>
                    </li>
                </ul>

                <div class="d-flex align-items-center add_gap">
                    <div class="mob_lang_sect">
                        <div class="dropdown language-dropdown">
                                <button class="dropbtn"><img src="{{asset('assets/images/icons/lang.svg')}}" alt=""></button>
                                <div class="dropdown-content" >
                                    <div class="language-option" data-lang="en">English</div>
                                    <div class="language-option" data-lang="hi">हिन्दी</div>
                                </div>
                            </div>
                    </div>

                    <div class="btn-hamburger hamburger-2">
                        <div class="bars"></div>
                        <div class="bars"></div>
                        <div class="bars"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mobile-menu">
            <div>
                <span class="close-menu"></span>
                <ul class="">
                    <li>
                        <a href="{{route ('home')}}" class="homeNav">Home</a>
                    </li>
                    <li>
                        <a href="{{route('about_us')}}" class="aboutNav">About</a>
                    </li>
                    <li>
                        <a href="{{route('learning')}}" class="learningNav">Learning</a>
                    </li>
                    <li class="">
                        <a href="{{route('resource_hub')}}" class="resourceNav">Resource Hub</a>
                    </li>
                    <li class="">
                        <a href="{{route('contact_us')}}" class="contactNav">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
  @yield('content')


    <footer class="footer">
        <div class="container">
          <div class="row">
              <div class="col-12 col-md-5">
                  <img src="{{asset('assets/images/icons/footer-logo.svg')}}" alt="footer-logo" class="footer-logo">
                  <p class="footer-text">Roots is a Capacity Building Platform <br> for Social Impact Organizations  <br>in South and South East Asia. </p>
              </div>
              <div class="col-12 col-md-7">
                <div class="row">
                  <div class="col-6 col-md-4">
                  <h3 class="footer-title">Company</h3> 
                    <ul class="footer-backlinks">
                        <li><a href="{{route ('home')}}">Home</a></li>
                        <li><a href="{{route('about_us')}}">About</a></li>
                        <li><a href="{{route('learning')}}">Events</a></li>
                        <li><a href="{{route('learning')}}">Learning</a></li>
                        <li><a href="{{route('resource_hub')}}">Resource Hub</a></li>
                    </ul>
                  </div>
                  <div class="col-6 col-md-4">
                    <h3 class="footer-title">Resource Hub</h3> 
                    <ul class="footer-backlinks">
                        <li><a href="https://www.phicus.org/resource-hub-ecosystem-management">Ecosystem</a></li>
                        <li><a href="https://www.phicus.org/resource-hub-institution-building">Institutional</a></li>
                        <li><a href="https://www.phicus.org/resource-hub-team-management">Team</a></li>
                        <li><a href="https://www.phicus.org/resource-hub-personal-mastery">Personal</a></li>
                    </ul>
                  </div>
                  <div class="col-12 col-md-4">
                    <ul class="social-link">
                      <li><a href="https://www.instagram.com/phicussocialsolutions/" target="_blank"><img src="{{asset('assets/images/icons/instagram.svg')}}" alt="instagram"></a></li>
                      <li><a href="https://www.facebook.com/phicus.org/" target="_blank"><img src="{{asset('assets/images/icons/facebook.svg')}}" alt="facebook"></a></li>
                      <li><a href="https://x.com/PhicusIndia" target="_blank"><img src="{{asset('assets/images/icons/twitter.svg')}}" alt="twitter"></a></li>
                      <li><a href="https://www.youtube.com/@phicussocialsolutions" target="_blank"><img src="{{asset('assets/images/icons/youtube.svg')}}" alt="youtube"></a></li>
                    </ul>
                    <ul class="footer-backlinks">
                        <li><a href="{{route('contact_us')}}">Contact Us</a></li>
                        <li><a href="{{route('privacy_policy')}}">Privacy Policy</a></li>
                    </ul>
                  </div>
                </div>
              </div>
          </div>
        </div>
    </footer>
      
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/popper.min.js')}}"></script>
    <script src="{{asset('assets/js/slick.js')}}"></script>
    <script src="{{asset('assets/js/aos.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/gh/guillaumepotier/Parsley.js@2.9.2/dist/parsley.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>



    <script src="{{asset('assets/js/main.js')}}"></script>
    <script>
        const APP_URL = "{{ config('app.url') }}";
        AOS.init();
        $(document).ready(function(){

            if($('.homePage').length){
                $('.header-menu li a').removeClass('active');
                $('.homeNav').addClass('active');
            }
            if($('.aboutPage').length){
                $('.header-menu li a').removeClass('active');
                $('.aboutNav').addClass('active');
            }
            if($('.learningPage').length){
                $('.header-menu li a').removeClass('active');
                $('.learningNav').addClass('active');
            }
            if($('.resourcePage').length){
                $('.header-menu li a').removeClass('active');
                $('.resourceNav').addClass('active');
            }
            if($('.contactPage').length){
                $('.header-menu li a').removeClass('active');
                $('.contactNav').addClass('active');
            }
        });
    </script>
    @yield('pagejsinner')
    
</body>    
<html>

@section('pagejsinner')

@endsection
{{-- <script>

function googleTranslateElementInit() {
        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages : 'hi,en', autoDisplay: false}, 'google_translate_element');
        var a = document.querySelector("#google_translate_element select");
        a.selectedIndex=1;
        a.dispatchEvent(new Event('change'));
    }
</script> --}}
    

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'hi,en', 
            autoDisplay: false 
        }, 'google_translate_element');
    }

    // Toggle dropdown when button is clicked
    document.querySelector('.dropbtn').addEventListener('click', function() {
        var dropdownContent = document.querySelector('.dropdown-content');
        dropdownContent.style.display = (dropdownContent.style.display === 'block') ? 'none' : 'block';
    });

    // Trigger translation when a language option is clicked
    document.querySelectorAll('.language-option').forEach(function(langOption) {
        langOption.addEventListener('click', function() {
            var langCode = langOption.getAttribute('data-lang'); 
            var selectElement = document.querySelector("#google_translate_element select");

            if (selectElement) {
                selectElement.value = langCode; // Set the language to the selected option
                selectElement.dispatchEvent(new Event('change')); // Trigger the change event to apply translation
            }

            // Close the dropdown after selecting a language
            document.querySelector('.dropdown-content').style.display = 'none';

            // Adjust line height based on selected language
            adjustLineHeight(langCode);

        });
    });

    // Function to adjust line height based on language
    function adjustLineHeight(language) {
        const body = document.body;

        if (language === 'hi') {
            body.style.lineHeight = '2.8';  // Adjust for Hindi
        } else if (language === 'en') {
            body.style.lineHeight = '1.2';  // Adjust for English
        } else {
            body.style.lineHeight = '1.2';  // Default
        }
    }

    // Initial setup for line height on page load
    window.onload = function() {
        googleTranslateElementInit(); 
        const lang = document.documentElement.lang || 'en';  // Fallback to 'en' if no lang is set
        adjustLineHeight(lang);
    }
  
    // window.onload = function() {
    //     googleTranslateElementInit(); 
    // }
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    


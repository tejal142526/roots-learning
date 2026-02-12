@extends('web.app-master')
@section('pagemeta')
<title>{{ $about_us[0]->meta_title ?? 'Default Title' }}</title>
<meta name="description" content="{{ $about_us[0]->meta_description ?? 'Default Description' }}">
<meta name="keywords" content="{{ $about_us[0]->meta_keywords ?? '' }}">
<meta name="focus-keyword" content="{{ $about_us[0]->focus_phrase ?? '' }}">
<link rel="canonical" href="{{ $about_us[0]->canonical_url ?? url()->current() }}">
<script type="application/ld+json">
    {!! $about_us[0]->schema ?? '' !!}
</script>
@endsection
@section('content')

<div class="aboutPage">

    <section class="page-home-banner" id="aboutImage" style="background-image: url('assets/images/about-us.png');"alt="" title="" name="">
        <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-12">
                    <div class="banner-content">
                        <h2 class="page-title" id= "aboutTitle">About Roots</h2>
                    </div>
                </div>
            </div>
        <div>
    </section>

    <section class="bg-dark-orange">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-10 col-lg-9 mx-auto">
                    <p class="sub-title-2">Roots is a Capacity Building Platform for Social Impact Organizations in South and South East Asia. Roots focuses on augmenting the resilience of Civil Society Organizations (CSOs), Community Organizations (COs) and Social Enterprises (SEs) through a suite of capacity building solutions for senior leaders, mid-level managers, young leaders, field staff and volunteers within these organizations.  Roots also supports Change Makers in Communities through resilience building capacity solutions.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-4 text-center">
                    <h2 class="title">Why Roots?</h1>
                    <p class="sub-title mb-4 dark-clr">Capacity Building: The Catalyst for Social Change</p>
                </div>
                <div class="col-12 col-md-6">
                    <div class="about-roots-img">
                        <div class="about-roots-content top">
                            <span><img src="{{asset('assets/images/icons/hosted.svg')}}" alt="" /></span>
                            <div>
                                <h4>20+</h4>
                                <p>Events Hosted</p>
                            </div>
                        </div>
                        <img src="{{asset('assets/images/why-root.png')}}" alt="" />
                        <div class="about-roots-content about-roots-content-2">
                            <span><img src="{{asset('assets/images/icons/hosted.svg')}}" alt="" /></span>
                            <div>
                                <h4>400+</h4>
                                <p>Lives Rooted </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <p class="sub-title mb-4">Social impact organizations are dedicated to addressing pressing social and environmental issues. Their purpose is to create positive change in communities and contribute to a more equitable and sustainable world.</p>
                    <p class="sub-title mb-4">However, they often face challenges such as limited resources, lack of expertise, and difficulty in scaling their impact.</p>
                    <p class="sub-title mb-4">Capacity building can play a crucial role in overcoming these challenges. By enhancing their skills, knowledge, and networks, social impact organizations can become more effective in achieving their goals. Capacity building initiatives can help them improve their governance, financial management, fundraising, and program delivery. Ultimately, by strengthening their capacities, these organizations can maximize their impact and contribute to a more just and sustainable future.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-dark-orange">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-12 text-center">
                    <h2 class="title">The Roots Platform</h1>
                    <p class="sub-title mb-4 dark-clr">Roots leverages a host of online and blended learning methodologies, including short-duration workshops, <br> peer learning-sharing discussions, panel discussions and expert talks, to help learners build key skills in <br> ecosystem management, institution strengthening, leadership building and personal growth and development</p>
                    <p class="sub-title mb-4 dark-clr">Roots has three main channels to build capacity:</p>
                </div>
                <div class="col-12 col-md-12 mt-4">
                    <div class="row">
                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/online-learning.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Online Learning Event Calendar</h3>
                                    <p>Every month, there is an exciting array of online, live learning events to choose from spanning a host of topics such as leadership, engagement, fundraising, M&E, leveraging technology and AI that are offered as workshops, panel discussions, case study discussions, peer learning-sharing sessions and much more.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/role-based-learning.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Role-Based Learning Journeys</h3>
                                    <p>These are specially designed programs for cohorts (e.g. High potential young leaders; HR leaders; FPO CEOs; etc.) They are designed along with partner organizations and the interested donor(s) to ensure a high impact experience that combines assessments, coaching, online / blended learning events and capstone projects.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 md-mb-0 mb-4">
                            <div class="roots-platform-card">
                                <div class="img-item">
                                    <img src="{{asset('assets/images/phicus-resource.png')}}" alt="" />
                                </div>
                                <div class="content-item">
                                    <h3>Phicus Resource Hub</h3>
                                    <p>The Resource Hub supports self-paced learning and is replete with carefully curated, easily searchable article, videos, podcasts and toolkits.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="power-behind-section bg-white">
        
            <div class="row align-items-center">
                <div class="col-12 col-md-12 text-center mb-4">
                    <h2 class="title">Design Anchors of Roots</h1>
                </div>
                <div class="col-12 col-md-12">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-6">
                            <div class="assessment-img assessment-img-2">
                                <img src="{{asset('assets/images/anchor.png')}}" alt="" />
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="custom-accordion">
                                <div class="accordion-item active">
                                    <div class="accordion-header">
                                        <span class="icon"><img src="{{asset('assets/images/icons/angle-up.svg')}}" alt="" /></span>
                                        <h2>Responsive to partner needs</h2>
                                    </div>
                                    <div class="accordion-content">
                                        <p>Roots seeks to be dynamically responsive to emerging capacity building needs of the Social Impact Organizations it serves. The design team works closely with grantee organizations to regularly understand learning needs as well as feedback on previous events.</p>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <span class="icon"><img src="{{asset('assets/images/icons/angle-down.svg')}}" alt="" /></span>
                                        <h2>Skilled facilitators & experts</h2>
                                    </div>
                                    <div class="accordion-content">
                                        <p>All learning partners on the platform are best in class in their fields.  Along with deep subject matter expertise, they bring solid facilitation skills to ensure an enriching learning experience for the participants.</p>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <span class="icon"><img src="{{asset('assets/images/icons/angle-down.svg')}}" alt="" /></span>
                                        <h2>Peer learning & sharing</h2>
                                    </div>
                                    <div class="accordion-content">
                                        <p>Roots understands that peers form a significant component of learning.  Hence, by design, the platform brings together participants from various organizations in small and large group modes to learn from each other and share good practices and important lessons.</p>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <span class="icon"><img src="{{asset('assets/images/icons/angle-down.svg')}}" alt="" /></span>
                                        <h2>Monitoring & tracking</h2>
                                    </div>
                                    <div class="accordion-content">
                                        <p>A robust log framework and assessment framework underpin Roots to ensure that relevant data is being captured periodically which in turn helps in keeping the learning experience en pointe.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
    </section>

    <section id="behindRoots" class="self-assessment-section pb-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-12 text-center mb-4">
                    <h2 class="title">The Power Behind Roots</h2>
                </div>
                <div class="col-12 col-md-12">
                    <div class="main-behind-card">
                        <div class="behind-card">
                            <div class="img">
                                <img src="{{asset('assets/images/phicus.png')}}" alt="" />
                            </div>
                            <div class="content">
                                <h5>Phicus Social Solutions</h5>
                                <p>Phicus anchors Roots, from design and architecture to implementation and program management. Established in 2012, Phicus focuses on building the resilience and capacities of Social impact organizations, SIO networks and Changemakers by building institutional capacities and leadership capacities. Over these years, Phicus has directly impacted over 2000 changemakers and contributed to building resilience of over 500 million community members.</p>
                                <a href="https://www.phicus.org/" target="blank">(www.phicus.org)</a>
                            </div>
                        </div>
                        <img src="{{asset('assets/images/drop-icon-animation.gif')}}" class="arrow-down" alt="" />
                    </div>

                    <div class="main-behind-card">
                        <div class="behind-card">
                            <div class="img">
                                <img src="{{asset('assets/images/public-health.png')}}" alt="" />
                            </div>
                            <div class="content">
                                <h5>Public Health Institute</h5>
                                <p>PHI supports the management of the Roots initiative.</p>
                                <a href="https://www.phi.org/" target="blank">(www.phi.org)</a>
                            </div>
                        </div>
                    </div>

                    <div class="main-behind-card">
                        <div class="behind-card">
                            <div class="img">
                                <img src="{{asset('assets/images/the-david.png')}}" alt="" />
                            </div>
                            <div class="content">
                                <h5>The David and Lucile Packard Foundation</h5>
                                <p>The Packard Foundation is a private philanthropy supporting children's health, conservation, science, and family planning. Committed to lasting change, they invest in various initiatives and prioritize capacity building to empower organizations and individuals.</p>
                                <a href="https://www.packard.org/" target="blank">(www.packard.org)</a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        <div>
    </section>
</div>

@endsection
@section('pagejsinner')
<script>
    $(document).ready(function() {
        $.ajax({
            url:  APP_URL +'api/v1/FetchAboutUsData',  
            method: 'GET',
            success: function(response) {
                if (response && response.length > 0) {
                    var aboutData = response[0];  

                    $('#aboutTitle').text(aboutData.title);

                    $('#aboutImage')
                    .css('background-image', `url(${aboutData.image_url})`)
                    .attr('alt', aboutData.seo_alt_text || 'Default Alt Text')  
                    .attr('title', aboutData.seo_image_title || 'Default Title')  
                    .attr('name', aboutData.seo_image_name || 'Default Image Name'); 
 

                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching About Us data: ", error);
            }
        });
    });

</script>
@endsection
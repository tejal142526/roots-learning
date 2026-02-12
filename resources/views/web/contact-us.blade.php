@extends('web.app-master')
@section('pagemeta')
<title>{{ $contact_us[0]->meta_title ?? 'Default Title' }}</title>
<meta name="description" content="{{ $contact_us[0]->meta_description ?? 'Default Description' }}">
<meta name="keywords" content="{{ $contact_us[0]->meta_keywords ?? '' }}">
<meta name="focus-keyword" content="{{ $contact_us[0]->focus_phrase ?? '' }}">
<link rel="canonical" href="{{ $contact_us[0]->canonical_url ?? url()->current() }}">
<script type="application/ld+json">
    {!! $contact_us[0]->schema ?? '' !!}
</script>
@endsection
@section('content')

<div class="contactPage">
    <section class="page-home-banner" id="aboutImage" style="background-image: url('assets/images/contact-us.png');">
        <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-12">
                    <div class="banner-content">
                        <h2 class="page-title" id="title">Contact Us</h2>
                    </div>
                </div>
            </div>
        <div>
    </section>

    <section class="bg-dark-orange">
        <div class="container">
            <div class="row align-items-center resource-gutter-x">
                <div class="col-12 col-md-12 col-lg-12 mx-auto text-center">
                    <p class="sub-title-2">We would love to hear from you!  Do fill up the form below with your details and we will get back to you at the earliest!</p>
                    <ul class="contact-social-link">
                        <li> <a href="https://www.facebook.com/phicus.org/" target="_blank"><img src="{{asset('assets/images/icons/clr-facebook.svg')}}" alt="" /></a></li>
                        <li> <a href="https://x.com/PhicusIndia" target="_blank"><img src="{{asset('assets/images/icons/clr-twitter.svg')}}" alt="" /></a></li>
                        <li> <a href="https://www.linkedin.com/company/phicus-social-solutions/?originalSubdomain=in" target="_blank"><img src="{{asset('assets/images/icons/clr-linkdin.svg')}}" alt="" /></a></li>
                        <li> <a href="https://www.instagram.com/phicussocialsolutions/" target="_blank"><img src="{{asset('assets/images/icons/clr-instagram.svg')}}" alt="" /></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                <div class="container-form">
                    <form id="contact_us" data-parsley-validate="">
                        <div class="row">
                            <div class="col-12 text-center">
                                <h3 class="form-title">Get In Touch</h3>
                            </div>
                            
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Name <span style="color: red;">*</span></label>
                                    <input type="text" id ="first_name" class="form-control form-input" placeholder="" data-parsley-required="true" />
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone<span style="color: red;">*</span></label>
                                    <input type="text" id = "phone_number" class="form-control form-input" placeholder="" data-parsley-required="true" data-parsley-type="number"  data-parsley-pattern="^\d{10}$"  maxlength="10"/>
                                    <small id="mobileError" style="color: red; display: none;">
                                        Enter Valid Phone number.
                                     </small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email<span style="color: red;">*</span></label>
                                    <input type="text" id = "email" class="form-control form-input" placeholder="" data-parsley-required="true" data-parsley-type="email"/>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Organization<span style="color: red;">*</span></label>
                                    <input type="text" id ="organization" class="form-control form-input" placeholder="" data-parsley-required="true"/>
                                </div>
                            </div>

                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Your Query<span style="color: red;">*</span></label>
                                    <textarea name="" id="any_query" cols="30" rows="10" class="form-control form-input" placeholder="" data-parsley-required="true"></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                {{-- <a href="javascript:void(0)" type = "submit" class="btn btn-view-details mt-4 mx-auto" id="submitForm"  value="validate">
                                    Send
                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                                </a> --}}
                                <button type="submit" class="btn btn-view-details mt-4 mx-auto" id="submitForm">
                                    Send
                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
@section('pagejsinner')
<script>


$(document).ready(function () {

    var form = $('#contact_us');
            form.parsley();

    form.on('submit', function (e) {
        e.preventDefault();  // Prevent the default form submission

        // Validate the form
        if (form.parsley().isValid()) {
            const first_name = $('#first_name').val().trim();
            const phone_number = $('#phone_number').val().trim();
            const email = $('#email').val().trim();
            const organization = $('#organization').val().trim();
            const any_query = $('#any_query').val().trim();

            // Submit form data using AJAX
            $.ajax({
                url: APP_URL + 'api/v1/submissions/contactus',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    first_name: first_name,
                    phone_number: phone_number,
                    email: email,
                    organization: organization,
                    any_query: any_query,
                }),
                success: function (response) {
                    toastr.success('Form Submitted')
                    // Clear the form fields after submission
                    $('#first_name, #phone_number, #email, #organization, #any_query').val('');
                },
                error: function () {
                    toastr.error('Failed to submit data. Please try again.');
                }
            });
        } else {
            toastr.error('Please fill out all required fields correctly.');
        }
    });

    $('#phone_number').on('input', function () {
        const input = $(this).val();

        if (input.length < 10 && input.length > 0) {
            $('#mobileError').show();
        } else {
            $('#mobileError').hide();
        }
    });
        $.ajax({
            url:  APP_URL +'api/v1/FetchContactUsData',  
            method: 'GET',
            success: function(response) {
                if (response && response.length > 0) {
                    var contact_us = response[0];  

                    $('#title').text(contact_us.title);

                    $('#aboutImage')
                    .css('background-image', `url(${contact_us.image_url})`)
                    .attr('alt', contact_us.seo_alt_text || 'Default Alt Text')  
                    .attr('title', contact_us.seo_image_title || 'Default Title')  
                    .attr('name', contact_us.seo_image_name || 'Default Image Name'); 
 

                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching About Us data: ", error);
            }
        });
   
});


</script>
@endsection
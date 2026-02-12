@extends('web.app-master')

@section('content')

<div class="learningPage">

<section class="page-home-banner" style="background-image: url('assets/images/register-page-bg.png');">
    <div class="container">
        <div class="row postion-relative align-items-center">
            <div class="col-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route ('home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('learning')}}">Learning</a></li>
                        <li class="breadcrumb-item" id="eventTitleBreadcrumb"><a href="{{route('learning_details')}}">Your AI...</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Register</li>
                    </ol>
                </nav>
            </div>
        </div>
    <div>
</section>

<section class="bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-md-5 mb-4">
                <h2 class="title" id = "eventTitle">Upskill Nomination - Workshop : <br> Your AI Advantage: Dive In, Create <br> More, Stress Less!</h1>
                <p class="sub-title mb-4 dark-clr" style="font-weight: 700;" id="eventDate">Thu, Nov 14, 3:00 PM - 5:00 PM GMT+5:30 | <span>Zoom Meeting</span></p>
            </div>
            <div class="col-12">
               <div class="container-form">
                <form id="nomination_form" data-parsley-validate="">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h3 class="form-title">Nomination Form</h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nominator Name<span style="color: red;">*</span></label>
                                <input type="text" id="name" class="form-control form-input" placeholder="" data-parsley-required="true" />
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Organization<span style="color: red;">*</span></label>
                                <input type="text" id="organization" class="form-control form-input" placeholder="" data-parsley-required="true" />
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Official emails of nominees <span style="color: red;">*</span><span>(separate the emails by comas)</span></label>
                                <textarea name="emails" id="emails" cols="30" rows="10" class="form-control form-input" data-parsley-required="true" ></textarea>
                            </div>
                        </div>

                        <div class="col-12 text-center">
                        <button type="submit" id="submit" class="btn btn-view-details mt-4 mx-auto">
                                    Submit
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
    $(document).ready(function() {
      
        const event_id = new URLSearchParams(window.location.search).get('id');

     
        $(document).ready(function () {
          
            const form = $('#nomination_form');

            window.Parsley.addValidator('multipleEmails', {
                validateString: function (value) {
                    const emails = value.split(',').map(email => email.trim());
                    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    return emails.every(email => emailRegex.test(email));
                },
                messages: {
                    en: 'One or more emails are invalid.',
                },
            });

            // form.on('submit', function (e) {
            //     e.preventDefault();

            //     if (form.parsley().isValid()) {
            //         const name = $('#name').val().trim();
            //         const organization = $('#organization').val().trim();
            //         let emails = $('#emails').val().trim();
            //         const eventId = new URLSearchParams(window.location.search).get('id'); 

            //         emails = emails.split(',').map(email => email.trim()).join(',');
            //         const formData = {
            //             name: name,
            //             organization: organization,
            //             emails: emails,
            //             article_id: eventId,
            //         };

            //         $.ajax({
            //             url: APP_URL + 'api/v1/NominateUser',
            //             method: 'POST',
            //             contentType: 'application/json',
            //             data: JSON.stringify(formData),
            //             success: function (response) {
            //                 if (response.success) {
            //                     toastr.success('Nomination successful!');
            //                     setTimeout(function() {
            //                         window.location.href = '/learning-details?id=' + eventId;
            //                     }, 3000); 
            //                 } else {
            //                     toastr.error('Nomination failed. Please try again.');
            //                 }
            //             },
            //             error: function () {
            //                 toastr.error('An error occurred while submitting the form. Please try again.');
            //             },
            //         });
            //     }
            // });
            $('#emails').on('input', function() {
                let emails = $(this).val().trim();

               
                const emailArray = emails.split(',').map(email => email.trim());

              
                if (emailArray.length <= 5) {
                    $('#emails').parsley().removeError('multipleEmails');
                }
            });

            form.on('submit', function (e) {
                e.preventDefault();

                let emails = $('#emails').val().trim();

                const emailArray = emails.split(',').map(email => email.trim());

                if (emailArray.length > 5) {
                    toastr.error('You can only nominate up to 5 emails.');
                    return;
                }

                if (form.parsley().isValid()) {
                    const name = $('#name').val().trim();
                    const organization = $('#organization').val().trim();
                    const eventId = new URLSearchParams(window.location.search).get('id'); 

                    emails = emailArray.join(',');

                    const formData = {
                        name: name,
                        organization: organization,
                        emails: emails,
                        article_id: eventId,
                    };

                        $.ajax({
                            url: APP_URL + 'api/v1/NominateUser',
                            method: 'POST',
                            contentType: 'application/json',
                            data: JSON.stringify(formData),
                            success: function (response) {
                                if (response.success) {
                                    toastr.success('Nomination successful!');
                                    setTimeout(function() {
                                        window.location.href = '/learning-details?id=' + eventId;
                                    }, 3000); 
                                } else {
                                    toastr.error('Nomination failed. Please try again.');
                                }
                            },
                            error: function () {
                                toastr.error('Please Enter Valid Email. Please try again.');
                            },
                        });
                    }
                });
        });

        $.ajax({
                url: APP_URL + 'api/v1/SpecficEvents',  
                method: 'POST',
                data: JSON.stringify({
                    id: event_id  
                }),
                success: function(response) {
                    if (response && response.length > 0) {
                        var eventData = response[0];  
                        $('#eventTitleBreadcrumb').html(`
                                <a href="{{ route('learning_details') }}?id=${eventData.id}">
                                    ${eventData.title}
                                </a>
                            `);
                            $('#eventTitle').text(eventData.title);
                            $('#eventDate').text(eventData.formatted_time_location);
                    } else {
                        alert('Event data not found.');
                    }
                },
                error: function() {
                    alert('Failed to fetch event data. Please try again.');
                }
        });
    });
</script>
@endsection
@extends('web.app-master')

@section('content')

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
                <h2 class="title" id = "eventTitle">Your AI Advantage: Dive In, <br> Create More, Stress Less!</h1>
                <p class="sub-title mb-4 dark-clr" id="eventDate">Thu, Nov 14, 3:00 PM - 5:00 PM GMT+5:30 |</p>
            </div>
            <div class="col-12">
               <div class="container-form">
                <form id="register_form" data-parsley-validate="">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h3 class="form-title">Registration Form</h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">First Name<span style="color: red;">*</span></label>
                                <input type="text" id="fname" class="form-control form-input" placeholder="" data-parsley-required="true"  />
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Last Name<span style="color: red;">*</span></label>
                                <input type="text" id="lname" class="form-control form-input" placeholder="" data-parsley-required="true"  />
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Email<span style="color: red;">*</span></label>
                                <input type="email" id="email" class="form-control form-input" placeholder="" data-parsley-required="true" data-parsley-type="email"/>
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Organization</label>
                                <select class="form-select" id="organization_id">
                                    <option disabled selected hidden >Select Your Organization</option>
                                    {{-- <option value="1">Appic</option>
                                    <option value="2">Kale</option> --}}
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Type your organization name if it is not listed above</label>
                                <input type="text" id="organization_name" class="form-control form-input" placeholder="" />
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Phone number <span>(Optional)</span></label>
                                <input type="text" id="mobile" class="form-control form-input" placeholder="" maxlength="10"/>
                                <small id="mobileError" style="color: red; display: none;">
                                   Enter Valid Phone number.
                                </small>
                            </div>
                        </div>

                       
                        <div class="col-12 text-center">
                            {{-- <a href="javascript:void(0)" class="btn btn-view-details mt-4 mx-auto"> --}}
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

@endsection
@section('pagejsinner')
<script>
    $(document).ready(function() {
       
        const event_id = new URLSearchParams(window.location.search).get('id');
        $.ajax({
            url:  APP_URL + 'api/v1/organizationlist', 
            method: 'GET',
            success: function(response) {
                // Clear any existing options
                $('#organization_id').empty();
                
                // Add the default "Select Your Organization" option
                $('#organization_id').append('<option disabled selected hidden>Select Your Organization</option>');

                // Loop through the response data (organizations) and append them to the dropdown
                response.forEach(function(org) {
                    $('#organization_id').append('<option value="' + org.id + '">' + org.name + '</option>');
                });
            },
            error: function(xhr, status, error) {
                console.error('Failed to fetch organizations:', error);
            }
        });
        
        $(document).ready(function () {
          
            const form = $('#register_form');

            form.parsley();

            form.on('submit', function (e) {
                e.preventDefault();

                const organizationId = $('#organization_id').val();
                const organizationName = $('#organization_name').val().trim();

                if ((organizationId === 'Select Your Organization' || organizationId === '') && organizationName === '') {
                    toastr.error('Please select an organization or type its name.');
                    return; 
                }

                if (form.parsley().isValid()) {
                    const fname = $('#fname').val().trim();
                    const lname = $('#lname').val().trim();
                    const email = $('#email').val().trim();
                    // const organizationId = $('#organization_id').val();
                    // const organizationName = $('#organization_name').val().trim();
                    const mobile = $('#mobile').val().trim();
                    const eventId = new URLSearchParams(window.location.search).get('id');

                    const formData = {
                        fname: fname,
                        lname: lname,
                        email: email,
                        organization_id: organizationId,
                        organization_name: organizationName,
                        mobile: mobile,
                        article_id: eventId,
                    };

                    $.ajax({
                        url: APP_URL + 'api/v1/RegisterUser',
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify(formData),
                        success: function (response) {
                            if (response.success) {
                                toastr.success('Registration successful!');
                                setTimeout(function() {
                                    window.location.href = '/learning-details?id=' + eventId;
                                }, 3000); 
                            } else {
                                toastr.error('Registration failed. Please try again.');
                            }
                        },
                        error: function () {
                            toastr.error('An error occurred while submitting the form. Please try again.');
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
                    toastr.error('Event data not found.');
                }
            },
            error: function() {
                toastr.error('Failed to fetch event data. Please try again.');
            }
        });
    

    });
    document.getElementById('mobile').addEventListener('input', function (e) {
        const input = e.target.value;

        if (input.length < 10 && input.length > 0) {
            document.getElementById('mobileError').style.display = 'block';
        } else {
            document.getElementById('mobileError').style.display = 'none';
        }
    });

</script>
@endsection
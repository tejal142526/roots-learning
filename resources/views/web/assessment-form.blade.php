@extends('web.app-master')

@section('content')

<section class="page-home-banner" style="background-image: url('assets/images/assessment-page-bg.png');">
    <div class="container">
        <div class="row postion-relative align-items-center">
            <div class="col-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route ('home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('learning')}}">Learning</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Submit Info</li>
                    </ol>
                </nav>
            </div>
        </div>
    <div>
</section>

<section class="bg-white assessment-form-sect">
    <div class="container">
        <div class="row">
            <div class="col-12">
               <div class="container-form">
                <form id="submit_form" data-parsley-validate="">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h3 class="form-title">Submit Your Info and Continue to Learning</h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Name*</label>
                                <input type="text" id="name" class="form-control form-input" placeholder="Enter Name" data-parsley-required="true"  />
                            </div>
                        </div>

                       <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phone number*</label>
                                <input type="text" id="contact" class="form-control form-input" placeholder="" data-parsley-required="true" data-parsley-type="number" />
                            </div>
                        </div>

                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label class="form-label">Email*</label>
                                <input type="email" id="email" class="form-control form-input" placeholder="" data-parsley-required="true" data-parsley-type="email"/>
                            </div>
                        </div>
                       
                        <div class="col-12 text-center">
                            <button type="submit" id="submit" class="btn btn-view-details mt-4 mx-auto">
                                Continue to Learning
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

$(document).ready(function () {
   
    const ques_answer_mapp_id = new URLSearchParams(window.location.search).get('id');
 
    const form = $('#submit_form');
    form.parsley();
    form.on('submit', function (e) {
        e.preventDefault();
        if (form.parsley().isValid()) {
            const name = $('#name').val().trim();
            const email = $('#email').val().trim();
            const contact = $('#contact').val().trim();
            const formData = {
                name: name,
                contact: contact,
                email: email,
                ques_answer_mapp_id: ques_answer_mapp_id,
            };
            $.ajax({
                url: APP_URL + 'api/v1/submissions/submitinfo',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(formData),
                success: function (response) {
                
                    if (response.success) {
                        toastr.success('Information submitted Successfully');
                        setTimeout(function() {
                            window.location.href = '/learning';
                        }, 3000); 
                    } else {
                        toastr.error('Failed. Please try again.');
                    }
                },
                error: function () {
                    toastr.error('An error occurred while submitting the form. Please try again.');
                },
            });
        }
    });
});


</script>
@endsection
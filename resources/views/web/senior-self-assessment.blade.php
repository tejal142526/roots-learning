@extends('web.app-master')

@section('content')

<div class="learningPage">
    <section class="page-home-banner" style="background-image: url('assets/images/assessment-page-bg.png');">
        <div class="container">
            <div class="row postion-relative align-items-center">
                <div class="col-12 col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Assestment</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0)" id="selfassesmentname">Your AI...</a></li>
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
                    {{-- <h2 class="title">Self Assessment - Senior Leader</h1> --}}
                        <div class="d-flex justify-content-center">
                                <h2 class="title">Self Assessment - </h2>
                                <h2 class="title" id="title"></h2>
                        </div>
                </div>
                <div class="col-12">
                <div class="container-form">
                        <div class="row">
                            <div class="col-12 text-center">
                                <h3 class="form-title">Select Your Proficiency in Each Skill!</h3>
                            </div>
                            <form id="formdata" data-parsley-validate = "">
                                <div class="col-12 col-md-12 " id ="formdata">
                                    <h3 class="radio-subject-title" id="question-container">Loading Questions</h3>
                                    <div class="group-radion-btn" id="radio-options">
                                        {{-- <label class="checkbox">
                                            <input type="radio" name="strategicVision" value="1">
                                            <span class="label-check"></span><span class="ml-2">Basic</span>
                                        </label>
                                        <label class="checkbox">
                                            <input type="radio" name="strategicVision" value="1">
                                            <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                        </label>
                                        <label class="checkbox">
                                            <input type="radio" name="strategicVision" value="1">
                                            <span class="label-check"></span><span class="ml-2">Expert</span>
                                        </label> --}}
                                    </div>
                                </div>
                            </form>
                            {{-- <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Financial Management</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="financialManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="financialManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="financialManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Fundraising & Resource Mobilization</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="fundraising" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="fundraising" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="fundraising" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Community Aligned Program Design</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="community" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="community" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="community" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Systems Thinking</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="systemsThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="systemsThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="systemsThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Collaboration and Partnership Building</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="collaboration" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="collaboration" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="collaboration" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Advocacy and Public Engagement</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="advocacy" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="advocacy" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="advocacy" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Innovation and Adaptation</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="innovation" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="innovation" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="innovation" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Organization Governance and Structure</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="organization" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organization" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organization" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Change Management</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="changeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="changeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="changeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Organization Performance Management</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="organizationPerformance" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organizationPerformance" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organizationPerformance" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">People Engagement & Motivation</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="peopleEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="peopleEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="peopleEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Succession Planning</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="successionPlanning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="successionPlanning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="successionPlanning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Organization Brand Ambassadorship</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="organizationBrand" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organizationBrand" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="organizationBrand" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Stakeholder Engagement & Management</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="stakeholderEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="stakeholderEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="stakeholderEngagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Communication</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="communication" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="communication" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="communication" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Critical Thinking</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="criticalThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="criticalThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="criticalThinking" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Resilience & Wellbeing</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="resilienceWellbeing" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="resilienceWellbeing" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="resilienceWellbeing" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Technology Leverage</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="technologyLeverage" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="technologyLeverage" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="technologyLeverage" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Intercultural Sensitivity & Competence</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="interculturalSensitivity" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="interculturalSensitivity" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="interculturalSensitivity" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Continuous Learning</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="continuousLearning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="continuousLearning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="continuousLearning" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mt-4">
                                <h3 class="radio-subject-title">Knowledge Management & Documentation</h3>
                                <div class="group-radion-btn">
                                    <label class="checkbox">
                                        <input type="radio" name="knowledgeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Basic</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="knowledgeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Intermediate</span>
                                    </label>
                                    <label class="checkbox">
                                        <input type="radio" name="knowledgeManagement" value="1">
                                        <span class="label-check"></span><span class="ml-2">Expert</span>
                                    </label>
                                </div>
                            </div> --}}

                            <div class="col-12 text-center mt-3">
                                {{-- <a href="#myModal" data-bs-toggle="modal" data-bs-target="#myModal" id="submit" class="btn btn-view-details mt-4 mx-auto"> --}}
                                <a  id="submit" class="btn btn-view-details mx-auto">
                                    Submit
                                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                                </a>
                                {{-- <div id="responseMessage" class="response-message mt-4"></div> --}}
                            </div>
                        </div>
                </div>
                </div>
            </div>
        </div>
    </section>
</div>


<div class="modal fade" id="myModal">
    <div class="modal-dialog modal-dialog-centered assessment_modal">
      <div class="modal-content">
          <div class="modal-header justify-content-between">
              <h4 class="modal-title" id="myModalLabel">Your Result</h4>
              <button type="button" class="close chnge_pos" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">
                      <img src="{{asset('assets/images/icons/close_icon.svg')}}" alt="">
                  </span>
              </button>
          </div>
          <div class="modal-body modal3_txt">
            <div id="responseMessage" class="response-message"></div>
                <a href="" id="assessment" class="btn btn-view-details mt-4 mx-auto">
                    Submit your result for research purposes and start learning
                    <img src="{{asset('assets/images/icons/angle-right.svg')}}" class="ms-2" alt="" />
                </a>
          </div>
          
      </div>
    </div>
  </div>


@endsection
@section('pagejsinner')
<script>
    $(document).ready(function () {
        function getQueryParam(param) {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
        }
        const assessmentId = getQueryParam('id');
        if (!assessmentId) {
            toastr.error('Assessment ID is missing in the URL');
            return;
        }
        function renderQuestionsAndAnswers(assessmentId) {
            $.ajax({
                url: APP_URL +'api/v1/SelfAssessmentForm', 
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ id: assessmentId }),
                success: function (response) {
                    if (response.skills_master && response.skills_master.name) {
                        $('#title').text(response.skills_master.name);
                        $('#selfassesmentname').text(response.skills_master.name);
                    } else {
                        $('#title').text('Assessment Form');
                        $('#selfassesmentname').text('Assessment Form');
                    }
                    if (response.skills_master && response.skills_master.skills_questions.length > 0) {
                        const questions = response.skills_master.skills_questions;

                        $.ajax({
                            url: APP_URL +'api/v1/SelfAssessmentAnswerListing', 
                            type: 'GET',
                            success: function (answerResponse) {
                                if (answerResponse.length > 0) {
                                    $('#formdata').empty();

                                    questions.forEach((questionData) => {
                                        const questionHtml = `
                                            <div class="col-12 col-md-12 mb-4">
                                                <h3 class="radio-subject-title">${questionData.questions}</h3>
                                                <div class="group-radion-btn" id="question_${questionData.id}">
                                                    ${renderAnswers(answerResponse, questionData.id)}
                                                </div>
                                             
                                            </div>`;
                                        $('#formdata').append(questionHtml);
                                    });
                                } else {
                                    $('#formdata').html('<p>No answers available.</p>');
                                }
                            },
                            error: function (xhr) {
                                console.error(xhr.responseText);
                                $('#formdata').html('<p>Failed to load answers.</p>');
                            }
                        });
                    } else {
                        $('#formdata').html('<p>No questions available.</p>');
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    $('#formdata').html('<p>Failed to load questions.</p>');
                }
            });
        }

        function clearForm() {
            $('input[type="radio"]').prop('checked', false);
            $('.error-message').remove();
            totalScore = 0;
            responseMessage = '';
        }

        function renderAnswers(answers, questionId) {
            let answersHtml = '';
            answers.forEach((answer) => {
                answersHtml += `
                    <label class="checkbox">
                        <input type="radio" name="question_${questionId}" value="${answer.score}" data-answer-id="${answer.id}" >
                        <span class="label-check"></span><span class="ml-2">${answer.answers}</span>
                    </label>`;
            });
            return answersHtml;
        }
        
        let responseMessage = '';
        const assessmentFormRoute = "{{ route('assessment_form') }}";
        let allQuestionsAnswered = true;
        let totalScore = 0;
        function submitFormData() {
            // const form = $('#formdata')
            const formData = [];
            allQuestionsAnswered = true; 
            responseMessage = ''; 

            totalScore = 0; // To calculate the total score
            const maxScorePerQuestion = 3;

            // Gather the selected answers
            $('input[type="radio"]:checked').each(function () {
                const questionId = $(this).attr('name').replace('question_', '');
                const score = parseInt($(this).val(), 10);
                const answerMastersId = $(this).data('answer-id');

                totalScore += score; 
                // formData.push({
                //     skills_questions_id: questionId,
                //     answer_masters_id: answerMastersId,
                    
                // });
            });
            $('.group-radion-btn').each(function () {
                const questionId = $(this).attr('id').replace('question_', '');
                if (!$(`input[name="question_${questionId}"]:checked`).length) {
                    allQuestionsAnswered = false;
                    $(this).after('<div class="error-message">Please select an answer for this question.</div>');
                }
            });

            if (!allQuestionsAnswered) {
                // toastr.error('Please answer all questions before submitting.');
                return false;
            }
             // Calculate maximum score
            const numQuestions = $('.group-radion-btn').length;
            const maxScore = numQuestions * 3; 
            // Divide the score into ranges
            // let responseMessage = '';
            const rangeA = Math.ceil((maxScore / 3) * 2); // Top third
            const rangeB = Math.ceil(maxScore / 3);       // Middle third
            const rangeC = 0;                             // Lowest third

            if (totalScore >= rangeA) {
                responseMessage = `Your score is ${totalScore}. You are perfectly poised for growth! This could be a new role, mentoring young team members, becoming a subject matter expert...! The possibilities are endless! Pick 2 - 3 skills you would like to understand more deeply / gain new perspectives in over the next 6 - 12 months. Share those skills with a buddy who can periodically check with you on the progress you are making. Scan the Roots Learning platform regularly for avenues to grow those skills!`;
            } else if (totalScore >= rangeB) {
                responseMessage = `Your score is ${totalScore}. You are off to a promising start! Look at your scores and ask yourself - Which are the skills I need to do even better in my current role? Which skills should I focus on to grow into the next role? Pick 2 - 3 skills you would like to develop over the next 6 - 12 months. Share those skills with a buddy who can periodically check with you on the progress you are making. Scan the Roots Learning platform regularly for avenues to grow those skills!`;
            } else {
                responseMessage = `Your score is ${totalScore}. You have already taken the first few steps on your learning journey by completing this self reflection! Pick 2 - 3 skills you would like to develop over the next 6 - 12 months. Share those skills with a buddy who can periodically check with you on the progress you are making. Scan the Roots Learning platform regularly for avenues to grow those skills!`;
            }

            // Display the response
            // $('#responseMessage').text(responseMessage);
            // $('#myModal').modal('show');

        
            // Form Submission
            $.ajax({
                url: APP_URL + 'api/v1/SelfAssessmentSubmission',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ assessment_id: assessmentId, score: totalScore }),
                success: function (response) {
                    console.log(response);
                    if (response.status === 'success') {
                        formId = response.data[0].id; 
                    
                        $('#assessment').attr('href', `${assessmentFormRoute}?id=${formId}`);
                        toastr.success('Your responses have been successfully submitted!');
                        $('#name').val('');
                        } else {
                            toastr.error('Failed to submit your responses.');
                        }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    toastr.error('An error occurred while submitting your responses.');
                }
            });
            return true;
        }
        // Event listener for form submission
        $('#submit').on('click', function (e) {
            e.preventDefault();
            $('.error-message').remove();
            const validationPassed = submitFormData();
            // submitFormData();
            if (validationPassed) {
                $('#responseMessage').text(responseMessage);
                $('#myModal').modal('show');
                clearForm();
            } else {
                toastr.error('Please complete all required fields before submitting.');
            }
        });
        
        renderQuestionsAndAnswers(assessmentId);
    });

</script>
@endsection
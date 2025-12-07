@extends('User.dashboard')

@section('main')
    <div class="col-sm-6 py-3 mx-auto card shadow mt-4">
        <form id="quiz-form" class="form-group p-4">
            @csrf

            <input type="hidden" name="test_id" value="{{ $test->id }}">
            <div id="question-container">
                @foreach ($questions as $index => $question)
                    <div class="question-step" data-step="{{ $index }}"
                        style="{{ $index !== 0 ? 'display:none;' : '' }}">
                        <strong>Q{{ $index + 1 }}: {{ $question->question }}</strong>

                        @if ($question->image_exists)
                            <div class="my-3 text-center">
                                <img src="{{ asset($question->image) }}" alt="Question Image"
                                    class="img-fluid rounded shadow">
                            </div>
                        @endif

                        @foreach ($question->answers as $answer)
                            <div class="form-check mb-2 text-start">
                                <label class="form-check-label">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}"
                                        class="form-check-input me-2 border-dark">
                                    {{ $answer->answer }}
                                </label>
                            </div>
                        @endforeach

                        <div class="text-center mt-3">
                            @if ($index > 0)
                                <button type="button" class="btn btn-secondary prev-btn me-2">Previous</button>
                            @endif
                            @if ($index < count($questions) - 1)
                                <button type="button" class="btn btn-primary next-btn">Next</button>
                            @else
                                <button type="submit" class="btn btn-success">Submit</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    </div>

    <!-- jQuery & SweetAlert2 -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            const steps = $('.question-step');
            let currentStep = 0;

            function showStep(index) {
                steps.hide();
                steps.eq(index).show();
                currentStep = index;
            }

            showStep(currentStep);

            $('.next-btn').click(function() {
                if (currentStep < steps.length - 1) {
                    showStep(currentStep + 1);
                }
            });

            $('.prev-btn').click(function() {
                if (currentStep > 0) {
                    showStep(currentStep - 1);
                }
            });

            $('#quiz-form').submit(function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('test.submit') }}",
                    method: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Test Submitted!',
                            html: `
                                        <p>Total Questions: ${response.total}</p>
                                        <p>Correct Answers: ${response.correct}</p>
                                        <p>Incorrect Answers: ${response.incorrect}</p>
                                        <p>Unattempted Questions: ${response.unattempted}</p>
                                    `,
                            icon: 'success'
                        }).then(() => {
                            window.location.href =
                                "{{ route('test.result') }}"; // redirect to result page
                        });
                    },

                    error: function(xhr) {
                        if (xhr.status === 403) {
                            Swal.fire('Oops!', xhr.responseJSON.message, 'warning');

                        }
                    }
                });
            });
        });
    </script>
@endsection

































{{-- @extends('User.dashboard')

@section('main')
    <div class="col-sm-6 mx-auto card shadow mt-4">
        <form id="quiz-form" class="form-group p-4">
            <input type="hidden" name="test_id" value="{{ $test->id }}">
            <div id="question-container">

                @foreach ($questions as $index => $question)
                    <div class="question-step" data-step="{{ $index }}"
                        style="{{ $index != 0 ? 'display:none;' : '' }}">
                        <strong>Q{{ $index + 1 }} : {{ $question->question }}</strong>

                        @if ($question->image_exists)
                            <div class="my-3 text-center">
                                <img src="{{ asset($question->image) }}" alt="Question Image" class="img-fluid"
                                    style="width: 100%; height:100%">
                            </div>
                        @endif

                        @foreach ($question->answers as $answer)
                            <div class="mb-2 text-start">
                                <label for="">
                                    <input type="radio" name="answers[{{ $question->id }}]" id=""
                                        value="{{ $answer->id }}"
                                        class="form-check-input me-2 border border-1 border-dark">{{ $answer->answer }}
                                </label>
                            </div>
                        @endforeach
                        <div class="text-center mt-3">
                            @if ($index > 0)
                                <button type="button" class="btn btn-secondary prev-btn me-2">Previous</button>
                            @endif
                            @if ($index < count($questions) - 1)
                                <button type="button" class="btn btn-primary next-btn">Next</button>
                            @else
                                <button type="submit" class="btn btn-success">Submit</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </form>

    </div>

    <!-- jQuery-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            const steps = $('.question-step');
            let currentStep = 0;

            function showStep(index) {
                steps.hide();
                steps.eq(index).show();
                currentStep = index;
            }
            showStep(currentStep);

            $('.next-btn').click(function() {
                if (currentStep < steps.length - 1) {
                    showStep(currentStep + 1);
                }
            });

            $('.prev-btn').click(function() {
                if (currentStep > 0) {
                    showStep(currentStep - 1);
                }
            })

            $("#quiz-form").submit(function(e) {
                e.preventDefault();
                const form = $(this);
                const formData = form.serialize();

                $.ajax({

                    url: "{{ route('test.submit') }}",
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        Swal.fire({
                            title: 'Test Submitted!',
                            html: `<p>Total Questions: ${data.total}</p>
                               <p>Correct: ${data.correct}</p>
                               <p>Incorrect: ${data.incorrect}</p>
                               <p>Unattempted: ${data.unattempted}</p>`,
                            icon: 'success'
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        if (xhr.status === 403) {
                            Swal.fire('Error', xhr.responseJSON.message, 'warning');
                        } else {
                            Swal.fire('Error', 'Something went wrong.', 'error');
                        }
                    }


                });
            });

        });
    </script>


@endsection --}}




{{-- @extends('Auth.dashboard')

@section('main')


<div class="col-sm-6 mx-auto card shadow mt-4">
    @if (session('success'))
        <div class="alert alert-success m-3">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger m-3">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('test.submit') }}" class="form-group p-4">
        @csrf

        <div id="question-container">
            @foreach ($questions as $question)
                <div class="mb-4">
                    <strong>Q{{ $loop->iteration }}: {{ $question->question }}</strong>
                    @foreach ($question->answers as $answer)
                        <div class="mb-2">
                            <label>
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" class="form-check-input border border-secondary">
                                {{ $answer->answer }}
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach
            <p class="text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </p>
        </div>
    </form>
</div>
@endsection --}}

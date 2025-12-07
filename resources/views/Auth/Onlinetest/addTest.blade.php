@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-7 card shadow mx-auto p-4">
            <h2 class="text-center text-success mb-3">Add Test</h2>

            @if (session('success'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('addTest.submit') }}" method="POST" class="form-group" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="technology">Select Technology</label>
                    <select name="technology_id" id="technology" class="form-select" required>
                        <option value="">-- Select Technology --</option>
                        @foreach ($technologies as $technology)
                            <option value="{{ $technology->id }}">{{ $technology->technology_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="mb-2">Select Questions</label>
                    <div id="question-container"></div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success">Add Test</button>
                </div>
            </form>
        </div>
    </div>
@endsection

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#technology').change(function() {
            let tech_id = $(this).val();
            $('#question-container').html('<p>Loading questions...</p>');

            if (tech_id) {
                $.ajax({
                    url: '/get-questions/' + tech_id,
                    type: 'GET',
                    success: function(data) {
                        let html = '';
                        if (data.length > 0) {
                            data.forEach(function(question) {
                                html += `<div class="form-check">
                                    <input class="form-check-input border-1 border border-dark" type="checkbox" name="questions[]" value="${question.id}" id="q${question.id}">
                                    <label class="form-check-label" for="q${question.id}">${question.question}</label>
                                </div>`;
                            });
                        } else {
                            html = '<p class="text-danger">No questions found for this technology.</p>';
                        }
                        $('#question-container').html(html);
                    },
                    error: function() {
                        $('#question-container').html('<p class="text-danger">Error loading questions.</p>');
                    }
                });
            } else {
                $('#question-container').html('');
            }
        });
    });
</script>

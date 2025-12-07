@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-7 card shadow mx-auto p-4">

            <h2 class="text-center text-success mb-3">Add Question  Answer</h2>
            @if(session('success'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>

            @endif
            <form action="{{ route('answer.submit') }}" method="post" class="form-group">
          @csrf
                  <label for="question_id">Select Question</label>
                  <select name="question_id" id="question_id" class="form-select mb-3">
                    <option value="">-----  Select Question  -----</option>
                    @foreach ($question as $question)
                    <option value="{{ $question->id }}">{{ $question->question }}</option>
                    @endforeach
                  </select>
                  <label for="answer">Add Answer</label>
                  <input type="text" name="answer" class="form-control mb-3">
                  <label for="correct">Answer Status</label>
                  <select name="correct" id="correct" class="form-select mb-3">
                    <option value="">--Select --</option>
                    <option value="1">Correct</option>
                    <option value="0">Incorrect</option>
                  </select>
               <div class="text-center"> <button type="submit" class="btn btn-success text-light">Submit</button></div>
            </form>
        </div>
    </div>
@endsection

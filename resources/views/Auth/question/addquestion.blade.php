@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-7 card shadow mx-auto p-4">

            <h2 class="text-center text-success mb-3">Add Questions</h2>
            @if(session('success'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>

            @endif
            <form action="{{ route('question.submit') }}" method="POST" enctype="multipart/form-data" >
                @csrf

                <div class="mb-3">
                    <label for="question" class="form-label">Question</label>
                    <input type="text" name="question" id="question" class="form-control" placeholder="Enter question">
                </div>

                <div class="mb-3">
                    <label for="summary" class="form-label">Summary</label>
                    <textarea name="summary" id="summary" class="form-control" rows="3" placeholder="Enter summary"></textarea>
                </div>

                <div class="mb-3">
                    <label for="tech_id" class="form-label">Technology</label>
                    <select name="tech_id" id="tech_id" class="form-select">
                        <option value="">-- Select Technology --</option>
                        @foreach ($technology as $technology )
                          <option value="{{ $technology->id }}"> {{ $technology->technology_name }}</option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image (Optional)</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="level" class="form-label">Level</label>
                    <select name="level" id="level" class="form-select">
                        <option value="">-- Select Level --</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">-- Select Status --</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>

        </div>
    </div>
@endsection

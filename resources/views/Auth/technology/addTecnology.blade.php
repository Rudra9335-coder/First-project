@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-5 card shadow mx-auto p-4">

            <h2 class="text-center text-success mb-3">Add Technology</h2>
            @if(session('success'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>

            @endif
            <form action="{{ route('technology.submit') }}" method="post" class="form-group">
          @csrf
                <label for="technology_name">Select Technology</label>
                <select name="technology_name" id="technology_name"  class="form-control mb-3">
                    <option value="">-- Select Technology ---</option>
                    <option value="Python">Python</option>
                    <option value="JavaScript">JavaScript</option>
                    <option value="PHP">PHP</option>
                    <option value="Laravel">Laravel</option>
                    <option value="MySQL">MySQL</option>
                </select>

                <label for="type">Select Type</label>
                <select name="type" id="type"  class="form-control mb-3">
                    <option value="">---  Select Type ---</option>
                    <option value="Database">Database</option>
                    <option value="Framework">Framework</option>
                    <option value="Programming Language">Programming Language</option>

                </select>
               <div class="text-center"> <button type="submit" class="btn btn-success text-light">Submit</button></div>
            </form>
        </div>
    </div>
@endsection

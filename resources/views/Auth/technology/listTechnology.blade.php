@extends('Auth.dashboard')

@section('main')
<div class="row my-5">
    <div class="col-sm-2 ms-auto">
        <a href="{{ route('technology') }}"><button class="btn btn-success text-light">+ Technology </button></a>
    </div>
</div>
<div class="row">
    {{-- Technology List --}}
    <table class="table mx-auto table-striped table-bordered border border-danger border-2 table-responsive-lg w-50">
       <thead>
        <tr><td colspan="3 " class="bg-success text-center text-light">Technology List</td></tr>
        
        <tr>
            <th>S.no:</th>
            <th>Technology</th>
            <th>Type</th>
        </tr>
       </thead>
        <tbody>
            @foreach ($technology as $technology)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $technology->technology_name }}</td>
                <td>{{ $technology->type }}</td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>

@endsection

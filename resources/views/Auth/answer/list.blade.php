@extends('Auth.dashboard')

@section('main')
<div class="row my-5">
    <div class="col-sm-2 ms-auto">
        <a href="{{ route('answer') }}"><button class="btn btn-success text-light">+ Answer </button></a>
    </div>
</div>
<div class="row">
    {{-- Technology List --}}
    <table class="table mx-auto text-center table-striped table-bordered border border-danger border-2 table-responsive-lg w-50">
       <thead>
        <tr><td colspan="3 " class="bg-success text-center text-light">Qusetion Answer List</td></tr>
        <tr>
           <th>Question id</th>
           <th>Answer</th>
           <th>Correct</th>
        </tr>
       </thead>
        <tbody>
           @foreach ( $answer as  $answer)
           <tr>
            <td>{{  $answer->question_id}}</td>
            <td>{{ $answer->answer }}</td>
            <td>{{ $answer->correct }}</td>
           </tr>

           @endforeach
        </tbody>
    </table>
</div>

@endsection

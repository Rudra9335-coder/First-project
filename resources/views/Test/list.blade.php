@extends('User.dashboard')

@section('main')
    <div class="card mx-auto text-center mt-4 col-sm-7" style="box-shadow: inset 0px 0px 10px 0px grey;">
    <div class="card-header text-dark fw-bold"><h2>Welcome {{ Auth::guard('student')->user()->name }} on Test Board</h2></div>


   <div class="card-body bg-secondary">
     <table class="table table-bordered table-striped  mx-auto">
        <thead>
            <tr>
                <th>Your Test on Which Technology </th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tests as $test)
                <tr>
                    <td class="text-info fw-bold"> {{ $test->technology->technology_name ?? 'Unknown Tech' }}</td>
                    <td>
                        @if (in_array($test->id, $takenTestIds))
                            <button class="btn btn-secondary  mx-auto" disabled>Attempted</button>
                        @else
                            <a href="{{ route('test.take', $test->id) }}">
                                <button class="btn btn-success  mx-auto">Start Test</button>
                            </a>
                        @endif
                    </td>
                </tr>
        </tbody>
    @empty
        <tr>
            <td colspan="2"><strong>No active tests available.</strong></td>
        </tr>
        @endforelse
    </table>
   </div>

    <div class="card-footer py-3 "></div>
    </div>
@endsection

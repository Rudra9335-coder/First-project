@extends('User.dashboard')

@section('main')
    <div class="col-sm-11 mx-auto mt-5 card shadow p-4">
        @if (!empty($response))
            <!-- Include SweetAlert -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Result Found',
                        text: 'You have not taken any test yet!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = "{{ route('user') }}"; // redirect as needed
                    });
                });
            </script>
        @else
            <h3 class="mb-4 text-center">Your Test Result</h3>
<table class="table table-stripped table-bordered border border-2 border-dark text-center">
    <thead>
        <tr>
            <th>S.no:</th>
            <th>Technology</th>
            <th>Total Questions</th>
            <th>Attempted:</th>
            <th>Unattempted:</th>
            <th>Correct:</th>
            <th>Incorrect:</th>
        </tr>
    </thead>

   <tbody>
    @foreach ($response as $index => $response)
        <tr>
            <td>{{ $index + 1 }}.</td>
            <td>{{ $response->test->technology->technology_name ?? 'N/A' }}</td>
            <td>{{ $response->total_questions }}</td>
            <td>{{ $response->attempted_questions }}</td>
            <td>{{ $response->unattempted_questions }}</td>
            <td>{{ $response->correct_answers }}</td>
            <td>{{ $response->incorrect_answers }}</td>
        </tr>
    @endforeach
</tbody>

</table>

        @endif
    </div>
@endsection

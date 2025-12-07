@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-2 ms-auto">
            <a href="{{ route('question') }}">
                <button class="btn btn-success text-light">+ Question</button>
            </a>
        </div>
    </div>

    <div class="row">
        <table class="table mx-auto table-striped table-bordered border border-danger border-2 table-responsive-lg w-75">
            <thead>
                <tr>
                    <td colspan="8" class="bg-success text-center text-light">Questions List</td>
                </tr>

                <tr>
                    <th>Q.no:</th>
                    <th>Tech ID</th>
                    <th>Question</th>
                    <th>Summary</th>
                    <th>Image</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($questions as $question)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $question->tech_id }}</td>
                        <td>{{ $question->question }}</td>
                        <td>{{ $question->summary }}</td>
                        <td>
                            @if ($question->image)
                                <img src="{{ asset($question->image) }}" alt="Image Not Found 😒" width="80"
                                    height="60">
                            @else
                                No Image
                            @endif
                        </td>
                        <td>{{ $question->level }}</td>

                        <td>
                            <span class="badge {{ $question->status ? 'bg-success' : 'bg-dark' }}">
                                {{ $question->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" class="status-toggle" data-id="{{$question->id}}" {{ $question->status?'checked':'' }} >
                                <span class="slider round"></span>
                            </label>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>

    $(document).ready(function () {
        $('.status-toggle').change(function () {
            const questionId = $(this).data('id');
            const isChecked = $(this).is(':checked');

            $.ajax({
                url: '/Questionstatus/' + questionId,
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: isChecked ? 1 : 0
                },
                success: function (response) {
                    const badge = $(this).closest('tr').find('.badge');
                    if (isChecked) {
                        badge.removeClass('bg-dark').addClass('bg-success').text('Active');
                    } else {
                        badge.removeClass('bg-success').addClass('bg-dark').text('Inactive');
                    }
                    alert(response.message);
                }.bind(this),
                error: function () {
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
@endsection



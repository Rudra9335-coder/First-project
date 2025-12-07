@extends('Auth.dashboard')

@section('main')
    <div class="row my-5">
        <div class="col-sm-2 ms-auto">
            <a href="{{ route('addTest') }}">
                <button class="btn btn-success text-light">+ Test</button>
            </a>
        </div>
    </div>


    <div class="row">
        <table class="table mx-auto table-striped table-bordered border border-danger border-2 table-responsive-lg w-100">
            <thead>
                <tr>
                    <td colspan="8" class="bg-success text-center text-light">test List</td>
                </tr>
                <tr>
                    <th>Test Id </th>
                    <th>Technology</th>
                    <th>Question</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tests as $test)
                    <tr>

                        <td>{{ $test->id }}</td>
                        <td>{{ $test->technology->technology_name ?? 'N/A' }}</td>
                        <td>
                            <ul>
                                @foreach ($test->questions as $question)
                                    <li>{{ $question->question }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <span class="badge {{ $test->status ? 'bg-success' : 'bg-dark' }}">
                                {{ $test->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" class="status-toggle" data-id="{{ $test->id }}"
                                    {{ $test->status ? 'checked' : '' }}>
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
        $(document).ready(function() {
            $('.status-toggle').change(function() {
                const checkbox = $(this); // Store reference
                const testId = checkbox.data('id');
                const isChecked = checkbox.is(':checked');

                $.ajax({
                    url: '/Teststatus/' + testId,
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: isChecked ? 1 : 0
                    },
                    success: function(response) {
                        const badge = checkbox.closest('tr').find('.badge');
                        if (isChecked) {
                            badge.removeClass('bg-dark').addClass('bg-success').text('Active');
                        } else {
                            badge.removeClass('bg-success').addClass('bg-dark').text('Inactive');
                        }
                        alert(response.message);
                    },
                    error: function() {
                        alert('Something went wrong!');
                        checkbox.prop('checked', !isChecked); // Revert checkbox if failed
                    }
                });
            });
        });
    </script>

@endsection

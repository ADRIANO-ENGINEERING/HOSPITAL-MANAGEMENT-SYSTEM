<h3>All Lab Tests</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Test Name</th>
            <th>Patient</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tests as $test)
        <tr>
            <td>{{ $test->id }}</td>
            <td>{{ $test->test_name }}</td>
            <td>{{ $test->patient->name ?? 'N/A' }}</td>
            <td>{{ $test->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

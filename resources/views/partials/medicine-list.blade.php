<div class="card mb-4">
    <div class="card-header">Medicine List</div>
    <div class="card-body">
        <ul>
            @foreach($medicines as $medicine)
                <li>{{ $medicine->name }} - {{ $medicine->quantity }} units</li>
            @endforeach
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Medicine Details</div>
    <div class="card-body">
        @foreach($medicines as $medicine)
            <div>
                <strong>{{ $medicine->name }}</strong><br>
                Quantity: {{ $medicine->quantity }}<br>
                Price: ${{ $medicine->price }}<br>
                Expiry Date: {{ $medicine->expiry_date }}
            </div>
            <hr>
        @endforeach
    </div>
</div>

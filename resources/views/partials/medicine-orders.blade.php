<div class="card mb-4">
    <div class="card-header">Medicine Orders</div>
    <div class="card-body">
        <ul>
            @foreach($orders as $order)
                <li>
                    Order #{{ $order->id }} - {{ $order->medicine_name }} ({{ $order->quantity }}) - Status: {{ $order->status }}
                </li>
            @endforeach
        </ul>
    </div>
</div>

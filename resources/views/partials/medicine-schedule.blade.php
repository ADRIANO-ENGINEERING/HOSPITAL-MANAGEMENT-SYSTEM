<div class="card mb-4">
    <div class="card-header">Medicine Schedule</div>
    <div class="card-body">
        <ul>
            @foreach($schedule as $item)
                <li>
                    {{ $item->medicine_name }} - {{ $item->time }} - {{ $item->dose }}
                </li>
            @endforeach
        </ul>
    </div>
</div>

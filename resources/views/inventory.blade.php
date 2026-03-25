@extends('layouts.app')

@section('title', 'Inventory')

@section('content')

<div class="container">

    <h2>Inventory & Pricing {{ $roomTypeId }}</h2>

    <!-- Tabs -->
    <div class="tabs">
        <a href="/inventory?room=1" class="{{ $roomTypeId == 1 ? 'active' : '' }}">Standard Room</a>
        <a href="/inventory?room=2" class="{{ $roomTypeId == 2 ? 'active' : '' }}">Deluxe Room</a>
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ROOM TYPE</th>
                <th>DATE</th>

                @for($i = 1; $i <= $maxAdults; $i++)
                    <th>{{ $i }} PERSON{{ $i > 1 ? 'S' : '' }}</th>
                @endfor
            </tr>
        </thead>

        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item['room_type'] }}</td>

                <td>
                    {{ $item['date'] }}<br>
                    <small>{{ $item['day'] }}</small>
                </td>

                @for($i = 1; $i <= $maxAdults; $i++)
                    <td>
                        @foreach($item['prices'][$i] as $plan)
                            <div>
                                <strong>{{ $plan['rate_plan'] }}</strong> :
                                ₹{{ number_format($plan['price']) }}
                            </div>
                        @endforeach
                    </td>
                @endfor

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
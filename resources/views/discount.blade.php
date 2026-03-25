@extends('layouts.app')

@section('title', 'Discount Configuration')

@section('content')

@foreach($result as $type => $discounts)

<div class="section">

    <div class="section-header" onclick="toggleSection('{{ $type }}')">
        <h3>{{ strtoupper(str_replace('_', ' ', $type)) }} DISCOUNTS</h3>
        <span>▼</span>
    </div>

    <p>
        @if($type == 'long_stay')
            Applied when the stay meets minimum night thresholds.
        @elseif($type == 'last_minute')
            Applied when check-in is within a specified number of days from today.
        @elseif($type == 'early_bird')
            Applied when booking is made in advance.
        @endif
    </p>

    <div id="{{ $type }}">

        <!-- Disabled Input Box -->
        <div class="card disabled" style="display:none;">
            <div>
                <label>
                    @if($type == 'long_stay') MIN NIGHTS
                    @elseif($type == 'last_minute') DAYS AHEAD
                    @else DAYS BEFORE CHECKIN
                    @endif
                </label>
                <input type="number" disabled>
            </div>

            <div>
                <label>DISCOUNT %</label>
                <input type="number" disabled>
            </div>
        </div>

        <!-- List -->
        @foreach($discounts as $item)
        <div class="list-item">
            <span class="badge">{{ $item['discount'] }}%</span>

            <span>
                Plan: {{ $item['rate_plan'] ?? '-' }} |

                @if($item['min_stay_days'])
                    {{ $item['min_stay_days'] }}+ nights
                @elseif($item['min_days_before_checkin'])
                    {{ $item['min_days_before_checkin'] }} days before check-in
                @else
                    -
                @endif
            </span>
        </div>
        @endforeach

    </div>

</div>

@endforeach

@endsection
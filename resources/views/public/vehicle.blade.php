@extends('layouts.app')
@section('title',$vehicle->brand.' '.$vehicle->model)
@section('content')
<section class="detail-section container">
    <div class="detail-image">
        @if($vehicle->image)
            <img src="{{ asset('storage/' . $vehicle->image) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
        @else
            <div class="car-placeholder large"><span>{{ strtoupper(substr($vehicle->brand,0,1)) }}</span></div>
        @endif
    </div>
    <div class="detail-content">
        <p class="eyebrow dark">{{ $vehicle->category }}</p><h1>{{ $vehicle->brand }} {{ $vehicle->model }}</h1><p class="detail-price"><strong>{{ number_format($vehicle->price_per_day,0) }}€</strong> / ditë</p>
        <div class="detail-specs"><div><span>Viti</span><strong>{{ $vehicle->year }}</strong></div><div><span>Transmisioni</span><strong>{{ $vehicle->transmission }}</strong></div><div><span>Karburanti</span><strong>{{ $vehicle->fuel }}</strong></div><div><span>Vendet</span><strong>{{ $vehicle->seats }}</strong></div></div>
        <p>{{ $vehicle->description ?: 'Automjet i mirëmbajtur dhe i gatshëm për udhëtimet tuaja.' }}</p>
        <form class="booking-form" method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
            @csrf<input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
            <h2>Rezervo këtë automjet</h2>
            @if($errors->any())<div class="alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            <div class="form-grid"><label>Emri<input name="first_name" value="{{ old('first_name') }}" required></label><label>Mbiemri<input name="last_name" value="{{ old('last_name') }}" required></label></div>
            <div class="form-grid"><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label><label>Telefoni<input type="tel" name="phone" value="{{ old('phone') }}" required></label></div>
            <div class="form-grid"><label>Data e marrjes<input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required></label><label>Data e kthimit<input type="date" name="end_date" value="{{ old('end_date') }}" min="{{ date('Y-m-d',strtotime('+1 day')) }}" required></label></div>
            <label>Shënime<textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>
            <button class="btn btn-primary full" type="submit">Dërgo kërkesën për rezervim</button>
        </form>
    </div>
</section>
@endsection

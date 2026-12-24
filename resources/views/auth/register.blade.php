@extends('layouts.app')
@section('title','Regjistrimi')
@section('content')
<section class="auth-section"><form class="auth-card" method="POST" action="{{ route('register.submit') }}">@csrf<h1>Krijo llogari</h1><p>Bëhuni pjesë e Gashi Rent.</p>@if($errors->any())<div class="alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif<label>Emri i plotë<input name="name" value="{{ old('name') }}" required></label><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label><label>Fjalëkalimi<input type="password" name="password" required></label><label>Konfirmo fjalëkalimin<input type="password" name="password_confirmation" required></label><button class="btn btn-primary full">Regjistrohu</button><p class="auth-switch">Keni llogari? <a href="{{ route('login') }}">Hyni</a></p></form></section>
@endsection

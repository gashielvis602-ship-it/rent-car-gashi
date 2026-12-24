@extends('layouts.app')
@section('title','Hyrja')
@section('content')
<section class="auth-section"><form class="auth-card" method="POST" action="{{ route('login.submit') }}">@csrf<h1>Mirë se u kthyet</h1><p>Hyni në llogarinë tuaj.</p>@if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif<label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label><label>Fjalëkalimi<input type="password" name="password" required></label><label class="check-label"><input type="checkbox" name="remember"> Më mbaj të kyçur</label><button class="btn btn-primary full">Hyr</button><p class="auth-switch">Nuk keni llogari? <a href="{{ route('register') }}">Regjistrohuni</a></p></form></section>
@endsection

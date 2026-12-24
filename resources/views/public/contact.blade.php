@extends('layouts.app')
@section('title','Kontakti — Gashi Rent')
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">NA KONTAKTONI</p><h1>Jemi këtu për ju</h1></div></section>
<section class="section container contact-grid"><div><h2>Informacioni i kontaktit</h2><p><strong>Adresa</strong><br>Prishtinë, Kosovë</p><p><strong>Telefoni</strong><br>+383 44 123 456</p><p><strong>Email</strong><br>info@gashi-rent.com</p></div><form class="booking-form" method="POST" action="{{ route('contact.send') }}">@csrf<label>Emri dhe mbiemri<input name="name" value="{{ old('name') }}" required></label><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label><label>Mesazhi<textarea name="message" rows="6" required>{{ old('message') }}</textarea></label><button class="btn btn-primary full">Dërgo mesazhin</button></form></section>
@endsection

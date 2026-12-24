@extends('admin.layout')
@section('title','Detajet e automjetit')
@section('content')
<div class="admin-heading"><div><p class="eyebrow dark">DETaje</p><h1>{{ $vehicle->brand }} {{ $vehicle->model }}</h1></div><a class="btn btn-primary" href="{{ route('admin.vehicles.edit',$vehicle) }}">Edito</a></div>
<section class="admin-table-card detail-admin"><p><strong>Targa:</strong> {{ $vehicle->plate_number }}</p><p><strong>Kategoria:</strong> {{ $vehicle->category }}</p><p><strong>Çmimi:</strong> {{ number_format($vehicle->price_per_day,2) }}€ / ditë</p><p><strong>Statusi:</strong> {{ $vehicle->is_available?'I disponueshëm':'I zënë' }}</p></section>
@endsection

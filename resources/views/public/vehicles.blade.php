@extends('layouts.app')
@section('title','Automjetet — Gashi Rent')
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">FLOTA NË disponueshmëri</p><h1>Gjeni automjetin ideal</h1></div></section>
<section class="section container">
    <form class="filter-bar" method="GET">
        <label>Kërko<input type="search" name="search" value="{{ request('search') }}" placeholder="Markë ose model"></label>
        <label>Kategoria<select name="category"><option value="">Të gjitha</option>@foreach($categories as $category)<option @selected(request('category')==$category)>{{ $category }}</option>@endforeach</select></label>
        <label>Transmisioni<select name="transmission"><option value="">Të gjitha</option><option @selected(request('transmission')=='Automatik')>Automatik</option><option @selected(request('transmission')=='Manual')>Manual</option></select></label>
        <label>Çmimi maksimal<input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="€"></label>
        <button class="btn btn-primary" type="submit">Filtro</button>
    </form>
    <div class="vehicle-grid">
        @forelse($vehicles as $vehicle)
        <article class="vehicle-card">
            <a href="{{ route('vehicles.show',$vehicle) }}" class="vehicle-image">
                @if($vehicle->image)
                    <img src="{{ asset('storage/'.$vehicle->image) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
                @else
                    <div class="car-placeholder"><span>{{ strtoupper(substr($vehicle->brand,0,1)) }}</span></div>
                @endif
                <span class="category-badge">{{ $vehicle->category }}</span>
            </a>
            <div class="vehicle-card-body"><h3>{{ $vehicle->brand }} {{ $vehicle->model }}</h3><p>{{ $vehicle->year }} · {{ $vehicle->transmission }}</p><div class="specs"><span>♙ {{ $vehicle->seats }} vende</span><span>◉ {{ $vehicle->fuel }}</span></div><div class="price-row"><p><strong>{{ number_format($vehicle->price_per_day,0) }}€</strong> / ditë</p><a class="btn btn-small" href="{{ route('vehicles.show',$vehicle) }}">Detaje</a></div></div>
        </article>
        @empty<div class="empty-state"><h2>Nuk u gjetën automjete</h2><p>Provoni filtre të tjera.</p></div>@endforelse
    </div>
    <div class="pagination">{{ $vehicles->links() }}</div>
</section>
@endsection

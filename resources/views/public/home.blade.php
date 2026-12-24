@extends('layouts.app')
@section('title','Rent a Car Gashi — Qira makine')
@section('content')
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow">UDHËTIMI JUAJ, MENYRËN TUAJ</p>
        <h1>Gjeni makinën e<br><em>duhur për udhëtimin tuaj</em></h1>
        <p>Flota moderne, çmime të qarta dhe shërbim që ju pret aty ku të jetë.</p>
        <form class="search-panel" action="{{ route('vehicles.index') }}" method="GET">
            <label><span>Marrja</span><input type="text" name="search" placeholder="Markë ose model"></label>
            <label><span>Kategoria</span><select name="category"><option value="">Të gjitha</option><option>Ekonomik</option><option>SUV</option><option>Luksoz</option><option>Business</option></select></label>
            <button class="btn btn-primary" type="submit">Kërko automjetet <span>→</span></button>
        </form>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><div><p class="eyebrow dark">FLOTA Jonë</p><h2>Automjete të disponueshme</h2></div><a class="text-link" href="{{ route('vehicles.index') }}">Shiko të gjitha →</a></div>
    <div class="vehicle-grid">
        @foreach($featured as $vehicle)
        <article class="vehicle-card">
            <a href="{{ route('vehicles.show',$vehicle) }}" class="vehicle-image">
                @if($vehicle->image)
                    <img src="{{ asset('storage/'.$vehicle->image) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
                @else
                    <div class="car-placeholder"><span>{{ strtoupper(substr($vehicle->brand,0,1)) }}</span></div>
                @endif
                <span class="category-badge">{{ $vehicle->category }}</span>
            </a>
            <div class="vehicle-card-body"><div><h3>{{ $vehicle->brand }} {{ $vehicle->model }}</h3><p>{{ $vehicle->year }} · {{ $vehicle->transmission }}</p></div><div class="specs"><span>♙ {{ $vehicle->seats }} vende</span><span>◉ {{ $vehicle->fuel }}</span></div><div class="price-row"><p><strong>{{ number_format($vehicle->price_per_day,0) }}€</strong> / ditë</p><a class="btn btn-small" href="{{ route('vehicles.show',$vehicle) }}">Rezervo</a></div></div>
        </article>
        @endforeach
    </div>
</section>
<section class="benefits"><div class="container benefits-grid"><div><span>01</span><h3>Çmime transparente</h3><p>Pa tarifa të fshehura. Gjithçka është e qartë që nga fillimi.</p></div><div><span>02</span><h3>Rezervim i shpejtë</h3><p>Zgjidhni makinën, datat dhe rezervoni në disa minuta.</p></div><div><span>03</span><h3>Shërbim 24/7</h3><p>Ekipa jonë është e gatshme për të ndihmuar gjatë gjithë udhëtimit.</p></div></div></section>
@endsection

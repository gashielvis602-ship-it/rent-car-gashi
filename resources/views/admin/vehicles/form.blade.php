@extends('admin.layout')

@section('title', ($vehicle->exists ? 'Edito' : 'Shto') . ' automjet')

@section('content')
@php
    $vehicleBrands = [
        'BMW' => ['Seria 5', 'Seria 3', 'X5'],
        'Mercedes-Benz' => ['GLE', 'C-Class', 'E-Class'],
        'Audi' => ['A6', 'A4', 'Q5'],
        'Volkswagen' => ['Golf 8', 'Passat', 'Tiguan'],
        'Škoda' => ['Superb', 'Octavia', 'Kodiaq'],
        'Toyota' => ['RAV4', 'Corolla', 'Camry'],
    ];
    $selectedBrand = old('brand', $vehicle->brand ?: 'BMW');
    $selectedModel = old('model', $vehicle->model);
@endphp
<div class="admin-heading">
    <div>
        <p class="eyebrow dark">MENAXHIM FLOTE</p>
        <h1>{{ $vehicle->exists ? 'Edito automjetin' : 'Shto automjet të ri' }}</h1>
    </div>
</div>

<form class="admin-form" method="POST" enctype="multipart/form-data"
    action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}">
    @csrf
    @if($vehicle->exists)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-grid">
        <label>Marka
            <select name="brand" id="vehicle-brand" required>
                @foreach(array_keys($vehicleBrands) as $brand)
                    <option value="{{ $brand }}" @selected($selectedBrand == $brand)>{{ $brand }}</option>
                @endforeach
            </select>
        </label>
        <label>Modeli
            <select name="model" id="vehicle-model" data-selected="{{ $selectedModel }}" required>
                @foreach($vehicleBrands[$selectedBrand] as $model)
                    <option value="{{ $model }}" @selected($selectedModel == $model)>{{ $model }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="form-grid">
        <label>Viti
            <input type="number" name="year" value="{{ old('year', $vehicle->year ?: date('Y')) }}" required>
        </label>
        <label>Kategoria
            <select name="category" required>
                @foreach(['Ekonomik', 'Business', 'Luksoz', 'SUV', 'Premium SUV'] as $category)
                    <option @selected(old('category', $vehicle->category) == $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="form-grid">
        <label>Transmisioni
            <select name="transmission" required>
                <option @selected(old('transmission', $vehicle->transmission) == 'Automatik')>Automatik</option>
                <option @selected(old('transmission', $vehicle->transmission) == 'Manual')>Manual</option>
            </select>
        </label>
        <label>Karburanti
            <select name="fuel" required>
                @foreach(['Benzinë', 'Dizel', 'Hibrid', 'Elektrik'] as $fuel)
                    <option @selected(old('fuel', $vehicle->fuel) == $fuel)>{{ $fuel }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="form-grid">
        <label>Numri i vendeve
            <input type="number" name="seats" value="{{ old('seats', $vehicle->seats ?: 5) }}" required>
        </label>
        <label>Çmimi për ditë (€)
            <input type="number" step="0.01" name="price_per_day" value="{{ old('price_per_day', $vehicle->price_per_day) }}" required>
        </label>
    </div>

    <div class="form-grid">
        <label>Targa
            <input name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
        </label>
        <label>Fotografia
            <input type="file" name="image_file" accept="image/*">
        </label>
    </div>

    <label>Përshkrimi
        <textarea name="description" rows="4">{{ old('description', $vehicle->description) }}</textarea>
    </label>
    <label class="check-label">
        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $vehicle->is_available))>
        Automjeti është i disponueshëm
    </label>

    <div class="form-actions">
        <a class="btn btn-secondary" href="{{ route('admin.vehicles.index') }}">Anulo</a>
        <button class="btn btn-primary">Ruaj automjetin</button>
    </div>
</form>
@endsection

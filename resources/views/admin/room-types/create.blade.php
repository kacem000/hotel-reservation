
@extends('layouts.admin')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Ajouter un type de chambre</h1>
        <p>Associez ce type à un hôtel.</p>
    </div>
</div>

<div class="admin-form-container">
    <form action="{{ route('admin.room-types.store') }}" method="POST">
        @csrf

        <div class="admin-form-group">
            <label for="hotel_id">Hôtel</label>
            <select name="hotel_id" id="hotel_id" required>
                <option value="">Choisir un hôtel</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}"
                        {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                        {{ $hotel->name }} - {{ $hotel->city }}
                    </option>
                @endforeach
            </select>
            @error('hotel_id') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="name">Nom du type</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name') }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="capacity">Capacité (personnes)</label>
            <input type="number" name="capacity" id="capacity"
                   min="1" value="{{ old('capacity', 1) }}" required>
            @error('capacity') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="price_per_night">Prix par nuit (DT)</label>
            <input type="number" name="price_per_night" id="price_per_night"
                   min="0" step="0.01" value="{{ old('price_per_night') }}" required>
            @error('price_per_night') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-actions">
            <a href="{{ route('admin.room-types.index') }}" class="cancel-btn">Annuler</a>
            <button type="submit" class="admin-btn">Enregistrer</button>
        </div>
    </form>
</div>
@endsection

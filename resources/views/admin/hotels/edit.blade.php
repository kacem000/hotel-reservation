
@extends('layouts.admin')

@section('title', 'Modifier un hôtel - StayEasy')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Modifier un hôtel</h1>
        <p>Modifiez les informations de {{ $hotel->name }}.</p>
    </div>
</div>

<div class="admin-form-container">

    <form action="{{ route('admin.hotels.update', $hotel) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="admin-form-group">
            <label for="name">Nom de l'hôtel</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $hotel->name) }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="city">Ville</label>
            <input type="text" id="city" name="city"
                   value="{{ old('city', $hotel->city) }}" required>
            @error('city') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="address">Adresse</label>
            <input type="text" id="address" name="address"
                   value="{{ old('address', $hotel->address) }}" required>
            @error('address') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="stars">Nombre d'étoiles</label>
            <select id="stars" name="stars" required>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}"
                        {{ old('stars', $hotel->stars) == $i ? 'selected' : '' }}>
                        {{ $i }} étoile(s)
                    </option>
                @endfor
            </select>
            @error('stars') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5">{{ old('description', $hotel->description) }}</textarea>
            @error('description') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label>Image actuelle</label>

            @if ($hotel->image)
                <img src="{{ asset('storage/' . $hotel->image) }}"
                     alt="{{ $hotel->name }}"
                     class="edit-hotel-image">
            @else
                <p>Aucune image enregistrée.</p>
            @endif
        </div>

        <div class="admin-form-group">
            <label for="image">Nouvelle image (facultatif)</label>
            <input type="file" id="image" name="image"
                   accept="image/jpeg,image/png,image/webp">
            @error('image') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-btn">Enregistrer les modifications</button>
            <a href="{{ route('admin.hotels.index') }}" class="cancel-btn">Annuler</a>
        </div>

    </form>

</div>

@endsection

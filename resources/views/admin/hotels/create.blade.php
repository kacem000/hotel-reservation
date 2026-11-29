
@extends('layouts.admin')

@section('title', 'Ajouter un hôtel - StayEasy')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Ajouter un hôtel</h1>
        <p>Remplissez les informations du nouvel hôtel.</p>
    </div>
</div>

<div class="admin-form-container">

    <form action="{{ route('admin.hotels.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="admin-form-group">
            <label for="name">Nom de l'hôtel</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="city">Ville</label>
            <input type="text" id="city" name="city"
                   value="{{ old('city') }}" required>
            @error('city') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="address">Adresse</label>
            <input type="text" id="address" name="address"
                   value="{{ old('address') }}" required>
            @error('address') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="stars">Nombre d'étoiles</label>
            <select id="stars" name="stars" required>
                <option value="">Choisir</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('stars') == $i ? 'selected' : '' }}>
                        {{ $i }} étoile(s)
                    </option>
                @endfor
            </select>
            @error('stars') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
            @error('description') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-group">
            <label for="image">Image de l'hôtel</label>
            <input type="file" id="image" name="image"
                   accept="image/jpeg,image/png,image/webp">
            @error('image') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-btn">Enregistrer</button>
            <a href="{{ route('admin.hotels.index') }}" class="cancel-btn">Annuler</a>
        </div>

    </form>

</div>

@endsection

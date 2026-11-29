
@extends('layouts.admin')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Modifier une chambre</h1>
        <p>Chambre numéro {{ $room->room_number }}.</p>
    </div>
</div>

<div class="admin-form-container">
    <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-form-group">
            <label for="room_type_id">Type de chambre</label>
            <select name="room_type_id" id="room_type_id" required>
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}"
                        {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                        {{ $type->hotel->name }} — {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @error('room_type_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-group">
            <label for="room_number">Numéro de chambre</label>
            <input type="text" name="room_number" id="room_number"
                   value="{{ old('room_number', $room->room_number) }}" required>
            @error('room_number')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-group">
            <label for="floor">Étage</label>
            <input type="number" name="floor" id="floor"
                   value="{{ old('floor', $room->floor) }}">
            @error('floor')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-group">
            <label for="status">Statut</label>
            <select name="status" id="status" required>
                <option value="active"
                    {{ old('status', $room->status) == 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="maintenance"
                    {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>
            @error('status')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-actions">
            <a href="{{ route('admin.rooms.index') }}" class="cancel-btn">
                Annuler
            </a>
            <button type="submit" class="admin-btn">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection


@extends('layouts.app')

@section('content')
<section class="reservation-page">
    <div class="container">
        <div class="reservation-heading">
            <h1>Réserver une chambre</h1>
            <p>Choisissez votre hôtel et vos dates de séjour.</p>
        </div>

        <div class="reservation-form-container">
            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf

                <div class="reservation-form-group">
                    <label for="hotel_id">Hôtel</label>
                    <select name="hotel_id" id="hotel_id" required>
                        <option value="">Choisir un hôtel</option>

                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}"
                                {{ (string) $selectedHotelId === (string) $hotel->id ? 'selected' : '' }}>
                                {{ $hotel->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('hotel_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="reservation-form-group">
                    <label for="room_type_id">Type de chambre</label>
                    <select name="room_type_id" id="room_type_id" required>
                        <option value="">Choisir d'abord un hôtel</option>
                    </select>
                    @error('room_type_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="reservation-dates">
                    <div class="reservation-form-group">
                        <label for="check_in">Date d'arrivée</label>
                        <input type="date" name="check_in" id="check_in"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('check_in') }}" required>
                        @error('check_in')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="reservation-form-group">
                        <label for="check_out">Date de départ</label>
                        <input type="date" name="check_out" id="check_out"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               value="{{ old('check_out') }}" required>
                        @error('check_out')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="reservation-form-group">
                    <label for="guests">Nombre de personnes</label>
                    <input
                        type="number"
                        name="guests"
                        id="guests"
                        min="1"
                        value="{{ old('guests', 1) }}"
                        required
                    >
                    @error('guests')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="reservation-submit-btn">
                    Confirmer la réservation
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')

<script>
    const hotels = @json($hotelData);
    const selectedRoomTypeId = @json($selectedRoomTypeId);

    const hotelSelect = document.getElementById('hotel_id');
    const roomTypeSelect = document.getElementById('room_type_id');
    const guestsInput = document.getElementById('guests');


    console.log('hotelSelect:', hotelSelect);
console.log('roomTypeSelect:', roomTypeSelect);
console.log('guestsInput:', guestsInput);



    function updateRoomTypes() {
    const hotelId = hotelSelect.value;

    roomTypeSelect.innerHTML = '<option value="">Choisir un type</option>';

    const selectedHotel = hotels.find(
        hotel => String(hotel.id) === String(hotelId)
    );

    if (!selectedHotel) {
        guestsInput.removeAttribute('max');
        return;
    }

    selectedHotel.room_types.forEach(type => {
        const option = document.createElement('option');

        option.value = type.id;
        option.textContent =
            `${type.name} - ${type.price} DT / nuit (${type.capacity} personne(s))`;

        option.dataset.capacity = type.capacity;

        // Préselectionner le type de chambre choisi
        const roomTypeToSelect = selectedRoomTypeId || @json(old('room_type_id'));

        if (String(type.id) === String(roomTypeToSelect)) {
            option.selected = true;
        }

        roomTypeSelect.appendChild(option);
    });

    updateCapacity();
}

    function updateCapacity() {
        const option = roomTypeSelect.selectedOptions[0];

        if (!option || !option.dataset.capacity) {
            guestsInput.removeAttribute('max');
            return;
        }

        guestsInput.max = option.dataset.capacity;

        if (Number(guestsInput.value) > Number(guestsInput.max)) {
            guestsInput.value = guestsInput.max;
        }
    }

    hotelSelect.addEventListener('change', updateRoomTypes);
    roomTypeSelect.addEventListener('change', updateCapacity);

    updateRoomTypes();
</script>

@endpush

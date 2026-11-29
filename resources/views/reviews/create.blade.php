 @extends('layouts.app')

@section('content')
<section class="reservation-page">
    <div class="container">

        <div class="reservation-heading">
            <h1>Donner votre avis</h1>
            <p>Partagez votre expérience avec les autres voyageurs.</p>
        </div>

        <div class="reservation-form-container">

            <h3>{{ $reservation->room->roomType->hotel->name }}</h3>

            <p>
                Séjour du {{ $reservation->check_in }}
                au {{ $reservation->check_out }}
            </p>

            <form action="{{ route('reviews.store', $reservation) }}" method="POST">
                @csrf

                <div class="reservation-form-group">
                    <label for="rating">Votre note</label>

                    <select name="rating" id="rating" required>
                        <option value="">Choisir une note</option>

                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}"
                                {{ old('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} / 5 étoiles
                            </option>
                        @endfor
                    </select>

                    @error('rating')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="reservation-form-group">
                    <label for="comment">Votre commentaire (facultatif)</label>

                    <textarea
                        name="comment"
                        id="comment"
                        rows="5"
                        maxlength="1000"
                        placeholder="Racontez votre expérience...">{{ old('comment') }}</textarea>

                    @error('comment')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="reservation-submit-btn">
                    Publier mon avis
                </button>

            </form>
        </div>
    </div>
</section>
@endsection
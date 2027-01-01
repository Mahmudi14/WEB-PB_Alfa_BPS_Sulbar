@php

$editing = isset($player) && $player?->exists;

$gender = old(
'gender',
$editing ? $player->gender : 'L'
);

$activeSeason = \App\Models\Season::activeOrNull();

$defaultInitialScore = $activeSeason->initial_score ?? 0;

@endphp

<form class="player-form" method="POST" action="{{ $editing
        ? route('players.update', $player)
        : route('players.store') }}" data-single-submit>

    @csrf

    @if($editing)
    @method('PUT')
    @endif


    {{-- VALIDASI --}}

    @if($errors->any())

    <div class="player-form__alert" role="alert">

        <strong>
            Periksa kembali data pemain.
        </strong>

        <ul>

            @foreach($errors->all() as $message)

            <li>{{ $message }}</li>

            @endforeach

        </ul>

    </div>

    @endif


    {{-- DATA PEMAIN --}}

    <div class="player-form__grid">


        {{-- NAMA PEMAIN --}}

        <div class="player-field">

            <label for="player-name">

                Nama Pemain
                <span class="player-required">*</span>

            </label>

            <input id="player-name" type="text" name="name" value="{{ old(
                    'name',
                    $editing ? $player->name : ''
                ) }}" placeholder="Nama lengkap pemain" maxlength="255" autocomplete="name" required autofocus>

        </div>


        {{-- EMAIL --}}

        <div class="player-field">

            <label for="player-email">

                Email Pemain

                <span class="player-optional">
                    Opsional
                </span>

            </label>

            <input id="player-email" type="email" name="email" value="{{ old(
                    'email',
                    $editing ? $player->email : ''
                ) }}" placeholder="contoh@email.com" maxlength="255" autocomplete="email">

            <small>
                Isi jika pemain membutuhkan akun login.
            </small>

        </div>


        {{-- JENIS KELAMIN --}}

        <fieldset class="player-field player-gender">

            <legend>

                Jenis Kelamin
                <span class="player-required">*</span>

            </legend>

            <div class="player-gender__options">

                <label class="player-gender__option">

                    <input type="radio" name="gender" value="L" @checked($gender==='L' ) required>

                    <span>Laki-laki</span>

                </label>


                <label class="player-gender__option">

                    <input type="radio" name="gender" value="P" @checked($gender==='P' ) required>

                    <span>Perempuan</span>

                </label>

            </div>

        </fieldset>


        {{-- SKOR AWAL --}}

        <div class="player-field">

            <label for="player-score">

                Skor Awal Musim

            </label>

            <input id="player-score" type="number"
                value="{{ $editing ? $player->initial_score : $defaultInitialScore }}" readonly>
            <small>{{ $editing ? 'Skor awal tidak dapat diubah per pemain. Koreksi standar hanya melalui Manajemen
                Musim.' : 'Skor awal otomatis mengikuti standar musim.' }}</small>

        </div>

    </div>


    {{-- INFORMASI AKUN --}}

    @if($editing && $player->email)

    <p class="player-form__note">

        Mengosongkan email akan menonaktifkan akses login
        akun pemain yang terhubung, tanpa menghapus
        data pemain.

    </p>

    @endif


    {{-- TOMBOL --}}

    <div class="player-form__actions">

        <button type="submit" class="player-form__submit">

            {{ $editing
            ? 'Simpan Perubahan'
            : 'Simpan Pemain' }}

        </button>


        <a href="{{ route('players.index') }}" class="player-form__cancel">

            Batal

        </a>

    </div>

</form>
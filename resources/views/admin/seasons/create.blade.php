@extends('layouts.admin')
@section('title','Buat Musim - Admin PB Alfa')
@section('page_title','Buat Musim')
@section('content')
<div class="adm-page pb-season-page">
    @include('admin.seasons._header',['heading'=>'BUAT','accent'=>'MUSIM.','subheading'=>'CREATE','description'=>'Tentukan
    periode kompetisi berikutnya.','actionLabel'=>'Kembali','actionUrl'=>route('admin.seasons.index')])
    @include('admin.seasons._errors')
    @if($minDate !== null && $minDate > $todayDate)
    <section class="adm-card pb-season-card">
        <h3>Musim baru belum dapat dibuat</h3>
        <div class="pb-season-note pb-season-note--warn" role="status">
            Musim sebelumnya telah berakhir. Musim berikutnya paling cepat dimulai pada
            <strong>{{ \Illuminate\Support\Carbon::parse($minDate)->format('d/m/Y') }}</strong>.
            Tanggal mulai tidak boleh berada di masa depan.
        </div>
        <p>Silakan kembali pada tanggal tersebut. Ranking dan hasil musim sebelumnya tetap tersimpan.</p>
        <div class="pb-season-buttons"><a class="adm-btn adm-btn--secondary"
                href="{{ route('admin.seasons.index') }}">Kembali ke Daftar Musim</a></div>
    </section>
    @else
    <form class="adm-card pb-season-card" method="POST" action="{{ route('admin.seasons.store') }}" data-single-submit>
        @csrf
        <input type="hidden" name="expected_latest_id" value="{{ old('expected_latest_id',$latest?->id ?? 0) }}">
        <h3>Informasi Musim Baru</h3>
        <div class="pb-season-fields">
            <div class="adm-field pb-season-full"><label for="name">Nama Musim *</label><input class="adm-input"
                    type="text" id="name" name="name" maxlength="255" value="{{ old('name','Musim '.today()->year) }}"
                    required></div>
            <div class="adm-field"><label for="starts_on">Tanggal Mulai *</label><input class="adm-input" type="date"
                    id="starts_on" name="starts_on" value="{{ old('starts_on',$todayDate) }}" @if($minDate)
                    min="{{ $minDate }}" @endif max="{{ $todayDate }}" required></div>
            <div class="adm-field"><label for="initial_score">Skor Awal Pemain *</label><input class="adm-input"
                    type="number" id="initial_score" name="initial_score"
                    value="{{ old('initial_score',$latest?->initial_score ?? 1000) }}" min="-999999" max="999999"
                    step="1" required></div>
        </div>
        <p>Tanggal mulai boleh sama dengan tanggal akhir musim sebelumnya. Hasil lama tetap mengikuti identitas musim
            asalnya.</p>
        <h3>Aturan Poin Ranking</h3>
        <p>Nilai awal mengikuti musim sebelumnya. Atur sebelum musim dimulai.</p>
        @include('admin.seasons._points',['editing'=>true])
        <div class="pb-season-note"><strong>Dampak pembuatan musim</strong><br>Skor awal seluruh pemain diatur ulang,
            termasuk pemain nonaktif. Statistik musim baru dimulai dari nol; ranking, prestasi, hasil dan statistik
            sepanjang masa tetap tersimpan. Turnamen yang berjalan tidak direset.</div>
        <div class="pb-season-buttons"><a class="adm-btn adm-btn--secondary"
                href="{{ route('admin.seasons.index') }}">Batal</a><button type="submit"
                class="adm-btn adm-btn--primary">Buat &amp; Mulai Musim</button></div>
    </form>
    @endif
</div>
@endsection
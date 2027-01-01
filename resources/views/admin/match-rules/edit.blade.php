@extends('layouts.admin')

@section('title', 'Edit Aturan Pertandingan - Admin PB Alfa')
@section('page_title', 'Edit Aturan Pertandingan')

@section('content')
<div class="adm-page pb-rules-page">
    @include('admin.match-rules._header', ['editing' => true])

    <form method="POST" action="{{ route('admin.match-rules.update') }}" class="pb-rules-form" data-single-submit
        data-confirm="Perubahan ini menghitung ulang Ranking Global musim berjalan. Arsip musim yang ditutup tidak berubah. Lanjutkan?"
        data-confirm-title="Simpan Aturan Pertandingan" data-confirm-text="Ya, Simpan">
        @csrf
        @method('PUT')

        <section class="adm-card pb-rules-card">
            <div class="pb-rules-heading">
                <h3>Edit Poin Ranking Global</h3>
                <p>Masukkan nilai poin untuk setiap hasil pertandingan.</p>
            </div>
            @include('admin.match-rules._points', ['editing' => true])
        </section>

        @include('admin.match-rules._info', ['editing' => true])

        <div class="pb-rules-actions">
            <a href="{{ route('admin.match-rules.index') }}" class="adm-btn adm-btn--secondary">Batal</a>
            <button type="submit" class="adm-btn adm-btn--primary">Simpan Aturan</button>
        </div>
    </form>
</div>
@endsection
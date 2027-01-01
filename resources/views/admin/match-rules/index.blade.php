@extends('layouts.admin')

@section('title', 'Aturan Pertandingan - Admin PB Alfa')
@section('page_title', 'Aturan Pertandingan')

@section('content')
<div class="adm-page pb-rules-page">
    @include('admin.match-rules._header', ['editing' => false])

    <section class="adm-card pb-rules-card">
        <div class="pb-rules-heading">
            <h3>Poin Ranking Global</h3>
            <p>{{ \App\Models\Season::activeOrNull() ? 'Aturan poin yang berlaku pada musim berjalan.' : 'Tidak ada
                musim aktif. Aturan terakhir hanya dapat dilihat.' }}</p>
        </div>
        @include('admin.match-rules._points', ['editing' => false])
    </section>

    @include('admin.match-rules._info', ['editing' => false])
</div>
@endsection
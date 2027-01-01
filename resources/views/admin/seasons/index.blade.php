@extends('layouts.admin')
@section('title', 'Manajemen Musim - Admin PB Alfa')
@section('page_title', 'Manajemen Musim')
@section('content')
<div class="adm-page pb-season-page">
    @include('admin.seasons._header', ['heading'=>'MANAJEMEN','accent'=>'MUSIM.','description'=>'Kelola periode
    kompetisi dan arsip ranking.','actionLabel'=>'Buat
    Musim','actionIcon'=>'plus','actionUrl'=>route('admin.seasons.create'),'actionDisabled'=>$activeSeason !==
    null,'actionReason'=>'Akhiri musim aktif terlebih dahulu'])
    @include('admin.seasons._errors')
    <section class="pb-season-summary" aria-label="Ringkasan musim">
        <div class="pb-season-metric"><small>Total Musim</small><strong>{{ $total }}</strong></div>
        <div class="pb-season-metric"><small>Musim Aktif</small><strong>{{ $activeSeason ? 1 : 0 }}</strong></div>
        <div class="pb-season-metric"><small>Berakhir</small><strong>{{ $closedCount }}</strong></div>
    </section>
    @if($activeSeason)<div class="pb-season-note">Musim aktif: <strong>{{ $activeSeason->name }}</strong>. Akhiri
        melalui Detail Musim sebelum membuat musim baru.</div>
    @else<div class="pb-season-note">Tidak ada musim aktif. Musim baru dapat dibuat.</div>@endif
    <section class="adm-card pb-season-card">
        <div class="pb-season-card__head">
            <h3>Daftar Musim</h3>
            <p>{{ $total }} musim · Terbaru dahulu</p>
        </div>
        <span class="pb-season-scroll-hint">Geser tabel ke samping untuk melihat seluruh kolom.</span>
        <div class="pb-season-table-wrap" tabindex="0" aria-label="Daftar musim, dapat digeser">
            <table class="pb-season-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Musim</th>
                        <th>Periode</th>
                        <th>Skor Awal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seasons as $season)
                    <tr>
                        <td>{{ $seasons->firstItem()+$loop->index }}</td>
                        <td><strong>{{ $season->name }}</strong></td>
                        <td class="pb-nowrap">{{ $season->starts_on?->format('d/m/Y') ?? 'Riwayat awal' }} – {{
                            $season->ends_on?->format('d/m/Y') ?? ($season->isActive() ? 'Sekarang' : '—') }}</td>
                        <td class="pb-nowrap">{{ $season->initial_score !== null ?
                            number_format($season->initial_score,0,',','.') : 'Per pemain' }}</td>
                        <td><span
                                class="pb-season-status {{ $season->isActive() ? 'pb-season-status--active' : '' }}">{{
                                $season->isActive() ? 'Aktif' : ($season->closed_at ? 'Berakhir' : 'Periksa data')
                                }}</span></td>
                        <td><a class="adm-btn adm-btn--secondary"
                                href="{{ route('admin.seasons.show',$season) }}">Detail</a></td>
                    </tr>
                    @empty<tr>
                        <td colspan="6" class="pb-empty">Belum ada musim.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $seasons->links() }}
    </section>
</div>
@endsection
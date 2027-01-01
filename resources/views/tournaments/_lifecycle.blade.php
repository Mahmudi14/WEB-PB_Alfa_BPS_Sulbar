@php
$adminContext = $adminContext ?? false;
$lifecycleCanManage = $lifecycleCanManage ?? false;
$cancelled = $tournament->status === 'cancelled';
$canCancel = $lifecycleCanManage && $tournament->canBeCancelled();
$canDelete = $lifecycleCanManage && \App\Models\Season::activeOrNull() && $tournament->canBeDeleted();
@endphp

@if($cancelled || $canCancel || $canDelete)
@once
@push('styles')
<style>
    .pb-lifecycle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .pb-lifecycle__text {
        min-width: 0;
    }

    .pb-lifecycle__text h3 {
        margin: 0 0 5px;
        font-size: 15px;
        color: #173B5A;
    }

    .pb-lifecycle__text p {
        margin: 0;
        color: #63788A;
        font-size: 12px;
        line-height: 1.55;
    }

    .pb-lifecycle--locked {
        background: #FFF8ED;
        border: 1px solid #F3DFBC;
    }

    .pb-lifecycle--locked .pb-lifecycle__text h3 {
        color: #97611B;
    }

    .pb-lifecycle__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }

    .pb-lifecycle__actions form {
        margin: 0;
    }

    .pb-lifecycle__button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 13px;
        border: 1px solid #E9C7C7;
        border-radius: 9px;
        background: #FFF1F1;
        color: #AB3838;
        font: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .pb-lifecycle__button:hover {
        background: #FDE2E2;
        border-color: #C54B4B;
    }

    .pb-lifecycle__button:focus-visible {
        outline: 2px solid #C54B4B;
        outline-offset: 3px;
    }

    .pb-lifecycle__button:disabled {
        opacity: .6;
        cursor: wait;
    }

    .pb-lifecycle__button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    @media(max-width:680px) {
        .pb-lifecycle {
            align-items: stretch;
            flex-direction: column;
            gap: 12px;
        }

        .pb-lifecycle__actions,
        .pb-lifecycle__actions form,
        .pb-lifecycle__button {
            width: 100%;
        }
    }
</style>
@endpush
@endonce

<section
    class="{{ $adminContext ? 'adm-card' : 'tr-panel' }} pb-lifecycle {{ $cancelled ? 'pb-lifecycle--locked' : '' }}">
    <div class="pb-lifecycle__text">
        @if($cancelled)
        <h3>Turnamen dihentikan permanen</h3>
        <p>Hasil yang sudah tercatat tetap tersimpan. Pertandingan tidak dapat dilanjutkan atau diedit. Tidak ada gelar
            juara dari turnamen ini.</p>
        @elseif($canCancel)
        <h3>Pengelolaan Turnamen</h3>
        <p>Hentikan kompetisi tanpa menghapus hasil pertandingan yang sudah tercatat.</p>
        @else
        <h3>Pengelolaan Turnamen</h3>
        <p>Turnamen belum memiliki hasil pertandingan dan dapat dihapus.</p>
        @endif
    </div>

    @unless($cancelled)
    <div class="pb-lifecycle__actions">
        @if($canCancel)
        <form method="POST" action="{{ route('tournaments.cancel', $tournament) }}" data-single-submit
            data-confirm="Turnamen {{ $tournament->name }} akan dihentikan permanen. Hasil pertandingan, kontribusi ranking, statistik, dan kas kok tetap tercatat. Turnamen tidak dapat dilanjutkan kembali."
            data-confirm-title="Hentikan Turnamen?" data-confirm-text="Ya, Hentikan">
            @csrf
            @method('PATCH')
            @if($adminContext)
            <input type="hidden" name="return_to" value="admin">
            @endif
            <button type="submit" class="pb-lifecycle__button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <rect x="9" y="9" width="6" height="6" rx=".8" />
                </svg>
                Hentikan Turnamen
            </button>
        </form>
        @endif

        @if($canDelete)
        <form method="POST"
            action="{{ route($adminContext ? 'admin.tournaments.destroy' : 'tournaments.destroy', $tournament) }}"
            data-single-submit
            data-confirm="Hapus turnamen {{ $tournament->name }} beserta jadwal yang belum memiliki hasil?"
            data-confirm-title="Hapus Turnamen?" data-confirm-text="Ya, Hapus">
            @csrf
            @method('DELETE')
            <button type="submit" class="pb-lifecycle__button">Hapus Turnamen</button>
        </form>
        @endif
    </div>
    @endunless
</section>
@endif
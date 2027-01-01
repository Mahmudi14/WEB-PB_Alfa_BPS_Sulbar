@extends('layouts.app')

@section('title', 'Kas - PB Alfa')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/cash.css') }}?v={{ filemtime(public_path('assets/css/cash.css')) }}">
<style>
    /* Filter kas publik - custom dropdown dan layout responsif */
    .site-main .cash-page {
        gap: 12px;
    }

    .site-main .cash-page .cash-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: end;
        gap: 10px;
        min-width: 0;
    }

    .site-main .cash-page .cash-filter {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.15fr) minmax(0, 1fr) auto;
        align-items: end;
        gap: 9px;
        min-width: 0;
        width: 100%;
    }

    .site-main .cash-page .cash-filter__field {
        display: grid;
        gap: 5px;
        min-width: 0;
    }

    .site-main .cash-page .cash-filter__field>label,
    .site-main .cash-page .cash-filter__label {
        color: #284e6d;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.3;
        white-space: normal;
    }

    /* Samakan tipografi dan ikon pencarian dengan Ranking Pemain. */
    .site-main .cash-page .cash-filter__search-control input {
        height: 44px;
        min-height: 44px;
        padding: 11px 48px 11px 15px;
        border: 1.5px solid #cbd9e6;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
    }

    .site-main .cash-page .cash-filter__search-control input::placeholder {
        color: #757575;
        font-weight: 600;
        opacity: 1;
    }

    .site-main .cash-page .cash-filter__search-control input:focus {
        border-color: #1769aa;
        box-shadow: 0 0 0 4px rgba(23, 105, 170, .1);
    }

    .site-main .cash-page .cash-filter__search-control input::-webkit-search-cancel-button {
        display: none;
    }

    .site-main .cash-page .cash-filter__search-control svg {
        top: 50%;
        left: auto;
        right: 16px;
        width: 19px;
        height: 19px;
        color: #1769aa;
        transform: translateY(-50%);
    }

    .cash-filter-dropdown {
        position: relative;
        min-width: 0;
    }

    .cash-filter-dropdown[open] {
        z-index: 25;
    }

    .cash-filter-dropdown__trigger {
        display: flex;
        align-items: center;
        gap: 7px;
        width: 100%;
        height: 44px;
        min-width: 0;
        padding: 7px 9px;
        border: 1px solid #c9dbea;
        border-radius: 10px;
        background: linear-gradient(120deg, #fff, #edf5fb);
        color: #173b5a;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.3;
        cursor: pointer;
        list-style: none;
    }

    .cash-filter-dropdown__trigger::-webkit-details-marker {
        display: none;
    }

    .cash-filter-dropdown__trigger::marker {
        content: "";
    }

    .cash-filter-dropdown__trigger:hover,
    .cash-filter-dropdown[open] .cash-filter-dropdown__trigger {
        border-color: #1769aa;
    }

    .cash-filter-dropdown__trigger:focus-visible,
    .cash-filter-dropdown__option:focus-visible {
        outline: 2px solid #1769aa;
        outline-offset: -2px;
    }

    .cash-filter-dropdown__icon {
        display: grid;
        place-items: center;
        flex: 0 0 24px;
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: linear-gradient(135deg, #1769aa, #124c7c);
        color: #fff;
    }

    .cash-filter-dropdown__icon svg {
        width: 15px;
        height: 15px;
    }

    .cash-filter-dropdown__value {
        flex: 1;
        min-width: 0;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .cash-filter-dropdown__arrow {
        display: grid;
        place-items: center;
        flex: 0 0 23px;
        width: 23px;
        height: 23px;
        border: 1px solid #d5e3ef;
        border-radius: 6px;
        background: #e4eff8;
        color: #1769aa;
    }

    .cash-filter-dropdown__arrow svg {
        width: 14px;
        height: 14px;
        transition: transform .2s ease;
    }

    .cash-filter-dropdown[open] .cash-filter-dropdown__arrow svg {
        transform: rotate(180deg);
    }

    .cash-filter-dropdown__menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 26;
        display: grid;
        gap: 3px;
        max-height: 240px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 5px;
        border: 1px solid #d5e3ef;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(9, 37, 67, .14);
    }

    .cash-filter-dropdown:not([open]) .cash-filter-dropdown__menu {
        display: none;
    }

    .cash-filter-dropdown__option {
        display: flex;
        align-items: center;
        gap: 5px;
        min-height: 40px;
        padding: 8px;
        border: 1px solid transparent;
        border-radius: 7px;
        color: #173b5a;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.3;
        text-decoration: none;
    }

    .cash-filter-dropdown__option span {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .cash-filter-dropdown__option svg {
        flex: 0 0 15px;
        width: 15px;
        height: 15px;
    }

    .cash-filter-dropdown__option:hover,
    .cash-filter-dropdown__option.is-selected {
        background: #e8f2fa;
        color: #1769aa;
        text-decoration: none;
    }

    .cash-filter-dropdown__option.is-selected {
        font-weight: 800;
        border-color: #d2e5f3;
    }

    .cash-filter-dropdown__trigger--disabled {
        background: #f1f4f7;
        color: #63778a;
        cursor: not-allowed;
    }

    .site-main .cash-page .cash-filter__actions {
        display: flex;
        align-items: end;
        min-width: 0;
        gap: 7px;
    }

    .site-main .cash-page .cash-filter__submit,
    .site-main .cash-page .cash-filter__reset,
    .site-main .cash-page .cash-add {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        min-height: 44px;
        height: 44px;
        padding: 8px 12px;
        font-size: 12px;
        border-radius: 10px;
        white-space: nowrap;
    }

    .site-main .cash-page .cash-add {
        justify-self: end;
        margin: 0;
    }

    @media (min-width: 1150px) {
        .site-main .cash-page .cash-toolbar--manage {
            grid-template-columns: minmax(0, 1fr) auto;
        }
    }

    @media (max-width: 800px) {
        .site-main .cash-page .cash-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .site-main .cash-page .cash-filter__search {
            grid-column: 1 / -1;
        }

        .site-main .cash-page .cash-filter__actions {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .site-main .cash-page .cash-filter__submit,
        .site-main .cash-page .cash-filter__reset,
        .site-main .cash-page .cash-add {
            width: 100%;
        }

        .site-main .cash-page .cash-add {
            grid-row: 1;
            justify-self: stretch;
        }

        .site-main .cash-page .cash-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .site-main .cash-page .cash-summary__card--balance {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 480px) {
        .cash-filter-dropdown__icon {
            display: none;
        }

        .site-main .cash-page .cash-summary__card {
            padding: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .cash-filter-dropdown__arrow svg {
            transition: none;
        }
    }

    @media (max-width: 360px) {

        .site-main .cash-page .cash-filter__field>label,
        .site-main .cash-page .cash-filter__label {
            font-size: 10px;
        }

        .cash-filter-dropdown__trigger {
            padding-inline: 7px;
            gap: 4px;
            font-size: 11px;
        }

        .cash-filter-dropdown__arrow {
            width: 20px;
            height: 20px;
            flex-basis: 20px;
        }
    }

    /* ==================================================
       COMPACT SMART ROW - khusus riwayat kas publik
       Desktop: 5 kolom. Mobile: tanggal di bawah keterangan.
       ================================================== */
    .site-main .cash-page .cash-table {
        gap: 4px;
    }

    .site-main .cash-page .cash-row {
        grid-template-columns: 32px 105px minmax(0, 1fr) 150px;
        gap: 8px;
    }

    .site-main .cash-page .cash-row--manage {
        grid-template-columns: 32px 105px minmax(0, 1fr) 150px 78px;
    }

    .site-main .cash-page .cash-row--head {
        padding: 5px 9px 7px;
        border-left: 2px solid transparent;
        border-right: 1px solid transparent;
        font-size: 11px;
        line-height: 1.4;
    }

    .site-main .cash-page .cash-row--data {
        min-height: 44px;
        padding: 5px 9px;
        border-left-width: 2px;
        border-radius: 7px;
    }

    .site-main .cash-page .cash-row--data:nth-child(even) {
        background: #f8fbfd;
    }

    .site-main .cash-page .cash-row--data:hover {
        background: #f0f6fb;
    }

    .site-main .cash-page .cash-row--expense {
        border-left-color: #e59433;
    }

    .site-main .cash-page .cash-row__number,
    .site-main .cash-page .cash-row__date {
        font-size: 11px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .site-main .cash-page .cash-row__description {
        min-width: 0;
        align-self: center;
        text-align: left;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .site-main .cash-page .cash-row__amount {
        gap: 2px;
    }

    .site-main .cash-page .cash-row__amount strong,
    .site-main .cash-page .cash-row__amount span {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
        line-height: 1.2;
    }

    .site-main .cash-page .cash-row__amount strong {
        font-size: 13px;
    }

    .site-main .cash-page .cash-row__amount span {
        font-size: 10px;
    }

    .site-main .cash-page .cash-row__actions {
        gap: 4px;
        padding-left: 5px;
    }

    .site-main .cash-page .cash-action {
        flex: 0 0 auto;
        width: 32px;
        height: 32px;
        padding: 6px;
        border-radius: 6px;
    }

    .site-main .cash-page .cash-action svg {
        width: 16px;
        height: 16px;
    }

    .site-main .cash-page .cash-row__head-mobile {
        display: none;
    }

    @media (max-width: 750px) {
        .site-main .cash-page .cash-row {
            grid-template-columns: 27px minmax(0, 1fr) minmax(84px, 30%);
            column-gap: 6px;
            row-gap: 1px;
        }

        .site-main .cash-page .cash-row--manage {
            grid-template-columns: 27px minmax(0, 1fr) minmax(84px, 30%) 72px;
        }

        .site-main .cash-page .cash-row--head {
            grid-template-areas: 'number description amount';
            font-size: 10px;
        }

        .site-main .cash-page .cash-row--head.cash-row--manage {
            grid-template-areas: 'number description amount actions';
        }

        .site-main .cash-page .cash-row--data {
            grid-template-areas:
                'number description amount'
                'number date amount';
            grid-template-rows: auto auto;
            align-content: center;
            min-height: 46px;
        }

        .site-main .cash-page .cash-row--data.cash-row--manage {
            grid-template-areas:
                'number description amount actions'
                'number date amount actions';
        }

        .site-main .cash-page .cash-row__number,
        .site-main .cash-page .cash-row__head-number {
            grid-area: number;
        }

        .site-main .cash-page .cash-row__description,
        .site-main .cash-page .cash-row__head-description {
            grid-area: description;
        }

        .site-main .cash-page .cash-row__amount,
        .site-main .cash-page .cash-row__head-amount {
            grid-area: amount;
        }

        .site-main .cash-page .cash-row__actions,
        .site-main .cash-page .cash-row__head-actions {
            grid-area: actions;
        }

        /* Judul tanggal tetap tersedia untuk pembaca layar. */
        .site-main .cash-page .cash-row__head-date {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap;
        }

        .site-main .cash-page .cash-row__head-desktop {
            display: none;
        }

        .site-main .cash-page .cash-row__head-mobile {
            display: inline;
        }

        .site-main .cash-page .cash-row__description {
            align-self: end;
            font-size: 12px;
        }

        .site-main .cash-page .cash-row__date {
            grid-area: date;
            align-self: start;
            color: #647b8f;
            font-size: 10px;
            font-weight: 550;
            line-height: 1.25;
        }

        .site-main .cash-page .cash-row__number {
            font-size: 10px;
        }

        .site-main .cash-page .cash-row__amount strong {
            font-size: 12px;
        }

        .site-main .cash-page .cash-row__amount span {
            font-size: 10px;
        }

        .site-main .cash-page .cash-row__actions {
            padding-left: 3px;
            gap: 4px;
        }

        .site-main .cash-page .cash-action {
            height: 34px;
        }
    }

    @media (max-width: 480px) {
        .site-main .cash-page .cash-row {
            grid-template-columns: 26px minmax(0, 1fr) minmax(77px, 29%);
            column-gap: 5px;
        }

        .site-main .cash-page .cash-row--manage {
            grid-template-columns: 26px minmax(0, 1fr) minmax(77px, 29%) 67px;
        }

        .site-main .cash-page .cash-row--head,
        .site-main .cash-page .cash-row--data {
            padding-inline: 5px;
        }

        .site-main .cash-page .cash-action {
            width: 30px;
            height: 34px;
            padding: 5px;
        }

        .site-main .cash-page .cash-row__actions {
            gap: 3px;
        }

        .site-main .cash-page .cash-row__description {
            font-size: 11px;
        }

        .site-main .cash-page .cash-row__amount strong {
            font-size: 11px;
        }

        .site-main .cash-page .cash-row__amount span {
            font-size: 9px;
        }
    }

    @media (max-width: 350px) {
        .site-main .cash-page .cash-row {
            grid-template-columns: 25px minmax(0, 1fr) minmax(72px, 28%);
            column-gap: 4px;
        }

        .site-main .cash-page .cash-row--manage {
            grid-template-columns: 25px minmax(0, 1fr) minmax(72px, 28%) 65px;
        }

        .site-main .cash-page .cash-row__actions {
            padding-left: 1px;
        }

        .site-main .cash-page .cash-row--head {
            font-size: 9px;
        }
    }
</style>
@endpush

@section('content')

@php
$viewer = auth()->user();
$canManage = $viewer?->canManage() ?? false;

$transactionType = $transactionType ?? 'all';
$filterValues = [
'q' => $search,
'type' => $transactionType,
'kok_status' => $kokStatus,
];
$filterFields = [
'kok_status' => [
'label' => 'Status Pembayaran Kok',
'options' => ['all' => 'Semua Status', 'unpaid' => 'Belum Dibayar', 'paid' => 'Sudah Dibayar'],
],
'type' => [
'label' => 'Jenis Transaksi',
'options' => ['all' => 'Semua Transaksi', 'pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'],
],
];
@endphp

<div class="cash-page">

    {{-- HEADER --}}

    <header class="cash-hero">
        <div>
            <span class="cash-eyebrow">
                PB ALFA / FINANCIAL RECORDS
            </span>

            <h1>LAPORAN <span>KAS.</span></h1>

            <p>Catatan keuangan PB Alfa BPS Sulawesi Barat.</p>
        </div>

        <span class="cash-hero__decoration" aria-hidden="true">
            Rp
        </span>
    </header>


    {{-- RINGKASAN --}}

    <section class="cash-summary">

        <div class="cash-summary__card cash-summary__card--balance">
            <span>TOTAL SALDO KAS</span>

            <strong class="{{ $balance < 0 ? 'is-negative' : '' }}">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </strong>
        </div>

        <div class="cash-summary__card cash-summary__card--income">
            <span>TOTAL PEMASUKAN</span>

            <strong>
                Rp {{ number_format($income, 0, ',', '.') }}
            </strong>
        </div>

        <div class="cash-summary__card cash-summary__card--expense">
            <span>TOTAL PENGELUARAN</span>

            <strong>
                Rp {{ number_format($expense, 0, ',', '.') }}
            </strong>
        </div>

    </section>


    {{-- PENCARIAN DAN FILTER --}}

    <div class="cash-toolbar {{ $canManage ? 'cash-toolbar--manage' : '' }}">
        <form id="cash-filter-form" method="GET" action="{{ route('cash.index') }}" class="cash-filter">

            <div class="cash-filter__field cash-filter__search">
                <label for="cash-search">Cari Nama Pemain</label>
                <div class="cash-filter__search-control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input id="cash-search" type="search" name="q" value="{{ $search }}" placeholder="Cari pemain..."
                        maxlength="100" autocomplete="off" spellcheck="false">
                </div>
            </div>

            {{-- Nilai filter tetap dikirim melalui GET. --}}
            @foreach($filterFields as $field => $config)
            <input type="hidden" name="{{ $field }}" value="{{ $filterValues[$field] }}">
            @php
            $disabled = $field === 'kok_status' && $transactionType === 'pengeluaran';
            $fieldId = 'cash-filter-' . $field;
            $currentValue = (string) $filterValues[$field];
            @endphp
            <div class="cash-filter__field">
                <span class="cash-filter__label" id="{{ $fieldId }}-label">{{ $config['label'] }}</span>
                @if($disabled)
                <div class="cash-filter-dropdown__trigger cash-filter-dropdown__trigger--disabled" aria-disabled="true"
                    title="Status pembayaran kok hanya berlaku untuk pemasukan">
                    <span class="cash-filter-dropdown__value">Tidak berlaku</span>
                </div>
                @else
                <details class="cash-filter-dropdown" data-cash-dropdown>
                    <summary class="cash-filter-dropdown__trigger"
                        aria-labelledby="{{ $fieldId }}-label {{ $fieldId }}-value" aria-controls="{{ $fieldId }}-menu">
                        <span class="cash-filter-dropdown__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                @if($field === 'kok_status')
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 10h18M7 15h4" />
                                @else
                                <path d="M7 17V4m-4 4 4-4 4 4M17 7v13m-4-4 4 4 4-4" />
                                @endif
                            </svg>
                        </span>
                        <span class="cash-filter-dropdown__value" id="{{ $fieldId }}-value">
                            {{ $config['options'][$currentValue] }}
                        </span>
                        <span class="cash-filter-dropdown__arrow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </span>
                    </summary>
                    <div class="cash-filter-dropdown__menu" id="{{ $fieldId }}-menu">
                        @foreach($config['options'] as $value => $label)
                        @php
                        $isSelected = (string) $value === $currentValue;
                        $optionParams = array_replace($filterValues, [$field => $value]);
                        if ($optionParams['type'] === 'pengeluaran') {
                        $optionParams['kok_status'] = 'all';
                        }
                        @endphp
                        <a href="{{ route('cash.index', $optionParams) }}"
                            class="cash-filter-dropdown__option {{ $isSelected ? 'is-selected' : '' }}"
                            data-cash-field="{{ $field }}" data-cash-value="{{ $value }}" @if($isSelected)
                            aria-current="true" @endif>
                            <span>{{ $label }}</span>
                            @if($isSelected)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </details>
                @endif
            </div>
            @endforeach

            <div class="cash-filter__actions">
                <button type="submit" class="cash-filter__submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    Cari
                </button>
                <a href="{{ route('cash.index') }}" class="cash-filter__reset">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 1 9 9 9 9 0 0 1-6.4-2.6L3 16M3 22v-6h6" />
                    </svg>
                    Reset
                </a>
            </div>

        </form>

        @if($canManage)
        <a href="{{ route('cash.create') }}" class="cash-add">
            <span aria-hidden="true">+</span>
            Tambah Transaksi
        </a>
        @endif
    </div>


    {{-- RIWAYAT TRANSAKSI --}}

    <section class="cash-board" id="cash-transaction-board" aria-label="Riwayat transaksi">

        <div class="cash-board__heading">

            <div>
                <span class="cash-eyebrow cash-eyebrow--green">
                    OFFICIAL CASH RECORDS
                </span>

                <h2>Riwayat Transaksi</h2>
            </div>

            <span class="cash-board__count">
                {{ $transactions->total() }} transaksi
            </span>

        </div>


        <div class="cash-table" role="table" aria-label="Riwayat transaksi kas">

            {{-- HEADER TABEL --}}

            <div role="row" class="cash-row cash-row--head {{ $canManage ? 'cash-row--manage' : '' }}">

                <div role="columnheader" class="cash-row__head-number">No.</div>

                <div role="columnheader" class="cash-row__head-date">Tanggal</div>

                <div role="columnheader" class="cash-row__head-description">
                    <span class="cash-row__head-desktop">Keterangan</span>
                    <span class="cash-row__head-mobile">Transaksi</span>
                </div>

                <div role="columnheader" class="cash-align-right cash-row__head-amount">
                    Nominal
                </div>

                @if($canManage)

                <div role="columnheader" class="cash-align-center cash-row__head-actions">
                    Aksi
                </div>

                @endif

            </div>


            {{-- DATA TRANSAKSI --}}

            @forelse($transactions as $transaction)

            <div role="row"
                class="cash-row cash-row--data {{ $canManage ? 'cash-row--manage' : '' }} {{ $transaction->type === 'pengeluaran' ? 'cash-row--expense' : '' }}">

                <div role="cell" class="cash-row__number">
                    {{ $transactions->firstItem() + $loop->index }}
                </div>


                <div role="cell" class="cash-row__date">
                    {{ \Illuminate\Support\Carbon::parse(
                    $transaction->transaction_date
                    )->format('d/m/Y') }}
                </div>


                <div role="cell" class="cash-row__description">{{ trim($transaction->description) }}</div>


                {{-- NOMINAL DAN JENIS TRANSAKSI --}}

                <div role="cell" class="cash-row__amount cash-row__amount--{{ $transaction->type }}">

                    <strong>
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </strong>

                    <span>
                        {{ ucfirst($transaction->type) }}
                    </span>

                </div>


                {{-- AKSI --}}

                @if($canManage)

                <div role="cell" class="cash-row__actions">

                    <a href="{{ route('cash.edit', $transaction) }}" class="cash-action cash-action--edit"
                        title="Edit transaksi" aria-label="Edit transaksi nomor {{ $transaction->id }}">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
                        </svg>

                    </a>


                    @if($transaction->shuttlecock_player_id === null)

                    <form method="POST" action="{{ route('cash.destroy', $transaction) }}" data-single-submit
                        data-confirm="Hapus transaksi ini?">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="cash-action cash-action--delete" title="Hapus transaksi"
                            aria-label="Hapus transaksi nomor {{ $transaction->id }}">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M8 6V4h8v2" />
                                <path d="M5 6l1 15h12l1-15" />
                                <path d="M10 10v7M14 10v7" />
                            </svg>

                        </button>

                    </form>

                    @endif

                </div>

                @endif

            </div>

            @empty

            <div class="cash-empty">

                <strong>

                    @if($search !== '' || $kokStatus !== 'all' || $transactionType !== 'all')

                    Tidak ada transaksi yang sesuai dengan pencarian atau filter.

                    @else

                    Belum ada transaksi kas.

                    @endif

                </strong>

            </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}

        @if($transactions->hasPages())

        <nav class="cash-pagination" aria-label="Halaman transaksi">

            @if($transactions->onFirstPage())

            <span class="is-disabled">
                ← Sebelumnya
            </span>

            @else

            <a href="{{ $transactions->previousPageUrl() }}">
                ← Sebelumnya
            </a>

            @endif


            <span class="cash-pagination__info">
                {{ $transactions->currentPage() }}
                / {{ $transactions->lastPage() }}
            </span>


            @if($transactions->hasMorePages())

            <a href="{{ $transactions->nextPageUrl() }}">
                Berikutnya →
            </a>

            @else

            <span class="is-disabled">
                Berikutnya →
            </span>

            @endif

        </nav>

        @endif

    </section>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
    'use strict';
    const form = document.getElementById('cash-filter-form');
    const input = document.getElementById('cash-search');
    if (!form || !input) return;

    const dropdowns = [...form.querySelectorAll('[data-cash-dropdown]')];

    function closeDropdown(dropdown, restoreFocus = false) {
        dropdown.open = false;
        if (restoreFocus) dropdown.querySelector('summary')?.focus();
    }

    // Pencarian hanya melalui tombol Cari atau Enter.
    // Dropdown tetap langsung menerapkan filter seperti modul lain.

    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('toggle', () => {
            if (dropdown.open) dropdowns.forEach(other => { if (other !== dropdown) closeDropdown(other); });
        });
        dropdown.addEventListener('keydown', event => {
            if (event.key === 'Escape' && dropdown.open) {
                event.preventDefault();
                event.stopPropagation();
                closeDropdown(dropdown, true);
            }
        });
        dropdown.addEventListener('focusout', event => {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) closeDropdown(dropdown);
        });
    });

    document.addEventListener('click', event => {
        dropdowns.forEach(dropdown => {
            if (dropdown.open && !dropdown.contains(event.target)) closeDropdown(dropdown);
        });
    });

    form.querySelectorAll('[data-cash-field]').forEach(option => {
        option.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
            event.preventDefault();
            const field = form.elements.namedItem(option.dataset.cashField);
            if (!field) return;
            field.value = option.dataset.cashValue;
            if (form.elements.namedItem('type').value === 'pengeluaran') {
                form.elements.namedItem('kok_status').value = 'all';
            }
            form.requestSubmit();
        });
    });
});
</script>
@endpush
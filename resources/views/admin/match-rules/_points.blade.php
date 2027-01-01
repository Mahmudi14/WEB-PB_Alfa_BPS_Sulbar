@php
$pointFields = [
'ranking_win_points' => ['Menang', 'win', 'Poin untuk setiap kemenangan.', 'Contoh: 30', 'M5 12l4 4L19 6'],
'ranking_draw_points' => ['Seri', 'draw', 'Poin untuk setiap hasil seri.', 'Contoh: 10', 'M5 9h14M5 15h14'],
'ranking_loss_points' => ['Kalah', 'loss', 'Poin untuk setiap kekalahan.', 'Contoh: -30', 'M6 6l12 12M18 6 6 18'],
];
@endphp
<div class="pb-rules-grid {{ $editing ? 'pb-rules-grid--edit' : 'pb-rules-grid--read' }}">
    @foreach($pointFields as $field => [$label, $kind, $description, $hint, $icon])
    <div class="pb-rules-point pb-rules-point--{{ $kind }}">
        <div class="pb-rules-point__label">
            <span class="pb-rules-point__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="{{ $icon }}" />
                </svg>
            </span>
            @if($editing)
            <label for="{{ $field }}">Poin {{ $label }} *</label>
            @else
            <span>{{ $label }}</span>
            @endif
        </div>
        @if($editing)
        <div class="adm-field">
            <input id="{{ $field }}" name="{{ $field }}" type="number" class="adm-input" step="1" min="-2147483648"
                max="2147483647" required value="{{ old($field, $rules->{$field}) }}"
                aria-describedby="{{ $field }}-hint{{ $errors->has($field) ? ' '.$field.'-error' : '' }}"
                @if($errors->has($field)) aria-invalid="true" @endif>
            <small id="{{ $field }}-hint" class="adm-field-help">{{ $hint }}</small>
            @error($field)
            <small id="{{ $field }}-error" class="adm-field-error">{{ $message }}</small>
            @enderror
        </div>
        @else
        <strong class="pb-rules-point__value">{{ (int) $rules->{$field} > 0 ? '+' : '' }}{{ number_format((int)
            $rules->{$field}, 0, ',', '.') }}</strong>
        <small>{{ $description }}</small>
        @endif
    </div>
    @endforeach
</div>
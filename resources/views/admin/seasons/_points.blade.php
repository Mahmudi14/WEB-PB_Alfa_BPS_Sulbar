<div class="pb-season-points">
    @php
    $pointFields = [
    'win' => ['Menang', 'ranking_win_points'],
    'draw' => ['Seri', 'ranking_draw_points'],
    'loss' => ['Kalah', 'ranking_loss_points'],
    ];
    @endphp
    <?php foreach ($pointFields as $key => [$label, $field]): ?>
    <div class="pb-season-point pb-season-point--{{ $key }}">
        @if($editing ?? false)
        <label for="{{ $field }}">{{ $label }}</label>
        <input type="number" class="adm-input" id="{{ $field }}" name="{{ $field }}"
            value="{{ old($field, $points[$key]) }}" min="-2147483648" max="2147483647" step="1" required>
        @else
        <small>{{ $label }}</small>
        <strong>{{ $points[$key] === null ? '—' : (($points[$key] > 0 ? '+' :
            '').number_format($points[$key],0,',','.')) }}</strong>
        @endif
    </div>
    <?php endforeach; ?>
</div>
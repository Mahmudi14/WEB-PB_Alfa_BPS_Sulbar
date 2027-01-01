@if($errors->any())
<div class="adm-alert adm-alert--error" role="alert">
    <strong>Periksa kembali data berikut:</strong>
    <ul>
        <?php foreach ($errors->all() as $error): ?>
        <li>{{ $error }}</li>
        <?php endforeach; ?>
    </ul>
</div>
@endif
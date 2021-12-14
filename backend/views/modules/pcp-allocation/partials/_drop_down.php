<?php if (isset($prompt)): ?>
    <option value=''><?= $prompt ?></option>
<?php endif; ?>
<?php if (isset($data) && !empty($data)): ?>
    <?php foreach ($data as $id => $value): ?> 
        <option value='<?= $id ?>'><?= $value; ?></option>
    <?php endforeach; ?>
<?php endif; ?>


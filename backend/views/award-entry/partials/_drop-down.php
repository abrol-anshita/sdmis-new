<?php
use yii\helpers\Html;
?>

<?php if(!empty($records)): ?>
    <option value="">Select</option>
    <?php foreach($records as $key => $record): ?>
        <option value="<?= $key;?>"> <?= $record;?></option>
    <?php endforeach;?>
<?php endif; ?>
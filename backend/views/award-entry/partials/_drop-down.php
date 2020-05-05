<?php
use yii\helpers\Html;
?>

<?php if(!empty($records)): ?>
    <option value="">Select <?php if(isset($selectOption)) { echo $selectOption; } ?></option>
    <?php foreach($records as $key => $record): ?>
        <option value="<?= $key;?>"> <?= $record;?></option>
    <?php endforeach;?>
<?php endif; ?>
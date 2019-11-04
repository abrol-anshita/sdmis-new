<?php
use common\models\SqsProcess;

$selectPages = Yii::$app->params['paginationLimit'];
if(Yii::$app->session->has("_pageSize")) {
   $selectPages =  Yii::$app->session->get("_pageSize");
}
$pages = [20,50,100,150,200];
?>

<div class="c-table__elements-actions">
    <div class="c-table__elements-actions--select">
         <div class="form-group hidesearch">
             <select class="chosen-select pageSelect" name="StudentSearch[page_size]">
                 <?php foreach ($pages as $page): ?>
                     <option value="<?= $page ?>" <?= ($selectPages == $page)? "selected='selected'": ""?>><?= $page ?></option>
                 <?php endforeach; ?>
             </select>
        </div>
    </div>
    <div class="grid">
        <ul class="grid__ledgends">
            <li class="grid__ledgends-item bg--grey">
                Missing AI Center
            </li>
            <li class="grid__ledgends-item bg--green">
                Verified
            </li>
            <li class="grid__ledgends-item bg--red">
                Rejected
            </li>
            <li class="grid__ledgends-item bg--yellow">
                Doc Required
            </li>
            <li class="grid__ledgends-item bg--orange">
                Doc Re-Uploaded
            </li>
        </ul>
    </div>
</div>
<?php
$this->title = 'Student Address Export';
?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">   <?= $this->render('/layouts/partials/flash-message.php') ?></div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
        <?= $this->render('partials/export/address-form.php',[
                        'model' => $model
                    ]) ?>
          
        </div>
    </div>
</div>
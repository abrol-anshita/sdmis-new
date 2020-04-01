<?php
$this->title = 'Student Address Export';
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <div class="widget__wrapper">
                    <?= $this->render('partials/export/address-form.php',[
                        'model' => $model
                    ]) ?>
                </div>    
            </div>
        </div>
    </div>
</div>
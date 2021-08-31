<?php
$this->title = 'Create Calender';

$this->registerJs('ExamCenterController.summary()');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?= $this->render('partials/_calendar_form.php',['model' => $model, 'examCenterModel' => $examCenterModel]) ?>
                </section>
            </div>
        </div>
    </div>
</div>
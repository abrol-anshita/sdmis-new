<?php
$this->title = 'View Student Details';

$this->registerJs('VerifierController.summary();');
?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?=
$this->render('/common/student/view_details.php', [
    'model' => $model,
    'formativeSubjectData' => $formativeSubjectData,
    'summativeSubjectData' => $summativeSubjectData,
]);
?>
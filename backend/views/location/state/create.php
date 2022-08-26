 <?php
$title = (isset($model->code) && $model->code > 0) ? 'Edit State' : 'Create State';
$this->title = $title;
?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__container">
            <div class="adm-basicBlock white adm-u-pad20_25">
              <?= $this->render('/location/partials/_state-form.php', ['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>
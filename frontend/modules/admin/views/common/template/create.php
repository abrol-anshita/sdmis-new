 <?php
$title = (isset($model->id) && $model->id > 0) ? 'Edit Template' : 'Create Template';
$this->title = $title;

$this->registerJs('TemplateController.editor();');
?>
<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section">
                    <h2 class="section__heading"> <?= $title ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?= $this->render('partials/_form.php', ['model' => $model, 'source' => (isset($source)) ?  $source : '']) ?>
                </section>
            </div>
        </div>
    </div>
</div>
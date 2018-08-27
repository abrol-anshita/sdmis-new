<?php

use yii\widgets\ActiveForm;

$this->title = "Import Manager";
?>
<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section">
                    <h2 class="section__heading"> <?= $this->title; ?></h2>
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
                    <section class="widget__wrapper">
                        <?php
                        $form = ActiveForm::begin(['options' => [
                                        'enctype' => 'multipart/form-data',
                                        'class' => 'widget__wrapper-searchFilter']
                                ])
                        ?>

                        <div class="row">
                            <div class="col-md-12 col-xs-12">
                                <div class="file-upload-wrapper">
                                    <div class="row file-upload">
                                        <div class="col-md-10 col-sm-10 col-xs-12">
                                            <?=
                                                    $form->field($model, 'file', [
                                                        'template' => '<div class="input-group"><input class="form-control" type="text" value="Choose .csv file"><label class="input-group-btn"><span class="btn button blue"><i class="fa fa-upload"></i>
                                                        Browse…{input}</span></label></div>{hint}{error}',
                                                    ])
                                                    ->fileInput(['style' => 'display:none'])
                                                    ->label(FALSE)
                                            ?>
                                        </div>
                                        <div class="col-md-2 col-sm-2 col-xs-12">
                                            <?= \yii\bootstrap\Html::submitButton('submit', ['class' => 'button blue button-block', 'name' => 'impott-std-button']) ?>
                                        </div>
                                        <div class="col-md-2 col-sm-2 col-xs-12">
                                            <?= \yii\bootstrap\Html::a('Download Template', \Yii::$app->params['staticHttpPath']. '/admin/dist/images/templates/StudyCenterTemplate.csv', ['class' => 'btn', 'name' => 'impott-std-button']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if (isset($results) && !empty($results)): ?>
                                <div class="col-md-12 col-xs-12">
                                    <div class="alert <?= (count($results['errors']) > 0) ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade in" role="alert">
                                        <button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>
                                        <?php if (count($results['errors']) > 0): ?> 
                                            <?php foreach ($results['errors'] as $key => $error): ?>
                                                <p><?= ++$key.' '. $error ?></p>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p>File imported successfully.</p>
                                        <?php endif; ?>
                                    </div>
                                    <div style="width:100%">
                                        <div style="width:25%;float: left;"><b style="font-weight:bold">Total Record : <?= $results['failedRecords'] + $results['successRecords'] ?></b></div>
                                        <div  style="width:25%;float: left;"><b style="color:green;">Total Inserted Record : <?= $results['successRecords'] ?> </b></div>
                                        <div  style="width:25%;float: left;"><b style="color:red;">Total Failed Record : <?= $results['failedRecords'] ?></b></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php ActiveForm::end() ?>
                    </section>
                </section>
            </div>
        </div>
    </div>
</div>

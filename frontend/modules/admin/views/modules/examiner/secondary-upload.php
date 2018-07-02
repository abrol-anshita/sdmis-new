<?php

use yii\widgets\ActiveForm;

$this->title = 'Examiner - Upload Paper';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="tabbable__custom">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="<?= yii\helpers\Url::toRoute(['modules/examiner/upload-secondary-exam']) ?>">Secondary</a></li>
                            <li class=""><a href="<?= yii\helpers\Url::toRoute(['modules/examiner/upload-senior-secondary-exam']) ?>">Senior Secondary</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="secondary" class="tab-pane fade in active">
                                <?php
                                $form = ActiveForm::begin([
                                            'options' => ['enctype' => 'multipart/form-data']
                                ]);
                                ?>
                                <?= yii\bootstrap\Html::hiddenInput('course_code', $model->course_code); ?>
                                <div class="row">
                                    <?php foreach ($subjects as $subjectId => $name): ?>
                                        <div class="col-md-6 col-sm-12">
                                            <?php
                                            if (\yii\helpers\ArrayHelper::keyExists($subjectId, $examinationPapers)) {
                                                echo $examinationPapers[$subjectId];
                                            }
                                            ?>
                                            <?= $form->field($model, "file[$subjectId]")->fileInput()->label(ucfirst($name)) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="row has-margin-top-20">
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <div class="grouping equal-button grouping__leftAligned">
                                                <?= yii\bootstrap\Html::submitButton("Upload", ['class' => 'button blue small', 'name' => 'button']) ?>
                                                <a href="<?= yii\helpers\Url::toRoute(['modules/examiner/summary']) ?>" class="button grey small">Cancel</a>            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php ActiveForm::end(); ?>

                            </div>
                        </div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>
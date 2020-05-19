<?php

use yii\widgets\ActiveForm;

$this->title = 'Award Entry - Upload';

$this->registerJs('ExaminerController.upload()');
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
                        <div class="tab-content">
                            <div id="secondary" class="tab-pane fade in active">
                                <?php
                                $form = ActiveForm::begin([
                                            'options' => ['enctype' => 'multipart/form-data']
                                ]);
                                ?>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="row">
                                            <div class="col-md-6 col-sm-12">
                                                <?=
                                                        $form->field($model, 'academic_year_code', [
                                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                                        ])
                                                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year ']
                                                        )->label('Select Academic Year');
                                                ?>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <?=
                                                        $form->field($model, 'block_code', [
                                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                                        ])
                                                        ->dropDownList(common\models\Block::getOdeBlock(), ['class' => 'chzn-select', 'prompt' => 'Select Block ']
                                                        )->label('Select Block');
                                                ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 col-sm-12">

                                                <?=
                                                $form->field($model, "file", [
                                                    'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only DBF file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
                                                {input}</span></label></div>\n{error}",
                                                ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
                                                ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row has-margin-top-20">
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <div class="grouping equal-button grouping__leftAligned">
                                                <?= yii\bootstrap\Html::submitButton("Upload", ['class' => 'button blue small', 'name' => 'button']) ?>
                                                <a href="<?= yii\helpers\Url::toRoute(['/award-entry/index']) ?>" class="button grey small">Cancel</a>            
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
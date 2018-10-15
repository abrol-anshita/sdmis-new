<?php

use yii\bootstrap\ActiveForm;

$this->title = 'Exam Center Calendar';
$this->params['breadcrumbs'][] = ['label' => 'Exam Center Calendar'];
$this->registerJs('ExamCenterController.summary()');
?>
<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section">
                    <h2 class="section__heading"><?= $this->title ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="is__calendar examcenter">
                        <div class="row has-margin-bottom-20">
                            <?php
                            $form = ActiveForm::begin([
                                        'id' => 'download-attendance-form',
                                        'options' => [
                                            'autocomplete' => 'off'
                            ]]);
                            ?>
                            <div class="col-md-4 col-sm-6 ">
                                <select id="subExamCenterCode" class="chzn-select" name="subExamCenterCode" required="required">
                                    <option value="">Select Sub Exam Center</option>
                                    <?php foreach ($subExamCenterList as $key => $value): ?>
                                        <option value="<?= $key ?>"><?= $value ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php ActiveForm::end(); ?>
                        </div>
                        <div class="clearfix"></div>
                        <div class="row has-margin-bottom-20" id="getExamCenterCalendar" data-examcentercode="<?= $publicExamCenterCode ?>"></div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>


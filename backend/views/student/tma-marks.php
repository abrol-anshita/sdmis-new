<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
$this->registerJs('TmaController.createUpdate()');

$this->title = 'TMA Marking';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Listing', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="row">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
        
    <div class="adm-c-button cml-10">
        <a class="btn theme-button adm-u-pad15_22 text-light mb-1" style="margin-bottom: 15px;" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
    </div>
    <?php endif; ?> 
    <div class="col-lg-12">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
        <div class="table-responsive scrolling ">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="25%"  style="text-align:center; vertical-align:middle; font-weight:bold;">STUDENT NAME</th>
                        <th width="25%" style="text-align:center; vertical-align:middle; font-weight:bold;">ENROLLMENT NO</th>
                        <th width="25%" style="text-align:center; font-weight:bold;"> SUBJECT NAME</th>
                        <th width="25%" style="text-align:center; font-weight:bold;">MEDIUM NAME</th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                <?php 
                    $studentName = $model->student->name;
                    $enrollment_no = $model->student->enrollment_no;
                    $subjectCode = $model->subject_code;
                    $subjectName = $model->subjectCode->name;
                    $mediumName = !empty($model->tmaMediumCode->name) ? $model->tmaMediumCode->name : '-';
                
                ?>
                    <td width="25%"  style="text-align:center; "><?= $studentName; ?></td>
                    <td width="25%" style="text-align:center;"><?= $enrollment_no;  ?></td>
                    <td width="25%" style="text-align:center;"><?= $subjectCode.'-'.$subjectName; ?></td>
                    <td width="25%" style="text-align:center;"><?= $mediumName; ?></td>
                </tr>
                </tbody>

            </table>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?php 
            $cdnPath = !empty($model->tmaMedia->cdn_path) ? $model->tmaMedia->cdn_path : '';
        
        ?>
        <object data="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>#toolbar=0" type="application/pdf"  width="100%" height="700">
            alt : <a href="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>">tma.pdf</a>
        </object>
    </div>
</div>

<?php
    $form = ActiveForm::begin([
        'id' => 'tmaMarksForm',
        'options' => [
            'class' => 'widget__wrapper-searchFilter',
            'autocomplete' => 'off'
        ],
    ]);
    $readonly = true; $openDefault = true ;
    if(Yii::$app->user->hasSubjectExpertRole() && 
        (($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_NO) || 
        ($model->tma_evaluation_status == \common\models\StudentSubject::EVALUATION_STATUS_WRONG_TMA_UPLOADED && $model->tma_allocation_status == \common\models\StudentSubject::IS_TMA_ALLOCATED_YES)
        )){
        $readonly = false; $openDefault = false;
    }
?>
<div class="row">
    <div class="checkbox pull-left field-RememberMe">
        <label>
            <input id="declaration" class="js-tmaChecked" name="tma_marking_checkbox" value="1" type="checkbox" <?=$openDefault ? 'checked="checked"' : '' ?>>
            <?php if(Yii::$app->user->hasSubjectExpertRole() ) { ?>
            <span for="RememberMe">I agree, I have read whole TMA file.</span>
            <?php } else { ?>
            <span for="RememberMe">Click here to open Marking menu.</span>
            <?php } ?>
        </label>
    </div>
</div>
<div class="js-tmaMarkingContainer <?=$openDefault ? '' : 'hide' ?> " data-max-marks=<?= $model->subjectCode->tma_max_marks;?>>
<?php if(($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_NO) || 
    ($model->tma_evaluation_status == \common\models\StudentSubject::EVALUATION_STATUS_WRONG_TMA_UPLOADED && $model->tma_allocation_status == \common\models\StudentSubject::IS_TMA_ALLOCATED_YES)):
    ?>
    <div class="row">
        <div class="checkbox pull-left field-RememberMe">
            <label>
                <input id="wrongTma" class="js-wrongTmaChecked" name="wrong_tma_marking_checkbox" value="1" type="checkbox" <?=$readonly == true ? 'onclick="return false"': '' ?>>
                <span for="RememberMe">Is Wrong TMA Uploaded By Student ?</span>
            </label>
        </div>
    </div>
    <div class="row js-wrongTmaNote hide">
        <div class="checkbox pull-left field-RememberMe">
            <label>
                <span for="RememberMe">Note : (You can't give marks for this TMA as have selected wrong TMA Uploaded By Student. You can only give feedback)</span>
            </label>
        </div>
    </div>
<?php endif; ?>
<div class="row js-noteBox">
    <div class="checkbox pull-left field-RememberMe">
        <label>
            <span for="RememberMe">Note : (Total Marks Cannot Be Greater Than Max Marks - <?= $model->subjectCode->tma_max_marks;?>)</span>
        </label>
    </div>
</div>
    <div class="row">
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
            $form->field($model, 'tma_q1_mark')->textInput([
                'type' => 'number',
                'readonly' => $readonly,
                'class' => 'c9n-ippt js-calc',
                'placeholder' => 'Tma Question 1'
            ]);
            ?>
        </div>
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
                $form->field($model, 'tma_q2_mark')->textInput([
                    'type' => 'number',
                    'readonly' => $readonly,
                    'class' => 'c9n-ippt js-calc',
                    'placeholder' => 'Tma Question 2'
                ]);
            ?>
        </div>
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
                $form->field($model, 'tma_q3_mark')->textInput([
                    'type' => 'number',
                    'readonly' => $readonly,
                    'class' => 'c9n-ippt js-calc',
                    'placeholder' => 'Tma Question 3'
                ]);
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
            $form->field($model, 'tma_q4_mark')->textInput([
                'type' => 'number',
                'readonly' => $readonly,
                'class' => 'c9n-ippt js-calc',
                'placeholder' => 'Tma Question 4'
            ]);
            ?>
        </div>
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
                $form->field($model, 'tma_q5_mark')->textInput([
                    'type' => 'number',
                    'readonly' => $readonly,
                    'class' => 'c9n-ippt js-calc',
                    'placeholder' => 'Tma Question 5'
                ]);
            ?>
        </div>
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
                $form->field($model, 'tma_q6_mark')->textInput([
                    'type' => 'number',
                    'readonly' => $readonly,
                    'class' => 'c9n-ippt js-calc',
                    'placeholder' => 'Tma Question 6'
                ]);
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 col-sm-4 col-xs-12 js-input">
            <?=
                $form->field($model, 'tma_marks')->textInput([
                    'type' => 'number',
                    'readonly' => true,
                    'class' => 'c9n-ippt js-totalTmaMarks',
                    'placeholder' => 'Tma Total Marks',
                ])->label("Tma Total Marks");
            ?>
        </div>
        
        <div class="col-md-4 col-sm-4 col-xs-12">
            <?=
                $form->field($model, 'tma_comments')->textArea([
                    'readonly' => $readonly,
                    'required' => true,
                    'class' => 'c9n-ippt js-tmaComments',
                    'placeholder' => 'Evaluator\'s feedback about TMA',
                ])->label("Evaluator\'s feedback about TMA");
            ?>
        </div>
        <?= Html::activeHiddenInput($model, 'isWrongTma') ?>
    </div>
    <?php if(Yii::$app->user->hasSubjectExpertRole() && 
        (($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_NO) || 
        ($model->tma_evaluation_status == \common\models\StudentSubject::EVALUATION_STATUS_WRONG_TMA_UPLOADED && $model->tma_allocation_status == \common\models\StudentSubject::IS_TMA_ALLOCATED_YES)
        )) : ?>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10 js-tmaSubmitButton">
                <?= Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-confirmSubmitMarks', 'name' => 'button']) ?>
            </div>
            <div class="adm-c-button cml-10 js-WrongTmaSubmitButton hide">
                <?= Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-confirmWrongTmaSubmit', 'name' => 'button']) ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php ActiveForm::end(); ?>
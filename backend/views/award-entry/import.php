<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'options' => ['enctype' => 'multipart/form-data']
]);
$this->title = 'Award Entry - Upload';
$this->registerJs('ExaminerController.upload()');

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
   <div class="adm-basicBlock white adm-u-pad20_25">
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

                <?=
                    $form->field($model, 'academic_year_code', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]),['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label('Academic Year');
                ?>
                <?=
                    $form->field($model, 'block_code', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])->dropDownList(\common\models\Block::getOdeBlock(),['class' => 'chzn-select', 'prompt' => 'Select Block']
                    )->label('Block');
                ?>
                <?=
                    $form->field($model, 'file', [
                        'template' => "{label}\n <div class='form-group'>
                                        <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper']])
                    ->fileInput(['class' => 'd-none upload',])
                    ->label('Select File (Click here to upload)');
                ?>
                
            </div>

            <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <?= Html::submitButton("Upload", ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'user-button']) ?>
                <a href="<?= yii\helpers\Url::toRoute(['/award-entry/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
            </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
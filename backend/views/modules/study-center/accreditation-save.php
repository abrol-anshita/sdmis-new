<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->title =  "Accreditation Form";
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$this->registerJs('ExaminerController.upload()');
?>
<?php
$form = ActiveForm::begin([
    'id' => 'studyCenterForm',
    'options' => [
    'class' => 'widget__wrapper-searchFilter',
    'autocomplete' => 'off'
    ],
]);
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                            <?=
                            $form->field($model, 'accreditation_date', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                            ])->textInput([
                                'autofocus' => false,
                                'data-date-end-date'=> "0d",
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-selectEaccrdatePicker',
                                'placeholder' => 'Accreditation Date'
                            ]);
                            ?>
        
                            <?=
                                $form->field($model, 'file', [
                                    'options' => ['class' => 'form-grider cop-form design1'],
                                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                    'errorOptions' => ['class' => ' cop-form--help-block'],
                                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container custom-upload'><input  type='text' class='cop-form--container-field fs14__regular adm-u-fieldHeight48 showFile' placeholder='Upload Image/Pdf file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
                                        {input}</span></label></div>\n{error}",
                                ])->fileInput(['class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 hide filepicker'])->label('Select File')
                            ?>
            <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <?= Html::submitButton('Save' , ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['/modules/study-center/accreditation-save']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>
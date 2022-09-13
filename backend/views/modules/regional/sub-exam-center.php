<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;
use yii\bootstrap\ActiveForm;
$this->title = 'Sub Exam Centre';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<?php
    $form = ActiveForm::begin([
                'id' => 'download-attendance-form',
                'options' => [
                    'autocomplete' => 'off'
    ]]);
?>
<div class="filters-wrapper adm-u-pad7_10" >
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton examcenter">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    
                    <select class="chzn-select" name="subExamCenterCode" required="required">
                        <option value="">Select Sub Exam Centre</option>
                        <?php foreach ($subExamCenterList as $key => $value): ?>
                            <option value="<?= $key ?>"><?= $value ?></option>
                        <?php endforeach; ?>
                    </select>   
                        
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <button type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1">Download</button>
                
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Attendance Manager';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->registerJs('ExamCenterController.attendance();');
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<form id="practicalAttendanceForm" action="<?= \yii\helpers\Url::toRoute(['modules/exam-center/attendance']) ?>" method="post" >
    <div class="filters-wrapper adm-u-pad7_10" >
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton examcenter">
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        
                        <?=yii\helpers\Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken)?>
                                <select class="chzn-select" name="course" required="required">
                                <option>Select Course</option>
                                <option value="2">SECONDARY</option>
                                <option value="3"> SENIOR SECONDARY</option>
                                <option value = "all">All</option>
                                </select>   
                            
                    </div>
                </div>
            </div>
            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <button type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1">EXPORT PDF</button>
                    
                </div>
            </div>
        </div>
    </div>
</form> 
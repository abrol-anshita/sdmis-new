<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Practical Attendance Manager';
$this->params['breadcrumbs'][] = ['label' => 'Practical Attendance'];
$this->registerJs('ExamCenterController.attendance();');
?>
<div class="col-md-12 col-sm-12 col-xs12 cmt-20">
    <div class="adm-basicBlock white adm-u-pad20_25">
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <form id="practicalAttendanceForm" action="<?= \yii\helpers\Url::toRoute(['modules/exam-center/practical-attendance']) ?>">
                <input type="hidden" name="pdf" value="1" />
                <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <input type="text" name="start" value="" class="start__date cop-form--container-field fs14__regular adm-u-fieldHeight48" required="required" placeholder="FROM DATE" autocomplete ="off" />
                </div>
                <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <input type="text" name="end" value="" class="end__date cop-form--container-field fs14__regular adm-u-fieldHeight48" required="required" placeholder="TO DATE" autocomplete ="off"  />
                </div>
                
                <div class="adm-u-flexed adm-u-justify-start cmt-20 dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <select class="chzn-select" name="course" required="required">
                <option>Select Course</option>
                <option value="2">SECONDARY</option>
                <option value="3"> SENIOR SECONDARY</option>
                <option value="all">All</option>
                </select>
                </div>
                 <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <button type="submit" class="btn btn-primary adm-u-pad10_30 theme-button mb-3">EXPORT PDF</button>
                <button class="btn adm-u-pad10_30 ml-3 mb-3 btn-primary theme-button export-csv">EXPORT CSV</button>
                 </div>
            </form>
        </div>
    </div>
</div> 
            
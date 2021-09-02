<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Practical Attendance Manager';
$this->params['breadcrumbs'][] = ['label' => 'Practical Attendance'];
$this->registerJs('ExamCenterController.attendance();');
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
                            <form id="practicalAttendanceForm" action="<?= \yii\helpers\Url::toRoute(['modules/exam-center/practical-attendance']) ?>">
                                <div class="col-md-4 col-sm-6 has-margin-bottom-15">
                                    <input type="hidden" name="pdf" value="1" />
                                    <input type="text" name="start" value="" class="start__date" required="required" placeholder="FROM DATE" autocomplete ="off" />
                                </div>
                                <div class="col-md-4 col-sm-6 has-margin-bottom-15">
                                    <input type="text" name="end" value="" class="end__date" required="required" placeholder="TO DATE" autocomplete ="off"  />
                                </div>
                                <div  class="col-md-4 col-sm-6 has-margin-bottom-15">
                                    <select name="course" required="required">
                                    <option>Select Course</option>
                                    <option value="2">SECONDARY</option>
                                    <option value="3"> SENIOR SECONDARY</option>
                                    <option value="all">All</option>
                                    </select>
                                </div>
                                <div class="col-md-4 col-sm-6 has-margin-bottom-15">
                                    <button type="submit" class="button blue small">EXPORT PDF</button>
                                    <button class="button blue small export-csv">EXPORT CSV</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>
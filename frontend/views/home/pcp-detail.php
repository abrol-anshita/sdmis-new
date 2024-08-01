<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
?>
<style type="text/css">
    .table tr:not(.header) {
        display: none;
    }
</style>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">

                    <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">PCP DETAILS <?php 
                                $model = \common\models\Student::findByGuid(\Yii::$app->student->identity->guid,[
                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                                    ]); 
                                
                                echo $model->academicYearCode->name;                    
                                ?></div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper fees__wrapper">
                                        <div class="fees__wrapper__block">

                                            <div class="table-responsive">
                                                <table class="table table--customize table-bordered">
                                                    <thead>
                                                        <tr class="header">
                                                            <th>S.No</th>
                                                            <th>COURSE</th>
                                                            <th>SUBJECT</th>
                                                            <th>BATCH ID</th>
                                                            <th>LAST UPDATE</th>
                                                            <th>CALENDER</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        if(!empty($pcpModel)):
                                                        $i = 1;
                                                        foreach ($pcpModel as $pcp): 
                                                            if (isset($pcp->pcpBatch->pcpCalendars) && !empty($pcp->pcpBatch->pcpCalendars)):
                                                        ?>
                                                            <tr class="header" title="CLICK FOR CALENDAR">
                                                                <td><?= $i++; ?></td>
                                                                <td><?= $pcp->pcpBatch->courseCode->name ?></td>
                                                                <td><?= $pcp->pcpBatch->subjectCode->code . '-' . $pcp->pcpBatch->subjectCode->name ?></td>
                                                                <td><?= $pcp->pcpBatch->name ?></td>
                                                                <td><?= date('d-m-Y h:i', $pcp->pcpBatch->modified_on) ?></td>
                                                                <td><span class="fa fa-plus"></span></td>
                                                            </tr>
                                                            
                                                                <tr class="child-table">
                                                                    <th>DATE</th>
                                                                    <th>TIME</th>
                                                                    <th>TUTOR NAME</th>
                                                                    <th>LAST UPDATE</th>
                                                                </tr>
                                                            <?php foreach ($pcp->pcpBatch->pcpCalendars as $calendar): ?>
                                                                    <tr class="child-table">
                                                                        <td><?= $calendar->date ?></td>
                                                                        <td><?= $calendar->start_time.'-'.$calendar->end_time ?></td>
                                                                        <td><?= $calendar->tutor_name ?></td>
                                                                        <td><?= date('d-m-Y h:i', $calendar->modified_on) ?></td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        <?php endforeach; 
                                                            else: 
                                                                echo '<tr class="header"><td colspan="6" align="center" class="total-highlight"><strong>No Record Found!</strong></td></tr>';
                                                            endif;
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div> 

<?php
$this->registerJs('$(document).ready(function() {
    
  //Fixing jQuery Click Events for the iPad
    var ua = navigator.userAgent,
    event = (ua.match(/iPad/i)) ? "touchstart" : "click";
    if ($(".table").length > 0) {
        $(".table .header").on(event, function() {
            $(this).find("span.fa").toggleClass("fa-minus", "fa-plus");
            $(this).toggleClass("active", "").nextUntil(".header").css("display", function(i, v) {
                return this.style.display === "table-row" ? "none" : "table-row";
            });
        });
    }
})');
?>
<?php
use yii\helpers\Url;

$this->title = 'Summative Assessment';
$this->registerJs("SummativeAssessmentController.summary();");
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
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    
                                </div>
        <?= $this->render('partials/_search-form.php', ['model' => $model]) ?>
        
        <div class="o-pagecontent__body o-pagecontent__body--whitebg">    
            <br/>
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive scrolling ">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="5%"  style="text-align:center; vertical-align:middle; font-weight:bold; width:5%">SN</th>
                                    <th width="10%" style="text-align:center; vertical-align:middle; font-weight:bold; width:10%">ENROLLMENT NO</th>
                                    <!-- <th width="15%" style="text-align:center; font-weight:bold; width:15%">EXAMINER</th> -->
                                    <th width="15%" style="text-align:center; font-weight:bold; width:15%">SUMMATIVE MARKS</th>
                                    <th width="15%" style="text-align:center; font-weight:bold; width:15%">ATTENDANCE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?=  $this->render('partials/_summative-form.php', ['records' => $records,'pages' => $pages,'freezeState' => $freezeState, 'isEditable' => $isEditable]) ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--Page content end-->
        <div class="clearfix"></div>
    </div>
</div>

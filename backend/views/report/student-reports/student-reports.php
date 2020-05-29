<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'Student Reports';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/rc-wise-students']) ?>"><?= $this->title; ?></a></li>

                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?=
                                    $this->render('partials/_student_search_form.php', [
                                    'model' => $model,
                                    'export' => '/report/student-reports/export-admission',
                                        ]);
                                ?>
                            </div>
                            </div>
                            <?php
                                    if(!empty($renderFile)){
                                    echo   $this->render($renderFile, [
                                            'reports' => $reports,
                                            'totalReport' => $totalReport,
                                            'academicYearReport' => $academicYearReport,
                                            'regionalReport' => $regionalReport, 
                                            'streamReport' => $streamReport,
                                            'blockReport' =>$blockReport,
                                            'addSelect' => $addSelect,
                                        ]);
                                    }
                            ?>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>


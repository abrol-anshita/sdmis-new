<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'Student Reports';
$url =  Url::toRoute(['/medium/save']);

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                 
                    <!-- <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/rc-wise-students']) ?>"><?= $this->title; ?></a></li>

                    </ul> -->
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                               
                                <?=
                                    $this->render('partials/_student_search_form.php', [
                                            'model' => $model,
                                            'export' => '/report/student-reports/export-admission',
                                            'print' => '/report/student-reports/print-admission',
                                        ]);
                                ?>
                            </div>
                            </div>
                            <?php
                                    if(!empty($renderFile)){
                                    echo   $this->render($renderFile, [
                                            'reports' => $reports,
                                        ]);
                                    }
                            ?>
                    </section>
                </div> 
            </div>
        </div>
     </div>
</div>


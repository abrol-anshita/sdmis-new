<?php
use yii\helpers\Url;

$this->title = 'Summative Assessment';
$this->registerJs("SummativeAssessmentController.summary();");


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Summative Assessment', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>

        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('partials/_search-form.php', ['model' => $model]) ?>
                </div>
            </div>
        </div>
        <div class="adm-c-tableGrid__container">
            <div class="adm-c-tableGrid__box table-responsive">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive scrolling ">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="5%"  style="text-align:center; vertical-align:middle; font-weight:bold; width:5%">SN</th>
                                        <th width="10%" style="text-align:center; vertical-align:middle; font-weight:bold; width:10%">NAME</th>
                                        <th width="10%" style="text-align:center; vertical-align:middle; font-weight:bold; width:10%">ENROLLMENT NO</th>
                                        <th width="10%" style="text-align:center; vertical-align:middle; font-weight:bold; width:10%">REFERENCE NO</th>
                                        <th width="15%" style="text-align:center; font-weight:bold; width:15%">EXAM DATE</th>
                                        <!-- <th width="15%" style="text-align:center; font-weight:bold; width:15%">EXAMINER</th> -->
                                        <th width="15%" style="text-align:center; font-weight:bold; width:15%">SUMMATIVE MARKS</th>
                                        <th width="15%" style="text-align:center; font-weight:bold; width:15%">MAXIMUM MARKS</th>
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
        </div>
            
        
</div>

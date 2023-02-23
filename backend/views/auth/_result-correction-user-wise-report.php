<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParams = Yii::$app->request->queryParams;
$queryString = "";
use yii\helpers\Url;

$this->title = "Result Correction User Wise Number of Result Correction Requests";
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="adm-c-alert__customized">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
                    <div class="filters-wrapper  adm-u-pad7_10">
                    <?= $this->render('partials/_rc_user_search-form', ['model' => $model])?>
                </div>
                    <div class="table-responsive scrolling" style="width: 99%;">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>Username</th>
                                <th>Result Correction Type</th>
                                <th>Request Date</th>
                                <th>Student Name</th>
                                <th>Enrollment No.</th>
                                <th>Subject Code</th>
                                <th>Request Id</th>
                                <th>Request Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($records)):
                               $count = 1;
                                foreach ($records as $key => $record):
                                  //  echo "<pre>";print_r($records);exit;
                                  if(isset($record['assigned_user_id']) && !empty($record['assigned_user_id'])):
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['firstname'] .' '.$record['lastname']; ?></td>
                                        <td><?= $record['title']; ?></td>
                                        <td><?= date("d-m-Y", strtotime($record['request_date'])); ?></td>
                                        <td><?= $record['name']; ?></td>
                                        <td><?= $record['enrollment_no']; ?></td>
                                        <td align="center"><?= $record['subject_code']; ?></td>
                                        <td><?= $record['request_id']; ?></td>
                                        <td><?= $record['request_status']; ?></td>
                                    </tr>
                                    <?php
                                 endif;   
                                endforeach; ?>                      
                            <?php endif;
                            ?>
                        </tbody>
                    </table>
                    <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                            <div class="grid__results-summary">
                                
                            </div>
                            <div class="summary-actions">
                                
                                <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



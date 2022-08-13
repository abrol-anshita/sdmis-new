<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\OtpLogs;
use common\models\Permission;

$this->title = 'Account Report';

$courses = common\models\Course::getCourseDropdown();
$streams = common\models\Stream::getStreamDropdown();
$blocks = common\models\Block::getBlockDropdown();

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Report', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
            <?= $this->render('partials/_search-form.php', ['model' => $model]) ?>
            </div>

                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
              
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/account/index']) ?>">All Fee</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/registration']) ?>">Admission</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/exam-fee']) ?>">Exam Fee</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/eservice']) ?>">Eservice</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/recheck']) ?>">Recheck</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/tma-fee']) ?>">TMA</a></li>
                    </ul>
                    
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Account Report</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                               
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <?php if (!empty($model->regional_code) || !empty($model->group_by_regional)): ?>
                                                <th>Regional Center</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->group_by_course)): ?>
                                                <th>Course</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->type) || !empty($model->group_by_payment)): ?>
                                                <th>Bank</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->account_head) || !empty($model->group_by_account_head)): ?>
                                                <th>Account Head</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->social_category)): ?>
                                                <th>Social Category</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->gender) || !empty($model->group_by_gender)): ?>
                                                <th>Gender</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->group_by_month)): ?>
                                                <th>Month</th>
                                            <?php endif; ?>
                                            <th class="scrolling__element head">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $total = 0;
                                        foreach ($accounts as $account):
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <?php if (!empty($model->regional_code) || !empty($model->group_by_regional)): ?>
                                                    <td><?= $account['regionalName'] ?></td>
                                                 <?php endif; ?>
                                                <?php if (!empty($model->group_by_course)): ?>
                                                    <td><?= !empty($courses[$account['course_code']]) ? $courses[$account['course_code']] : $account['course_code'] ?></td>
                                                <?php endif; ?>
                                                <?php if (!empty($model->type) || !empty($model->group_by_payment)): ?>
                                                    <td><?= $account['payee_bank'] ?></td>
                                                <?php endif; ?>
                                                <?php if (!empty($model->account_head) || !empty($model->group_by_account_head)): ?>
                                                    <td><?= common\models\report\AccountSearchForm::accountHeadArr($account['account_head']) ?></td>
                                                <?php endif; ?>
                                                <?php if (!empty($model->social_category)): ?>
                                                    <td>OBC</td>
                                                <?php endif; ?>
                                                <?php if (!empty($model->gender) || !empty($model->group_by_gender)): ?>
                                                    <td><?= ucfirst($account['gender']) ?></td>
                                                <?php endif; ?>
                                                <?php if (!empty($model->group_by_month)): ?>
                                                    <td><?= $account['month'] ?></td>
                                                <?php endif; ?>
                                                    <td class="scrolling__element"><?= number_format((int) $account['amount'], 2) ?></td>
                                            </tr>
                                            <?php $total = floatval($total) + floatval($account['amount']) ?>
                                            <?php $i++; ?>
                                        <?php endforeach; ?>
                                        <tr class="bg__grey"><td colspan="7" ><b>Grand Total</b></td><td class="scrolling__element bg__grey pull-right"><strong><?= number_format((int)$total, 2) ?></strong></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div> 
            </div>
       
    </section>
</div>
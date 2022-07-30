<?php //

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'Student list who paid exam fee with subjects';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Reports', 'url' => Url::toRoute(['home/index'])];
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
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
               <a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/subject-wise-examfee']) ?>"></a>
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
        
                                <?=
                                $this->render('partials/_subject-wise-examfee.php', [
                                    'model' => $model,
                                    'target' => 'subject-wise-examfee',
                                    'export' => '/report/student-reports/subject-wise-examfee-export'])
                                ?>
                           </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Student Name</th>
                                            <th>Enrollment No</th>
                                            <th>Subject Name</th>
                                            <th>Region Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
//                                            echo "<pre>";print_r(Yii::$app->request->get('page'));exit;
                                            if (is_null(Yii::$app->request->get('page')) || Yii::$app->request->get('page') == intval(1) || empty(Yii::$app->request->get('page'))) {
                                                $i = 1;
                                            }
                                            else {
                                                $a = Yii::$app->request->get('page') * intval(10);
                                                $b = $a - intval(19);
                                                $i = $a + $b;
                                            }
                                            $total = 0;
                                            foreach ($reports as $report):
                                              //  $total += $report['totalCount'];
                                         
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['studentname'] ?></td>
                                                    <td><?= $report['enrollmentno'] ?></td>
                                                    <td><?= $report['subjectname'] ?></td>
                                                    <td><?= $report['regional'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                          
                                            <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?> 
                                        <?php else: ?>
                                            <tr><td colspan="5"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
   
</div>


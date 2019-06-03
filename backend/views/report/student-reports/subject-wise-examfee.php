<?php //

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'Student list who paid exam fee with subjects';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/subject-wise-examfee']) ?>"><?= $this->title; ?></a></li>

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
    </section>
</div>


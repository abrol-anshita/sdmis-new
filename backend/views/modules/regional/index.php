<?php
use \yii\helpers\Url;
$this->title = 'Summary';
$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['modules/regional/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                     <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SR</th>
                                            <th>Course</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Unpaid</th>
                                            <th>Confirmed</th>
                                            <th>Pending</th>
                                            <th>Rejected</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($totalStudentModel !== NULL): ?> 
                                            <?php
                                            $i = 1;
                                            foreach ($totalStudentModel as $course => $student):
                                                ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><a href="<?= \yii\helpers\Url::toRoute(['modules/regional/study-center', 'code' => $course]) ?>" class="link-blue"><?= $student['name'] ?></a></td>
                                                    <td><?= $student['total'] ?></td>
                                                    <td><?= isset($student['paid']) ? $student['paid'] : 0 ?></td>
                                                    <td><?= isset($student['unpaid']) ? $student['unpaid'] : 0 ?></td>
                                                    <td><?= isset($student['Approved']) ? $student['Approved'] : 0 ?></td>
                                                    <td><?= isset($student['Pending']) ? $student['Pending'] : 0 ?></td>
                                                    <td><?= isset($student['Rejected']) ? $student['Rejected'] : 0 ?></td>
                                                </tr>
                                            <?php endforeach; ?>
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

<?php
$this->title = "Registration Dashboard";

//echo '<pre>'; print_r($counters);die;
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable table__structure__additioanl-design">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title has-padding-bottom-10 has-padding-top-10">Stream Wise Counters</div>
                                </div>
                            </div>
                            <div class="grid-view">
                                <div class="table-responsive scrolling noFix">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Total</th>
                                                <th>Unpaid</th>
                                                <th>Paid</th>
                                                <th>Approved</th>
                                                <th>Verified</th>
                                                <th>Approved(%)</th>
                                                <th>Verified(%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($counters as $key => $classWise): ?>
                                                <?php if($key  != 'grand-total'): ?>
                                                    <tr>
                                                        <td colspan="8" class="highlight highlight--tc"><?= strtoupper($key) ?></td>
                                                    </tr>
                                                    <?php foreach ($classWise as $class => $count): ?>
                                                        <tr>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>"><?= strtoupper($class) ?></td>
                                                            <td class="total <?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['total']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['unpaid']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['paid']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'total-count' : '' ?>"><span class="fa fa-check-circle"></span><?= $count['approved']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'total-count' : '' ?>"><span class="fa fa-check-circle"></span><?= $count['verified']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['approved']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['verified']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td class="total-count d2">Grand Total</td>
                                                        <td class="total-count d2"><?= $classWise['total']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['unpaid']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['paid']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle"></span><?= $classWise['approved']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle"></span><?= $classWise['verified']; ?></td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['approved']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['verified']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
$this->title = 'Transaction Details';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                
            </div>
            <div class="is__review-section has-margin-top-20">
                <div class="is__review-section--title">
                    <form method="GET" action="" autocomplete="off">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <input type="hidden" name="guid" value="<?= $model->guid ?>" />
                            <input type="text" autocomplete="off" class="form-control" name="Transaction[id]" placeholder="Transaction ID" value="<?= isset(\Yii::$app->request->queryParams['Transaction']['id']) ? \Yii::$app->request->queryParams['Transaction']['id'] : '' ?>"/>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <input type="text" autocomplete="off" class="form-control datePicker" name="Transaction[date]" placeholder="Transaction Date" value="<?= isset(\Yii::$app->request->queryParams['Transaction']['date']) ? \Yii::$app->request->queryParams['Transaction']['date'] : '' ?>"/>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <button type="submit" class="button blue small">Search</button>
                            <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                                <a class="button grey pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <div class="clearfix"></div>
                </div>
                <div class="table__structure">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Reference No</th>
                                    <th>Name</th>
                                    <th>Stream</th>
                                    <th>Course</th>
                                    <th>State</th>
                                    <th>Medium</th>
                                    <th>Enrollment No</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= $model->reference_no; ?></td>
                                    <td><?= $model->name; ?></td>
                                    <td><?= (isset($model->streamCode->name)) ? $model->streamCode->name : ''; ?></td>
                                    <td><?= isset($model->courseCode->name) ? $model->courseCode->name : ''; ?></td>
                                    <td><?= isset($model->stateCode->name) ? $model->stateCode->name : ''; ?></td>
                                    <td><?= isset($model->mediumCode->name) ? $model->mediumCode->name: ''; ?></td>
                                    <td><?= $model->enrollment_no ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                <div class="table__structure">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>ID</th>
                                    <th>Txn ID</th>
                                    <th>Module</th>
                                    <th>Bank</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Mode</th>
                                    <th>Consumed</th>
                                    <th>Transaction Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($transactions)): ?>
                                    <?php
                                    $i = 1;
                                    foreach ($transactions as $transaction):
                                        ?>
                                        <tr>
                                            <td><?= $i; ?></td>
                                            <td><?= $transaction['gateway_id']; ?></td>
                                            <td><?= $transaction['transaction_id']; ?></td>
                                            <td><?= (!empty($transaction['module'])) ? ucwords(str_replace("_", " ", strtolower($transaction['module']))) : '' ?></td>
                                            <td><?= $transaction['type'] ?></td>
                                            <td><?= $transaction['amount'] ?></td>
                                            <?php if ($transaction['status'] == common\models\Transaction::TYPE_STATUS_PAID): ?>
                                                <td class="text__green"><?= $transaction['status'] ?></td>
                                            <?php else: ?>
                                                <td class="text__red"><?= $transaction['status'] ?></td>
                                            <?php endif; ?>
                                            <td><?= $transaction['payment_mode'] ?></td>
                                            <td><?= $transaction['is_consumed'] == 1 ? 'Yes' : 'No' ?></td>
                                            <td><?= !empty($transaction['modified_on']) ? date('d-m-Y H:i:s', $transaction['modified_on']) : '' ?></td>
                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                <?php else: ?> 
                                    <tr><td colspan="8" class="text-center">No Transaction history found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>   
            </div>
        </div>
    </section>
</div>

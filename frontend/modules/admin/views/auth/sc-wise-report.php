<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
$rcList = \common\models\Regional::getRegionalCenterDropdown();
?>
<?php $this->beginPage() ?>
<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?= Html::csrfMetaTags() ?>
        
        <title><?= Html::encode($this->title) ?></title>
        <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>admin//dist/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-16x16.png">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/css/bootstrap.min.css" />
        <link rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/css/default.css" />
        
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 p-0">
                    <div class="header">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/images/nios-logo-main.png" alt="NIOS-logo" class="img-fluid logo" />
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="body-content__wrapper">
                        <h1 class="main-title">Study Center wise admission data status</h1>
                        <div class="filters">
                            <form action="<?= \yii\helpers\Url::toRoute(['auth/study-center-wise-report']) ?>" method="get" id="study-center-wise-report">
                            <ul>
                                <li>
                                    <div class="form-group">
                                        <select name="regional" class="form-control">
                                            <option value="">All Regional</option>
                                            <?php foreach ($rcList as $code => $rcName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regional']) && $queryParams['regional'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <select name="stream" class="form-control">
                                            <option value="">All Stream</option>
                                            <option value="<?= \common\models\Stream::STREAM_1CODE ?>" <?= (isset($queryParams['stream']) && $queryParams['stream'] == \common\models\Stream::STREAM_1CODE) ? 'selected' : '' ?>>Stream 1</option>
                                            <option value="<?= \common\models\Stream::STREAM_2CODE ?>" <?= (isset($queryParams['stream']) && $queryParams['stream'] == \common\models\Stream::STREAM_2CODE) ? 'selected' : '' ?>>Stream 2</option>
                                        </select>                
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <select name="course" class="form-control">
                                            <option value="">Select Course</option>
                                            <option value="<?= \common\models\Course::SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == \common\models\Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                            <option value="<?= \common\models\Course::SENIOR_SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == \common\models\Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                        </select>                
                                    </div>
                                </li>
                                <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/study-center-wise-report']) ?>" class="btn button blue">Reset</a></li>
                            </ul>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table-customized table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>STUDY CENTER</th>
                                        <th>REGIONAL CENTER</th>
                                        <th>TOTAL</th>
                                        <th>APPROVED</th>
                                        <th>VERIFIED</th>
                                        <th>PAID</th>
                                        <th>APPROVED(%)</th>
                                        <th>VERIFIED(%)</th>
                                        <th>UNPAID</th>
                                        <th>REJECTED</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php 
                                    if(!empty($records)):
                                    $count = 1;
                                    $grandTotal = [];
                                    foreach ($records as $key => $record): 
                                        $grandTotal['total'] = (isset($grandTotal['total'])) ? $grandTotal['total'] +  $record['total'] : $record['total'];
                                        $grandTotal['paid'] = (isset($grandTotal['paid'])) ? $grandTotal['paid'] +  $record['paid'] : $record['paid'];
                                        $grandTotal['approved'] = (isset($grandTotal['approved'])) ? $grandTotal['approved'] +  $record['approved'] : $record['approved'];
                                        $grandTotal['verified'] = (isset($grandTotal['verified'])) ? $grandTotal['verified'] +  $record['verified'] : $record['verified'];
                                        $grandTotal['unpaid'] = (isset($grandTotal['unpaid'])) ? $grandTotal['unpaid'] +  $record['unpaid'] : $record['unpaid'];
                                        $grandTotal['rejected'] = (isset($grandTotal['rejected'])) ? $grandTotal['rejected'] +  $record['rejected'] : $record['rejected'];
                                    ?>
                                    <tr>
                                        <td><?= $count++; ?></td>
                                        <td><?= $record['study_center']; ?></td>
                                        <td><?= $record['regional'].'-'.$rcList[$record['regional']]; ?></td>
                                        <td><?= $record['total']; ?></td>
                                        <td><?= $record['approved']; ?></td>
                                        <td><?= $record['verified']; ?></td>
                                        <td><?= $record['paid']; ?></td>                                        
                                        <td><?= (!empty($record['paid'])) ? round(sprintf('%0.2f', (($record['approved']/$record['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td><?= (!empty($record['paid'])) ? round(sprintf('%0.2f', (($record['verified']/$record['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td><?= $record['unpaid']; ?></td>
                                        <td><?= $record['rejected']; ?></td>
                                    </tr>
                                    <?php 
                                        endforeach; 
                                    ?>
                                    <!--<tr>
                                        <td>25</td>
                                        <td>Non-Allocated Region</td>
                                        <td>11550</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>11550</td>
                                        <td>0</td>
                                    </tr>-->
                                    <tr>
                                        <td colspan="3" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                        <td class="total-highlight"><?= $grandTotal['total'] ?></td>
                                        <td class="total-highlight"><?= $grandTotal['approved'] ?></td>
                                        <td class="total-highlight"><?= $grandTotal['verified'] ?></td>
                                        <td class="total-highlight"><?= $grandTotal['paid'] ?></td>
                                        <td class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['approved']/$grandTotal['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['approved']/$grandTotal['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td class="total-highlight"><?= $grandTotal['unpaid'] ?></td>
                                        <td class="total-highlight"><?= $grandTotal['rejected'] ?></td>
                                    </tr>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/js/jquery-3.3.1.slim.min.js"></script>
        <script src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/js/popper.min.js"></script>
        <script src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/report/dist/js/bootstrap.min.js"></script>
        
        <script>
            $(document).ready(function(){
                $('select').on('change', '', function(e){
                    $('#study-center-wise-report').submit();
                });
            })
        </script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;

$queryParam = Yii::$app->request->queryParams;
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
        <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-16x16.png">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <!-- Bootstrap CSS -->
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
        <?php endif; ?>
        <style type="text/css">
            body {
                background: #eeeeee none repeat scroll 0 0;
                font-family: 'NunitoSemiBold', Arial, sans-serif;
                font-size: 14px;
            }
            .header {
                background: #ffffff none repeat scroll 0 0;
                border-bottom: 2px solid rgba(0,0,0,0.15);
                padding: 15px;
                text-align: center;
            }
            .header .logo {
                max-width: 320px;
            }
            .body-content__wrapper {
                background: #fff none repeat scroll 0 0;
                -webkit-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -moz-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -ms-box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                box-shadow: 0px 0px 47px -8px rgba(0,0,0,0.4);
                -webkit-border-radius: 6px;
                -moz-border-radius: 6px;
                -ms-border-radius: 6px;
                border-radius: 6px;
                margin: 2.5rem 0;
                padding: 2.25rem
            }
            .body-content__wrapper .main-title{
                color: #023e86;
                font-size: 22px;
                line-height: 2.1rem;
            }
            .body-content__wrapper .table-customized {
                border: 1px solid #dee2e6;
            }
            .body-content__wrapper .table-customized th {
                background: #f7f7f7 none repeat scroll 0 0;
                font-family: 'NunitoExtraBold', Arial, sans-serif;
            }
            .body-content__wrapper .table-customized .total-highlight {
                background: #f4e6d8 none repeat scroll 0 0;
                font-family: 'NunitoExtraBold', Arial, sans-serif;
            }
            .body-content__wrapper .filters ul {
                list-style: none;
                padding: 0px;
                display: -webkit-box;
                display: -moz-box;
                display: -ms-flexbox;
                display: -webkit-flex;
                display: flex;
                margin: 0 -10px;
            }

            .body-content__wrapper .filters ul li {
                flex: 1 0 auto;
                margin: 0 10px;
            }
            .body-content__wrapper .filters ul li .form-group .form-control:focus {
                box-shadow: none;
            }
            .body-content__wrapper .filters ul li.action-btn {
                max-width: 150px;
            }
            .body-content__wrapper .filters ul li.action-btn .button {
                background: #023e86 none repeat scroll 0 0;
                width: 100%;
                border: none;
                color: #ffffff;
                -webkit-border-radius: 4px;
                -moz-border-radius: 4px;
                -ms-border-radius: 4px;
                border-radius: 4px;
                height: 38px;
                cursor: pointer;
            }
            @media screen and (max-width: 567px) {
                .body-content__wrapper .filters ul {
                    -webkit-flex-direction: column;
                    -moz-flex-direction: column;
                    -ms-flex-direction: column;
                    flex-direction: column;
                    -webkit-box-orient: vertical;
                    -moz-box-orient: vertical;
                    -ms-box-orient: vertical;
                    box-orient: vertical;
                }
                .body-content__wrapper .filters ul li.action-btn {
                    max-width: 100%;
                    margin-bottom: 20px; 
                }
            }
        </style>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 p-0">
                    <div class="header">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main.png" alt="NIOS-logo" class="img-fluid logo" />
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="body-content__wrapper">
                        <h1 class="main-title">Regional center wise admission data status</h1>
                        <div class="filters">
                            <form action="<?= \yii\helpers\Url::toRoute(['auth/rc-wise-report']) ?>" method="get" id="rc-wise-report">
                            <ul>
                                <li>
                                    <div class="form-group">
                                        <select name="stream" class="form-control">
                                            <option value="">All Stream</option>
                                            <option value="11" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 11) ? 'selected' : '' ?>>Stream 1 - Block 1</option>
                                            <option value="12" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 12) ? 'selected' : '' ?>>Stream 1 - Block 2</option>
                                            <option value="<?= Stream::STREAM_2CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_2CODE) ? 'selected' : '' ?>>Stream 2</option>
                                            <option value="<?= Stream::STREAM_3CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_3CODE) ? 'selected' : '' ?>>On-Demand</option>
                                        </select>                
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <select name="course" class="form-control">
                                            <option value="">Select Course</option>
                                            <option value="<?= Course::SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                            <option value="<?= Course::SENIOR_SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                        </select>                
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <select name="column" class="form-control">
                                            <option value="">Select Column</option>
                                            <option value="<?= 'regional' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'regional') ? 'selected' : '' ?>>REGIONAL CENTER</option>
                                            <option value="<?= 'total' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'total') ? 'selected' : '' ?>>TOTAL</option>
                                            <option value="<?= 'paid' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'paid') ? 'selected' : '' ?>>PAID</option>
                                            <option value="<?= 'unpaid' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'unpaid') ? 'selected' : '' ?>>UNPAID</option>
                                            <option value="<?= 'approved' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'approved') ? 'selected' : '' ?>>APPROVED</option>
                                            <option value="<?= 'approved_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'approved_percentage') ? 'selected' : '' ?>>APPROVED(%)</option>
                                            <option value="<?= 'verified' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'verified') ? 'selected' : '' ?>>VERIFIED</option>                                           
                                            <option value="<?= 'verified_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'verified_percentage') ? 'selected' : '' ?>>VERIFIED(%)</option>
                                            <option value="<?= 'doc_required' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'doc_required') ? 'selected' : '' ?>>DOCUMENT REQUIRED</option>
                                            <option value="<?= 'doc_required_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'doc_required_percentage') ? 'selected' : '' ?>>DOCUMENT REQUIRED(%)</option>
                                            <option value="<?= 'pending' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'pending') ? 'selected' : '' ?>>PENDING</option>
                                            <option value="<?= 'pending_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'pending_percentage') ? 'selected' : '' ?>>PENDING(%)</option>
                                            <option value="<?= 'provisional_approved' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'provisional_approved') ? 'selected' : '' ?>>PROVISIONAL APPROVED</option>
                                            <option value="<?= 'provisional_approved_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'provisional_approved_percentage') ? 'selected' : '' ?>>PROVISIONAL APPROVED(%)</option>
                                            <option value="<?= 'rejected' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'rejected') ? 'selected' : '' ?>>REJECTED</option>
                                        </select>                
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <select name="order" class="form-control">
                                            <option value="<?= 'SORT_ASC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_ASC') ? 'selected' : '' ?>>SORT_ASC</option>
                                            <option value="<?= 'SORT_DESC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_DESC') ? 'selected' : '' ?>>SORT_DESC</option>
                                        </select>                
                                    </div>
                                </li>
                                <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/rc-wise-report']) ?>" class="btn button blue">Reset</a></li>
                                <li><p><?= date('d-M-Y H:i:s') ?></p></li>
                            </ul>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>REGIONAL CENTER</th>
                                        <th>TOTAL</th>
                                        <th>PAID</th>
                                        <th>UNPAID</th>
                                        <th>APPROVED</th>
                                        <th>APPROVED(%)</th>
                                        <th>VERIFIED</th>
                                        <th>VERIFIED(%)</th>
                                        <th>DOCUMENT REQUIRED</th>
                                        <th>DOCUMENT REQUIRED(%)</th>
                                        <th>PENDING</th>
                                        <th>PENDING(%)</th>
                                        <th>PROVISIONAL APPROVED</th>
                                        <th>PROVISIONAL APPROVED(%)</th>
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
                                        $grandTotal['doc_required'] = (isset($grandTotal['doc_required'])) ? $grandTotal['doc_required'] +  $record['doc_required'] : $record['doc_required'];
                                        $grandTotal['pending'] = (isset($grandTotal['pending'])) ? $grandTotal['pending'] +  $record['pending'] : $record['pending'];
                                        $grandTotal['provisional_approved'] = (isset($grandTotal['provisional_approved'])) ? $grandTotal['provisional_approved'] +  $record['provisional_approved'] : $record['provisional_approved'];
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['regional']; ?></td>
                                        <td align="right"><?= $record['total']; ?></td>
                                        <td align="right"><?= $record['paid']; ?></td>
                                        <td align="right"><?= $record['unpaid']; ?></td>
                                        <td align="right"><?= $record['approved']; ?></td>
                                        <td align="right" bgcolor="#e6fff3"><?= $record['approved_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['verified']; ?></td>
                                        <td align="right" bgcolor="#e6fff3"><?= $record['verified_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['doc_required']; ?></td>                                        
                                        <td align="right"><?= $record['doc_required_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['pending']; ?></td>                                        
                                        <td align="right"><?= $record['pending_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['provisional_approved']; ?></td>                                        
                                        <td align="right"><?= $record['provisional_approved_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['rejected']; ?></td>
                                    </tr>
                                    <?php 
                                        endforeach; 
                                    ?>
                                    <?php if(isset($nonAllocated['total'])&& !empty($nonAllocated['total'])): ?>
                                    <tr>
                                        <td colspan="2" align="center"><strong>Non-Allocated Region</strong></td>
                                        <td align="right"><?= $nonAllocated['total'] ?></td>
                                        <td align="right">0</td>
                                        <td align="right"><?= $nonAllocated['total'] ?></td>
                                        <td align="right">0</td>
                                        <td align="right" bgcolor="#e6fff3">0%</td>
                                        <td align="right">0</td>
                                        <td align="right" bgcolor="#e6fff3">0%</td>
                                        <td align="right">0</td>
                                        <td align="right">0%</td>
                                        <td align="right">0</td>
                                        <td align="right">0%</td>
                                        <td align="right">0</td>
                                        <td align="right">0%</td>
                                        <td align="right">0</td>
                                    </tr>
                                    <?php 
                                        $grandTotal['total'] =  ($grandTotal['total'] + $nonAllocated['total']);
                                        $grandTotal['unpaid'] =  ($grandTotal['unpaid'] + $nonAllocated['total']);
                                        endif; 
                                    ?>
                                    <tr>
                                        <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['total'] ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['paid'] ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['unpaid'] ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['approved'] ?></td>
                                        <td align="right" class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['approved']/$grandTotal['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['verified'] ?></td>
                                        <td align="right" class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['verified']/$grandTotal['paid'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['doc_required'] ?></td>
                                        <td align="right" class="total-highlight"><?= (!empty($grandTotal['doc_required'])) ? round(sprintf('%0.2f', (($grandTotal['doc_required']/$grandTotal['total'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['pending'] ?></td>
                                        <td align="right" class="total-highlight"><?= (!empty($grandTotal['pending'])) ? round(sprintf('%0.2f', (($grandTotal['pending']/$grandTotal['total'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['provisional_approved'] ?></td>
                                        <td align="right" class="total-highlight"><?= (!empty($grandTotal['provisional_approved'])) ? round(sprintf('%0.2f', (($grandTotal['provisional_approved']/$grandTotal['total'])*100))) . '%' : 0 . '%'; ?></td>
                                        <td align="right" class="total-highlight"><?= $grandTotal['rejected'] ?></td>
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
        <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
            <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
        <?php endif; ?>
        <script type="text/javascript">
            var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
            var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
        </script>
        
        <script>
            $(document).ready(function(){
                $('select').on('change', '', function(e){
                    $('#rc-wise-report').submit();
                });
            })
        </script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
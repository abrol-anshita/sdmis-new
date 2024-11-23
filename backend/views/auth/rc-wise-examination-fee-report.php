<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\AcademicYear;

$this->registerJs("ExamCenterController.getState()");
$this->registerJs("ExamCenterController.getDistrict()");
$this->registerJs('RegistrationController.getStateByCountry();');
$this->registerJs('RegistrationController.getDistrictByState();');

$actionId = $this->context->action->id;
$queryParam = Yii::$app->request->queryParams;
$this->title = $actionId;

$currentSession = '';
if (!empty($activeExamBlock)) {
    $queryParam['academicYearCode'] = $activeExamBlock['academicYearCode'];
    $queryParam['blockCode'] = $activeExamBlock['blockCode'];
}

if (isset($queryParam['blockCode']) && $queryParam['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE) {
    $currentSession = 'April-May-' . $queryParam['academicYearCode'];
}
elseif (isset($queryParam['blockCode']) && $queryParam['blockCode'] == \common\models\Block::STREAM_1BLOCK_2_CODE) {
    $currentSession = 'Oct-Nov-' . $queryParam['academicYearCode'];
}
$queryString = '?';
foreach ($queryParam as $key => $value) {
    $queryString .= $key . '=' . $value . '&';
}

$accountHead = common\models\AccountHead::getAccountHeadTitleDropdown(['parentCode' => common\models\AccountHead::TYPE_PUBLIC_EXAMINATION]);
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
            <link type="text/css" rel="stylesheet" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.css?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>" />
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
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024-new.png" alt="NIOS-logo" class="img-fluid logo" />
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="body-content__wrapper">
                        <h1 class="main-title">
                            <?= ($actionId == 'rc-wise-examination-report') ? 'Regional centre wise examination status(' . $currentSession . ')' : 'Regional centre wise examination fee status(' . $currentSession . ')' ?> [<?= date('d-M-Y H:i:s') ?>]
                        </h1>
                        <div class="filters">
                            <form action="<?= \yii\helpers\Url::toRoute(['auth/' . $actionId]) ?>" method="get" id="rc-wise-fee-report">
                                <ul>
                                    <li>
                                        <div class="form-group">
                                            <select name="type" class="form-control">
                                                <option value="current" <?= (isset($queryParam['type']) && $queryParam['type'] == 'current') ? 'selected' : '' ?>>Current Session</option>
                                                <option value="archieve" <?= (isset($queryParam['type']) && $queryParam['type'] == 'archieve') ? 'selected' : '' ?>>Archieve Session</option>
                                            </select>                
                                        </div>
                                    </li>
                                    <li>
                                        <div class="form-group">
                                            <select name="academicYearCode" class="form-control" required="required">
                                                <option value="">Select Column</option>
                                                <?php foreach (\common\models\StudentExamSubject::getAcademicYearArr(AcademicYear::ACADEMIC_YEAR_2025) as $code => $name): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                                <?php endforeach; ?>

                                            </select>                
                                        </div>
                                    </li>
                                    <li>
                                        <div class="form-group">
                                            <select name="blockCode" class="form-control">
                                                <option value="">Select Column</option>
                                                <option value="<?= common\models\Block::BLOCK_2CODE ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == common\models\Block::BLOCK_2CODE) ? 'selected' : '' ?>>Oct/Nov</option>
                                                <option value="<?= common\models\Block::BLOCK_1CODE ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == common\models\Block::BLOCK_1CODE) ? 'selected' : '' ?>>April/May</option>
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
                                            <select name="countryName" class="form-control country" >
                                                <option value="">Select Country</option>
                                                <?php foreach (\common\models\location\Country::getCountryDropdown() as $code => $name): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParam['countryName']) && $queryParam['countryName'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                                <?php endforeach; ?>

                                            </select>                
                                        </div>
                                    </li>
                                    <li>
                                        <div class="form-group">
                                            <select name="regionalStateName" class="form-control state">
                                                <option value="">Select State</option>
                                                <?php foreach (\common\models\location\State::getStateDropdown() as $code => $name): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParam['regionalStateName']) && $queryParam['regionalStateName'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                                <?php endforeach; ?>

                                            </select>                
                                        </div>
                                    </li>
                                </ul>
                                <ul style="margin-top: 10px;">
                                    <li>
                                        <div class="form-group">
                                            <select name="regionalDistrictName" class="form-control district" >
                                                <option value="">Select District</option>
                                                <?php foreach (\common\models\location\District::getDistrictDropdown() as $code => $name): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParam['regionalDistrictName']) && $queryParam['regionalDistrictName'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                                <?php endforeach; ?>

                                            </select>                
                                        </div>
                                    </li>
                                    <li>
                                        <div class="form-group">
                                            <select name="column" class="form-control">
                                                <option value="">Select Column</option>
                                                <?php if (!isset($queryParam['regionalCode'])): ?>
                                                    <option value="<?= 'regional' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'regional') ? 'selected' : '' ?>>REGIONAL CENTRE</option>
                                                <?php else: ?>
                                                    <option value="<?= 'studyCenterName' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'studyCenterName') ? 'selected' : '' ?>>STUDY CENTRE</option>
                                                <?php endif; ?>
                                                <?php if ($actionId == 'rc-wise-examination-report'): ?>
                                                    <option value="<?= 'old_student' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'old_student') ? 'selected' : '' ?>>OLD STUDENT</option>
                                                    <option value="<?= 'new_student' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'new_student') ? 'selected' : '' ?>>NEW STUDENT</option>
                                                <?php endif; ?>
                                                <option value="<?= 'total' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'total') ? 'selected' : '' ?>>TOTAL STUDENT</option>
                                                <?php if ($actionId == 'rc-wise-examination-fee-report'): ?>
                                                    <option value="<?= 'total_fee' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'total_fee') ? 'selected' : '' ?>>TOTAL FEE</option>
                                                <?php endif; ?>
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
                                    <li class="action-btn">
                                        <?php if (isset($queryParam['regionalCode'])): ?>
                                            <input type="hidden" name="regionalCode" value="<?= $queryParam['regionalCode'] ?>" class="btn button" />
                                        <?php endif; ?>
                                        <input type="submit" value="Search" class="btn button" />
                                    </li>
                                    <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/' . $actionId]) ?>" class="btn button blue">Reset</a></li>
                                </ul>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align:center">SR NO.</th>
                                        <th style="text-align:center">
                                            <?php if (!isset($queryParam['regionalCode'])): ?>
                                                REGIONAL CENTRE
                                            <?php else: ?>
                                                STUDY CENTRE
                                            <?php endif; ?>
                                        </th>
                                        <?php if ($actionId == 'rc-wise-examination-report'): ?>
                                            <th style="text-align:center">OLD STUDENT</th>
                                            <th style="text-align:center">NEW STUDENT</th>
                                        <?php endif; ?>
                                        <th style="text-align:center">TOTAL STUDENT</th>
                                        <?php if ($actionId == 'rc-wise-examination-fee-report'): ?>
                                            <th style="text-align:center">TOTAL FEE</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    if (!empty($records)):
                                        $count = 1;
                                        $grandTotal = [];
                                        foreach ($records as $key => $record):
                                            $grandTotal['totalStudent'] = (isset($grandTotal['totalStudent'])) ? $grandTotal['totalStudent'] + $record['total'] : $record['total'];
                                            if ($actionId == 'rc-wise-examination-report') {
                                                $grandTotal['totalOldStudent'] = (isset($grandTotal['totalOldStudent'])) ? $grandTotal['totalOldStudent'] + $record['old_student'] : $record['old_student'];
                                                $grandTotal['totalNewStudent'] = (isset($grandTotal['totalNewStudent'])) ? $grandTotal['totalNewStudent'] + $record['new_student'] : $record['new_student'];
                                            }
                                            if(isset($record['total_fee'])) {
                                                $grandTotal['totalFee'] = (isset($grandTotal['totalFee'])) ? $grandTotal['totalFee'] + $record['total_fee'] : $record['total_fee'];
                                            }
                                            ?>
                                            <tr>
                                                <td align="right"><?= $count++; ?></td>
                                                <td>
                                                    <?php if (!isset($queryParam['regionalCode'])): ?>
                                                        <!-- </?php if (Yii::$app->user->isGuest): ?>
                                                            </?= $record['regional']; ?>
                                                        </?php else: ?> -->
                                                            <a style="color: #337ab7" href="<?= $queryString . 'regionalCode=' . $record['code'] ?>"><?= $record['regional']; ?></a>
                                                        <!-- </?php endif; ?> -->
                                                    <?php else: ?>
                                                        <?= $record['studyCenterName']; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <?php if ($actionId == 'rc-wise-examination-report'): ?>
                                                    <td align="right"><?= $record['old_student']; ?></td>
                                                    <td align="right"><?= $record['new_student']; ?></td>
                                                <?php endif; ?>
                                                <td align="right"><?= $record['total']; ?></td>
                                                <?php if ($actionId == 'rc-wise-examination-fee-report'): ?>
                                                    <td align="right"><?= $record['total_fee']; ?></td>
                                                <?php endif; ?>
                                            </tr>
                                            <?php
                                        endforeach;
                                        ?>
                                        <tr class="total-highlight">
                                            <td align="center" colspan="2">TOTAL</td>
                                            <?php if ($actionId == 'rc-wise-examination-report'): ?>
                                                <td align="right"><?= $grandTotal['totalOldStudent']; ?></td>
                                                <td align="right"><?= $grandTotal['totalNewStudent']; ?></td>
                                            <?php endif; ?>
                                            <td align="right"><?= $grandTotal['totalStudent']; ?></td>
                                            <?php if ($actionId == 'rc-wise-examination-fee-report'): ?>
                                                <td align="right"><?= $grandTotal['totalFee'] . '.00'; ?></td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <?php if ($actionId == 'rc-wise-examination-report'): ?>
                                                <td colspan="5">No record found! Select required filters and search again</td>
                                            <?php else: ?>
                                                <td colspan="4">No record found! Select required filters and search again</td>
                                            <?php endif; ?>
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
            <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>"></script>
        <?php endif; ?>
        <script type="text/javascript">
            var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
            var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
        </script>

        <script>
            $(document).ready(function () {
                $('select').on('change', '', function (e) {
                    //$('#rc-wise-fee-report').submit();
                });
            })
        </script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
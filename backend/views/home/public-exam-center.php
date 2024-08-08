<?php
$this->title = 'Dashboard';
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="qr_wrapper" style="padding-bottom: 0px;">
                    <div class="qr_wrapper-centerdetail">
                        <h3><?= $publicExamCenterModel['name'] ?></h3>
                        <p><?= $publicExamCenterModel['address1'] . '' . (!empty($publicExamCenterModel['address2']) ? ',' . $publicExamCenterModel['address2'] : '') . '' . (!empty($publicExamCenterModel['address3']) ? ',' . $publicExamCenterModel['address3'] : '') . '' . (!empty($publicExamCenterModel['address4']) ? ',' . $publicExamCenterModel['address4'] : '') ?></p>
                        <p><?php if (!empty($publicExamCenterModel['mobile'])): ?>
                                +91 <?= $publicExamCenterModel['mobile'] ?>
                            <?php endif; ?>
                            <?php if (!empty($publicExamCenterModel['phone_office'])): ?>
                                <?= ', ' .$publicExamCenterModel['std_code'] . '- ' . $publicExamCenterModel['phone_office'] ?>
                            <?php endif; ?></p>

                        <?php if (!empty($publicExamCenterModel['email'])): ?>
                        <p><a href="javascript:;"><?= \components\Helper::emailMasking($publicExamCenterModel['email']); ?></a></p>
                        <?php endif; ?>
                    </div>
                    <div class="qr_wrapper-scanqr"> 
                        <div class="qr--content">
                            <h4>To login faculty or flying squad App on your mobile:</h4>
                            <ul>
                                <li>Download user manual please <a target="_blank" rel="noopener noreferrer" href="https://nios-asg-static.s3.ap-south-1.amazonaws.com/static/documents/ExamCentre_AttendanceSystem_Guidelines_Oct2018.pdf" class="link-blue"><i class="fa fa-download"></i> click here</a></li>
                                <li>Download mobile application please <a href="https://nios-asg-static.s3.ap-south-1.amazonaws.com/static/mobile/nios.apk" class="link-blue"><i class="fa fa-download"></i> click here</a></li>
                                <li>Open flying squad application on you mobile</li>
                                <li>Click Scan Now button on application login screen</li>
                                <li>Point your phone to this screen to capture the code</li>
                            </ul>
                        </div>
                        <?php
                        $publicExamFormat = Yii::$app->params['public.exam'];
                        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
                        if (\common\models\PublicExamCenterAttendanceSummary::checkTodayExam($publicExamCenterModel['id'], ['existOnly' => TRUE]) && $networkCurrentTime >= $publicExamFormat['qrCode']['startTime'] && $networkCurrentTime <= $publicExamFormat['qrCode']['endTime']):
                            ?>
                            <div class="qr--code" style="height: auto;">
                                <figure>
                                    <img style="-webkit-user-select: none;cursor: zoom-in; text-align: center" src="<?= yii\helpers\Url::toRoute(['home/qr-code']) ?>">
                                </figure>
                            </div>
                        <?php else: ?>
                            <div class="qr--code" style="height: auto;">
                                <figure>
                                    <img style="-webkit-user-select: none;cursor: zoom-in; text-align: center" src="<?= Yii::$app->params['staticHttpPath'] . '/admin/dist/images/qr-login.png' ?>">
                                </figure>
                            </div>
                        <?php endif; ?>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="table__structure table__structure-scrollable">
                        <?php
                        $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
                        $gridView = \yii\grid\GridView::begin([
                                    'tableOptions' => [
                                        'class' => 'table'
                                    ],
                                    'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                    'layout' => "<div class='table-responsive scrolling noFix $noDataClass'>{items}</div>\n<div class='table__bottom-section'>{summary}\n<div class='table__bottom-section--pagination'>{pager}  </div></div>",
                                    'dataProvider' => $dataProvider,
                                    'emptyTextOptions' => ['class' => 'empty text-center'],
                                    'pager' => [
                                        'prevPageLabel' => 'Previous',
                                        'nextPageLabel' => 'Next',
                                    ],
                                    'columns' => [
                                        [
                                            'attribute' => 'code',
                                            'header' => 'EXAM CENTER CODE',
                                            'sortLinkOptions' => ['class' => 'sort'],
                                        ],
                                        [
                                            'attribute' => 'name',
                                            'header' => 'NAME',
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function($model) {
                                                return $model->publicExamCenter->name;
                                            }
                                        ],
                                        [
                                            'attribute' => 'address',
                                            'header' => 'ADDRESS',
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function($model) {
                                                return $model->publicExamCenter->address1 . '' . (!empty($model->publicExamCenter->address2) ? ', ' . $model->publicExamCenter->address2 : '');
                                            }
                                        ]
                                    ],
                        ]);
                        $gridView->end();
                        ?>
                    </div>
                </section>
            </div> 
        </div>
    </div>
</div>

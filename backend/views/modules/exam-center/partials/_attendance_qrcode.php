<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="qr_wrapper" style="padding-bottom: 0px;">
                    <div class="qr_wrapper-centerdetail">
                        <h3><?= $examCenterModel['name'] ?></h3>
                        <p><?= $examCenterModel['address1'] . '' . (!empty($examCenterModel['address2']) ? ',' . $examCenterModel['address2'] : '') . '' . (!empty($examCenterModel['address3']) ? ',' . $examCenterModel['address3'] : '') . '' . (!empty($examCenterModel['address4']) ? ',' . $examCenterModel['address4'] : '') ?></p>
                        <p><?php if (!empty($examCenterModel['mobile'])): ?>
                                +91 <?= $examCenterModel['mobile'] ?>
                            <?php endif; ?>
                            <?php if (!empty($examCenterModel['phone_office'])): ?>
                                <?= ', ' .$examCenterModel['std_code'] . '- ' . $examCenterModel['phone_office'] ?>
                            <?php endif; ?></p>

                        <?php if (!empty($examCenterModel['email'])): ?>
                        <p><a href="javascript:;"><?= \components\Helper::emailMasking($examCenterModel['email']); ?></a></p>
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
                        if (common\models\ExamOnDemand::checkTodayExam($examCenterModel['code'], ['existOnly' => TRUE]) && $networkCurrentTime >= $publicExamFormat['qrCode']['startTime'] && $networkCurrentTime <= $publicExamFormat['qrCode']['endTime']):
                            ?>
                            <div class="qr--code" style="height: auto;">
                                <figure>
                                    <img style="-webkit-user-select: none;cursor: zoom-in; text-align: center" src="<?= yii\helpers\Url::toRoute(['/modules/exam-center/qr-code']) ?>">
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
        </div>
    </div>
</div>

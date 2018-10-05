<?php
$this->title = 'Dashboard';
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="qr_wrapper">
                    <div class="qr_wrapper-centerdetail">
                        <h3><?= $publicExamCenterModel['name'] ?></h3>
                        <p><?= $publicExamCenterModel['address1'] . '' . (!empty($publicExamCenterModel['address2']) ? ',' . $publicExamCenterModel['address2'] : '') . '' . (!empty($publicExamCenterModel['address3']) ? ',' . $publicExamCenterModel['address3'] : '') . '' . (!empty($publicExamCenterModel['address4']) ? ',' . $publicExamCenterModel['address4'] : '') ?></p>
                        <?php if (!empty($publicExamCenterModel['mobile'])): ?>
                            <p>+91 <?= $publicExamCenterModel['mobile'] ?></p>
                        <?php endif; ?>
                        <?php if (!empty($publicExamCenterModel['phone_office'])): ?>
                            <p><?= $publicExamCenterModel['std_code'] . '- ' . $publicExamCenterModel['phone_office'] ?></p>
                        <?php endif; ?>
                        <?php if (!empty($publicExamCenterModel['email'])): ?>
                            <p><a href="javascript:;"><?= $publicExamCenterModel['email'] ?></a></p>
                        <?php endif; ?>
                    </div>
                    <div class="qr_wrapper-scanqr"> 
                        <div class="qr--content">
                            <h4>To login Flying Squad App on your mobile:</h4>
                            <ul>
                                <li>Open flying squad app on you mobile</li>
                                <li>Click Scan Now button on application login screen</li>
                                <li>Point your phone to this screen to capture the code</li>
                            </ul>
                        </div>
                        <div class="qr--code" style="height: auto;">
                            <figure>
                                <img style="-webkit-user-select: none;cursor: zoom-in; text-align: center" src="<?= yii\helpers\Url::toRoute(['home/qr-code']) ?>">
                            </figure>
                        </div>  
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

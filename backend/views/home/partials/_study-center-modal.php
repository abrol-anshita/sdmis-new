<?php
$userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
if ($userConnectionModel != NULL && !empty($userConnectionModel['study_center_id'])):            
    $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
if(empty($studyCenterModel['is_email_verified']) || empty($studyCenterModel['is_mobile_verified']) || empty($studyCenterModel['bank_account_holder_name']) || 
    empty($studyCenterModel['bank_name']) || empty($studyCenterModel['bank_account_number']) || empty($studyCenterModel['ifsc_code'])):
    ?>
    <div id="ShowModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal">
        <div class="modal fade" id="otpModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="otpModal" aria-hidden="true" data-keyboard="false">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Important Information</h5>
                    </div>
                    <div class="modal-body">
                        <p>
                            Dear <?= Yii::$app->user->identity->firstname ?>, Kindly update your contact information/bank details.
                            <a class="text__cyan" href="<?= \yii\helpers\Url::toRoute(['/modules/study-center/edit-profile']) ?>">Click Here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
    $this->registerJs("$(document).ready(function(){"
            . "$('#otpModal').modal();"
            . "});");
endif;
endif;
?>
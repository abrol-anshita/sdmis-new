<?php
$hasKey = !empty(Yii::$app->user->identity->google_secret_key)? true : false; 
?>
<div id="ShowUnmaskModal" class="modal fade big-modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="ShowUnmaskModal" aria-hidden="true" data-keyboard="false" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Student Details</h4>
                <button class="pull-right" type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa fa-times" aria-hidden="true"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row <?=  \common\models\User::requireCodeVerification() ? '':'hide' ?> " id="js-userCodeAuthSection">
                    <div class="col-12 <?=  $hasKey ? 'hide':'' ?>" id="js-qrCodeSection">
                        <div class="form-group text-center">
                            <label class="is__form__label is__form__label__required is__form__label__with-info" for="">
                                <span class="is__form__label--title">
                                    Scan this QR Code in
                                    <a class="text-primary" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&pcampaignid=web_share" target="_blank">
                                        Google Authenticator
                                        <i class="fa fa-external-link-square-alt text-secondary" aria-hidden="true"></i>
                                    </a> to get the code
                                </span>
                            </label>
                            <img id="userAuthQrCode" src="" style="width: 50%;">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group text-center">
                            <label class="is__form__label is__form__label__required is__form__label__with-info">
                                Check your Google Authenticator for the <strong>unmask user detail</strong> code
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group text-center">
                            <!-- <label class="is__form__label is__form__label__required is__form__label__with-info" for="unmaskDetailAuthCode">
                                Code
                            </label> -->
                            <input id="unmaskDetailAuthCode" class="form-control text-center number" autocomplete="off" type="text" name="code" maxlength="6" placeholder="Enter Code">
                        </div>
                    </div>
                    <!-- <div class="col-12 t">
                        <div class="form-group text-center">
                            <div class=" adm-u-justify-start cmt-2 ">
                                <a href="javascript:;" id="js-submitAuthCode" class='btn btn-success text-white'>Submit</a>
                            </div>
                        </div>
                    </div> -->
                </div>
                <div class="row" id="js-studentDetailSection">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="is__form__label is__form__label__required is__form__label__with-info" for=""><span class="is__form__label--title">Email: <span id="unMaskEmail"> </span></span></label>
                            <p id="emailMessage" class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="is__form__label is__form__label__required is__form__label__with-info" for=""><span class="is__form__label--title">Mobile: <span id="unMaskMobile"> </span></span></label>
                            <p id="mobileMessage" class="help-block help-block-error"></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
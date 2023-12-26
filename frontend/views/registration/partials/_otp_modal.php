<!-- Modal -->
<div class="modal fade" id="otpModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="otpModal" aria-hidden="true" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Enter your OTP Details</h5>
                <div class="pull-right" id="clockdiv"></div>
            </div>
            <div class="modal-body">
                <div class="is__form">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="is__form__label is__form__label__with-info is__form__label__with-info--widthAuto">
                                    <span class="is__form__label--title">Email OTP</span>
                                    <span id="resendEmail" data-type="1" class="resend__otp is__form__label--additonal-txt cursor--pointer d-none">Resend Email OTP</span>
                                </label>
                                <input id="emailOtp" type="text" class="form-control is__form__field" placeholder="Enter email OTP" aria-required="true">
                                <p id="emailMessage" class="help-block"></p>
                            </div>
                        </div>
                        <div class="col-12 smsOtp">
                            <div class="form-group">
                                <label class="is__form__label is__form__label__with-info is__form__label__with-info--widthAuto">
                                    <span class="is__form__label--title">Mobile OTP</span>
                                    <span id="resendMobile" data-type="2" class="resend__otp is__form__label--additonal-txt cursor--pointer d-none">Resend Mobile OTP</span>
                                </label>
                                <input id="mobileOtp" type="text"  class="form-control is__form__field" placeholder="Enter mobile OTP" aria-required="true">
                                <p id="mobileMessage" class="help-block"></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="otp-highlight">
                                You Email / Mobile OTP will be valid for <?php echo common\models\OtpLogs::VALIDATION_TIME ?> minutes.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="ModalSubmit" type="button" class="button button--small button--radius blue">Submit</button>
            </div>
        </div>
    </div>
</div>
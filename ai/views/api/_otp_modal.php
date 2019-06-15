<!-- Modal -->
<div id="otpModal" class="modal fade big-modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="otpModal" aria-hidden="true" data-keyboard="false" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Enter Your OTP</h4>
                <div class="pull-right" id="clockdiv"></div>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div id="" class="col-12">
                        <div class="form-group">
                            <label class="is__form__label is__form__label__required is__form__label__with-info" for=""><span class="is__form__label--title">Email OTP</span></label>
                            <input type="text" id="emailOtp" class="form-control is__form__field" name="">

                            <p id="emailMessage" class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div id="" class="col-12">
                        <div class="form-group">
                            <label class="is__form__label is__form__label__required is__form__label__with-info" for=""><span class="is__form__label--title">Mobile OTP</span></label>
                            <input type="text" id="mobileOtp" class="form-control is__form__field" name="">

                            <p id="mobileMessage" class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="is__button__container is__button__container--right">
                            <button type="button" id="state-reset" class="button button--right-res-full button--small button--radius orange resend__otp" name="button">Re-send OTP</button> 
                            <button type="submit" id="ModalSubmit" class="button button--right-stateButtonres-full button--small button--radius blue">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
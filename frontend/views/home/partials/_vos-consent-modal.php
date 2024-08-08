<div id="checkStudentModal" class="modal fade big-modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="checkStudentModal" aria-hidden="true" data-keyboard="false" role="dialog">
    <div class="modal-dialog" style="max-width:80%">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Submit your Consent</h4>
                <div class="pull-right" id="clockdiv"></div>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                    <p>NIOS Virtual Open School platform is optional for the learners of NIOS. </p>
                    <!-- <p>The fee applicable to join the Virtual Open School platform powered by BLEAP for NIOS shall be paid by the learner.</p> -->
                    <p>Learners interested to join NIOS Virtual Open School shall submit the consent before paying the registration fee</p>
                    <p>The Fee applicable to join NIOS Virtual Open School shall be paid by the learner on the Student Portal of NIOS.</p>
                    <p><a href="https://sdmis.nios.ac.in" target="_blank" rel="noopener noreferrer">(https://sdmis.nios.ac.in)</a></p><br>
                    </div>
                    <div class="col-12 table-responsive">
                    <table class="table table-bordered table-lg">
                        <tr>
                        <th colspan="2" style="text-align:center">MALE</th>
                        <th rowspan="2" style="text-align:center;vertical-align:middle">FEMALE</th>                                  
                        </tr>
                        <tr>
                        <td>General Category</td>
                        <td>OBC/SC/ST/Ex-Service Men/Divyangjan Category</td>
                        </tr>
                        <tr>
                        <td>Rs. 1500/-</td>
                        <td>Rs. 500/-</td>
                        <td>Rs. 500/-</td>
                        </tr>
                    </table>
                    <p>In addition to above fee Rs. 50 will be charged as one-time online registration fee.</p>
                    </div>                    
                    <div class="col-12">
                        <div class="is__button__container is__button__container--right">
                            <button type="button" id="state-reset" class="button button--right-res-full button--small button--radius orange resend__otp" name="button" data-dismiss="modal" aria-label="Close">Cancel</button> 
                            <a href="<?=\yii\helpers\Url::toRoute(['/home/pay-virtual-registration-fee'])?>" class="button button--right-stateButtonres-full button--small button--radius blue">I Agree</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

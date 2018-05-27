<?php

$this->title = 'Online Admission';
?>
<h1>Please Choose Your State/UT</h1>

<div class="withbackground__logins">
    
    <div class="form__wrapper">
        <form action="/registrations/state_selection" class="login-form" id="RegistrationStateSelectionForm" method="post" accept-charset="utf-8"><div style="display:none;"><input type="hidden" name="_method" value="POST"></div>            <p></p>
            <div class="form-group field-withIcon">
                <label class="control-label visible-ie8 visible-ie9" for="select-state">State/UT</label> 
                <div class="input select"><select name="data[Registration][state_id]" class="themeSelectBox fieldSelect" required="required" id="RegistrationStateId" style="display: none;">
                        <option value="">Please Select</option>
                        <option value="35">Andaman &amp; Nicobar Islands</option>
                        <option value="28">Andhra Pradesh</option>
                        <option value="12">Arunachal Pradesh</option>
                        <option value="18">Assam</option>
                        <option value="10">Bihar</option>
                        <option value="4">Chandigarh</option>
                        <option value="22">Chhattisgarh</option>
                        <option value="26">Dadra &amp; Nagar Haveli</option>
                        <option value="25">Daman &amp; Diu</option>
                        <option value="7">Delhi</option>
                        <option value="30">Goa</option>
                        <option value="24">Gujarat</option>
                        <option value="6">Haryana</option>
                        <option value="2">Himachal Pradesh</option>
                        <option value="1">Jammu and Kashmir</option>
                        <option value="20">Jharkhand</option>
                        <option value="29">Karnataka</option>
                        <option value="32">Kerala</option>
                        <option value="31">Lakshadweep</option>
                        <option value="23">Madhya Pradesh</option>
                        <option value="27">Maharashtra</option>
                        <option value="14">Manipur</option>
                        <option value="17">Meghalaya</option>
                        <option value="15">Mizoram</option>
                        <option value="13">Nagaland</option>
                        <option value="21">Odisha</option>
                        <option value="34">Puducherry</option>
                        <option value="3">Punjab</option>
                        <option value="8">Rajasthan</option>
                        <option value="11">Sikkim</option>
                        <option value="33">Tamil Nadu</option>
                        <option value="36">Telangana</option>
                        <option value="16">Tripura</option>
                        <option value="9">Uttar Pradesh</option>
                        <option value="5">Uttarakhand</option>
                        <option value="19">West Bengal</option>
                    </select><div class="chosen-container chosen-container-single" title="" id="RegistrationStateId_chosen" style="width: 100%;"><a class="chosen-single">
                            <span>Please Select</span>
                            <div><b></b></div>
                        </a>
                        <div class="chosen-drop">
                            <div class="chosen-search">
                                <input class="chosen-search-input" type="text" autocomplete="off">
                            </div>
                            <ul class="chosen-results"><li class="active-result result-selected" data-option-array-index="0" style="">Please Select</li><li class="active-result" data-option-array-index="1" style="">Andaman &amp; Nicobar Islands</li><li class="active-result" data-option-array-index="2" style="">Andhra Pradesh</li><li class="active-result" data-option-array-index="3" style="">Arunachal Pradesh</li><li class="active-result" data-option-array-index="4" style="">Assam</li><li class="active-result" data-option-array-index="5" style="">Bihar</li><li class="active-result" data-option-array-index="6" style="">Chandigarh</li><li class="active-result" data-option-array-index="7" style="">Chhattisgarh</li><li class="active-result" data-option-array-index="8" style="">Dadra &amp; Nagar Haveli</li><li class="active-result" data-option-array-index="9" style="">Daman &amp; Diu</li><li class="active-result" data-option-array-index="10" style="">Delhi</li><li class="active-result" data-option-array-index="11" style="">Goa</li><li class="active-result" data-option-array-index="12" style="">Gujarat</li><li class="active-result" data-option-array-index="13" style="">Haryana</li><li class="active-result" data-option-array-index="14" style="">Himachal Pradesh</li><li class="active-result" data-option-array-index="15" style="">Jammu and Kashmir</li><li class="active-result" data-option-array-index="16" style="">Jharkhand</li><li class="active-result" data-option-array-index="17" style="">Karnataka</li><li class="active-result" data-option-array-index="18" style="">Kerala</li><li class="active-result" data-option-array-index="19" style="">Lakshadweep</li><li class="active-result" data-option-array-index="20" style="">Madhya Pradesh</li><li class="active-result" data-option-array-index="21" style="">Maharashtra</li><li class="active-result" data-option-array-index="22" style="">Manipur</li><li class="active-result" data-option-array-index="23" style="">Meghalaya</li><li class="active-result" data-option-array-index="24" style="">Mizoram</li><li class="active-result" data-option-array-index="25" style="">Nagaland</li><li class="active-result" data-option-array-index="26" style="">Odisha</li><li class="active-result" data-option-array-index="27" style="">Puducherry</li><li class="active-result" data-option-array-index="28" style="">Punjab</li><li class="active-result" data-option-array-index="29" style="">Rajasthan</li><li class="active-result" data-option-array-index="30" style="">Sikkim</li><li class="active-result" data-option-array-index="31" style="">Tamil Nadu</li><li class="active-result" data-option-array-index="32" style="">Telangana</li><li class="active-result" data-option-array-index="33" style="">Tripura</li><li class="active-result" data-option-array-index="34" style="">Uttar Pradesh</li><li class="active-result" data-option-array-index="35" style="">Uttarakhand</li><li class="active-result" data-option-array-index="36" style="">West Bengal</li></ul>
                        </div></div></div>                <p class="help-block help-block-success"></p> 
            </div>
            <div class="form-group field-withIcon registration_options">
                <label class="control-label visible-ie8 visible-ie9" for="select-state">Identity Type</label> 
                <div class="input select"><select name="data[Registration][registration_option]" class="themeSelectBox fieldSelect" required="required" id="RegistrationRegistrationOption" style="display: none;">
                        <option value="">Please Select</option>
                        <option value="aadhar">Aadhaar</option>
                        <option value="aadhar_enrollment">Aadhaar Enrollment</option>
                        <option value="passport">Passport</option>
                        <option value="ration_card">Ration Card</option>
                        <option value="bank_acount">Bank Account</option>
                        <option value="birth_certificate">Birth Certificate</option>
                        <option value="other_govt_identity">Other Valid Identity</option>
                    </select><div class="chosen-container chosen-container-single" title="" id="RegistrationRegistrationOption_chosen" style="width: 100%;"><a class="chosen-single">
                            <span>Please Select</span>
                            <div><b></b></div>
                        </a>
                        <div class="chosen-drop">
                            <div class="chosen-search">
                                <input class="chosen-search-input" type="text" autocomplete="off">
                            </div>
                            <ul class="chosen-results"><li class="active-result result-selected" data-option-array-index="0" style="">Please Select</li><li class="active-result" data-option-array-index="1" style="">Aadhaar</li><li class="active-result" data-option-array-index="2" style="">Aadhaar Enrollment</li><li class="active-result" data-option-array-index="3" style="">Passport</li><li class="active-result" data-option-array-index="4" style="">Ration Card</li><li class="active-result" data-option-array-index="5" style="">Bank Account</li><li class="active-result" data-option-array-index="6" style="">Birth Certificate</li><li class="active-result" data-option-array-index="7" style="">Other Valid Identity</li></ul>
                        </div></div></div>                <p class="help-block help-block-success"></p> 
            </div>
            <div class="form-group field-withIcon identity_no">
                <label class="control-label visible-ie8 visible-ie9" for="select-state">Identity No</label> 
                <div class="input text"><input name="data[Registration][identity_no]" class="form-control fieldSelect" placeholde="Identity No" type="text" id="RegistrationIdentityNo"></div>                <p class="help-block help-block-success"></p> 
            </div>
            <div class="form-group field-withIcon">
                <label class="control-label visible-ie8 visible-ie9" for="select-state">Course Applying For</label> 
                <div class="input select"><select name="data[Registration][course_id]" class="themeSelectBox fieldSelect" required="required" id="RegistrationCourseId" style="display: none;">
                        <option value="">Please Select</option>
                        <option value="1">Secondary</option>
                        <option value="2">Senior Secondary</option>
                    </select><div class="chosen-container chosen-container-single" title="" id="RegistrationCourseId_chosen" style="width: 100%;"><a class="chosen-single">
                            <span>Please Select</span>
                            <div><b></b></div>
                        </a>
                        <div class="chosen-drop">
                            <div class="chosen-search">
                                <input class="chosen-search-input" type="text" autocomplete="off">
                            </div>
                            <ul class="chosen-results"><li class="active-result result-selected" data-option-array-index="0" style="">Please Select</li><li class="active-result" data-option-array-index="1" style="">Secondary</li><li class="active-result" data-option-array-index="2" style="">Senior Secondary</li></ul>
                        </div></div></div>                <p class="help-block help-block-success"></p> 
            </div>


            <div class="form-group field-withIcon enrollment_no">
                <label class="control-label visible-ie8 visible-ie9" for="select-state">Enrollment No</label> 
                <div class="input text"><input name="data[Registration][enrollment_no]" class="form-control fieldSelect" placeholde="Identity No" maxlength="40" type="text" id="RegistrationEnrollmentNo"></div>                <p class="help-block help-block-success"></p> 
            </div>

            <div class="form-actions">
                <input class="button button-theme button-form button-form-cancel button-medium has-margin-bottom-20" value="Reset" type="reset">
                <input class="button button-theme button-form button-form-submit button-medium has-margin-bottom-20" value="Submit" type="submit">
            </div>
        </form>
    </div>  
</div>


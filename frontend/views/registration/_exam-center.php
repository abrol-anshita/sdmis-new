<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-12">
        <?= $this->render('partials/_tabs.php') ?>
        <div class="is__accordion">
            <div id="accordion">
                <div class="card">
                    <div class="card-header is__accordion__header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                <span class="is__accordion__header--title">Exam Center Preference</span>
                            </button>
                        </h5>
                    </div>

                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                        <div class="card-body">
                            <div class="is__form white--bg"> 
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">Please Choose State/UT &amp; District for your Exam Center</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">Country</span>
                                            </label>
                                            <div class="chsn-noSearch">
                                                <select class="chzn-search">
                                                    <option>Select Country</option>
                                                    <option value="">India</option>
                                                    <option value="">Other</option> 
                                                </select>
                                            </div>
                                            <div class="help-block">Please Select Country</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">State/UT</span>
                                            </label>
                                            <div class="chsn-noSearch">
                                                <select class="chzn-search">
                                                    <option>Select State/UT</option>
                                                    <option value="">Andaman &amp; Nicobar Islands</option>
                                                    <option value="">Andhra Pradesh</option>
                                                    <option value="">Arunachal Pradesh</option>
                                                    <option value="">Assam</option>
                                                    <option value="">Bihar</option>
                                                    <option value="">Chandigarh</option>
                                                    <option value="">Chhattisgarh</option>
                                                    <option value="">Dadra &amp; Nagar Haveli</option>
                                                    <option value="">Daman &amp; Diu</option>
                                                    <option value="">Delhi</option>
                                                    <option value="">Goa</option>
                                                    <option value="">Gujarat</option>
                                                    <option value="">Haryana</option>
                                                    <option value="">Himachal Pradesh</option>
                                                    <option value="">Jammu and Kashmir</option>
                                                    <option value="">Jharkhand</option>
                                                    <option value="">Karnataka</option>
                                                    <option value="">Kerala</option>
                                                    <option value="">Lakshadweep</option>
                                                    <option value="">Madhya Pradesh</option>
                                                    <option value="">Maharashtra</option>
                                                    <option value="">Manipur</option>
                                                    <option value="">Meghalaya</option>
                                                    <option value="">Mizoram</option>
                                                    <option value="">Nagaland</option>
                                                    <option value="">Odisha</option>
                                                    <option value="">Puducherry</option>
                                                    <option value="">Punjab</option>
                                                    <option value="">Rajasthan</option>
                                                    <option value="">Sikkim</option>
                                                    <option value="">Tamil Nadu</option>
                                                    <option value="">Telangana</option>
                                                    <option value="">Tripura</option>
                                                    <option value="">Uttar Pradesh</option>
                                                    <option value="">Uttarakhand</option>
                                                    <option value="">West Bengal</option>
                                                </select>
                                            </div>
                                            <div class="help-block">Please Select State/UT</div>
                                        </div>	
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">District</span>
                                            </label>
                                            <div class="chsn-noSearch">
                                                <select class="chzn-search">
                                                    <option>Select District</option>
                                                    <option value="">Andaman &amp; Nicobar Islands</option>
                                                    <option value="">Andhra Pradesh</option>
                                                    <option value="">Arunachal Pradesh</option>
                                                    <option value="">Assam</option>
                                                    <option value="">Bihar</option>
                                                    <option value="">Chandigarh</option>
                                                    <option value="">Chhattisgarh</option>
                                                    <option value="">Dadra &amp; Nagar Haveli</option>
                                                    <option value="">Daman &amp; Diu</option>
                                                    <option value="">Delhi</option>
                                                    <option value="">Goa</option>
                                                    <option value="">Gujarat</option>
                                                    <option value="">Haryana</option>
                                                    <option value="">Himachal Pradesh</option>
                                                    <option value="">Jammu and Kashmir</option>
                                                    <option value="">Jharkhand</option>
                                                    <option value="">Karnataka</option>
                                                    <option value="">Kerala</option>
                                                    <option value="">Lakshadweep</option>
                                                    <option value="">Madhya Pradesh</option>
                                                    <option value="">Maharashtra</option>
                                                    <option value="">Manipur</option>
                                                    <option value="">Meghalaya</option>
                                                    <option value="">Mizoram</option>
                                                    <option value="">Nagaland</option>
                                                    <option value="">Odisha</option>
                                                    <option value="">Puducherry</option>
                                                    <option value="">Punjab</option>
                                                    <option value="">Rajasthan</option>
                                                    <option value="">Sikkim</option>
                                                    <option value="">Tamil Nadu</option>
                                                    <option value="">Telangana</option>
                                                    <option value="">Tripura</option>
                                                    <option value="">Uttar Pradesh</option>
                                                    <option value="">Uttarakhand</option>
                                                    <option value="">West Bengal</option>
                                                </select>
                                            </div>
                                            <div class="help-block">Please Select District</div>
                                        </div>	
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label ">
                                                <span class="is__form__label--title">Exam Center</span>
                                            </label>
                                            <div class="chsn-noSearch">
                                                <select class="chzn-search">
                                                    <option>Select Exam Center</option> 
                                                    <option value="">Exam Center 1</option>
                                                    <option value="">Exam Center 2</option>
                                                </select>
                                            </div>
                                            <div class="help-block">Please Select Exam Center</div>
                                        </div> 
                                    </div> 
                                </div> 
                            </div>	 
                        </div>
                    </div>
                </div>

                <div class="is__accordion__paging white--bg">
                    <button type="button" class="is__accordion__paging--prev" name="button">Previous</button>
                    <button type="submit" class="is__accordion__paging--next active" name="button">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

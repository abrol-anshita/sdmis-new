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
                            <div class="is__calendar p-0">
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">Select dates for subjects. Then click on the "Next" button at the bottom of the list</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="is__calendar-view p-0">
                                            <div class="is__calendar-view__header">
                                                <div class="is__calendar-view__header--ls">January, 2018</div>
                                                <div class="is__calendar-view__header--rs">
                                                    <div class="is__calendar-view__header--rs--current">Today</div>
                                                    <div class="is__calendar-view__header--rs--arrows">
                                                        <span class="arrow-prev"><i class="fa fa-angle-left"></i></span>
                                                        <span class="arrow-next"><i class="fa fa-angle-right"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="is__calendar-view__list">
                                                <div class="is__calendar-view__list--days">
                                                    <ul>
                                                        <li>Mon</li>
                                                        <li>Tue</li>
                                                        <li>Wed</li>
                                                        <li>Thur</li>
                                                        <li>Fri</li>
                                                        <li>Sat</li>
                                                        <li>Sun</li>
                                                    </ul>
                                                </div>
                                                <div class="is__calendar-view__list--days-count">
                                                    <ul>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li><a href="javascript:;">1</a></li>
                                                        <li><a href="javascript:;">2</a></li>
                                                        <li><a href="javascript:;">3</a></li>
                                                        <li><a href="javascript:;">4</a></li>
                                                        <li><a href="javascript:;">5</a></li>
                                                        <li><a href="javascript:;">6</a></li>
                                                        <li><a href="javascript:;">7</a></li>
                                                        <li><a href="javascript:;">8</a></li>
                                                        <li><a href="javascript:;">9</a></li>
                                                        <li><a href="javascript:;">10</a></li>
                                                        <li><a href="javascript:;">11</a></li>
                                                        <li><a href="javascript:;">12</a></li>
                                                        <li><a href="javascript:;">13</a></li>
                                                        <li><a href="javascript:;">14</a></li>
                                                        <li><a href="javascript:;">15</a></li>
                                                        <li><a href="javascript:;">16</a></li>
                                                        <li><a href="javascript:;">17</a></li>
                                                        <li><a href="javascript:;">18</a></li>
                                                        <li><a href="javascript:;">19</a></li>
                                                        <li><a href="javascript:;">20</a></li>
                                                        <li><a href="javascript:;">21</a></li>
                                                        <li><a href="javascript:;">22</a></li>
                                                        <li><a href="javascript:;">23</a></li>
                                                        <li><a href="javascript:;">24</a></li>
                                                        <li><a href="javascript:;">25</a></li>
                                                        <li><a href="javascript:;">26</a></li>
                                                        <li><a href="javascript:;">27</a></li>
                                                        <li><a href="javascript:;">28</a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                        <li class="disabled"><a href="javascript:;"></a></li>
                                                    </ul>
                                                </div>
                                            </div>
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

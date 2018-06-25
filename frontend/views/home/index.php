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
<div class="container">
    <div class="row">
        <div class="col-12">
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
                                                <div class="is__calendar-view__labels">
                                                    <ul>
                                                        <li>
                                                            <span class="is__calendar-view__labels--color clr1"></span>
                                                            <span class="is__calendar-view__labels--text">No Exam</span>
                                                        </li>
                                                        <li>
                                                            <span class="is__calendar-view__labels--color clr2"></span>
                                                            <span class="is__calendar-view__labels--text">Seat Available</span>
                                                        </li>
                                                        <li>
                                                            <span class="is__calendar-view__labels--color clr3"></span>
                                                            <span class="is__calendar-view__labels--text">Seat Not Available</span>
                                                        </li>
                                                        <li>
                                                            <span class="is__calendar-view__labels--color clr4"></span>
                                                            <span class="is__calendar-view__labels--text">Booked and confirm</span>
                                                        </li>
                                                        <li>
                                                            <span class="is__calendar-view__labels--color clr5"></span>
                                                            <span class="is__calendar-view__labels--text">Purpose Date</span>
                                                        </li>
                                                    </ul>
                                                </div>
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
                                                <div class="is__calendar-view__scrollable">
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
                                                                <li class="available" data-toggle="modal" data-target="#exampleModal"><a href="javascript:;">1 <span class="badge-area">50 Seats</span></a></li>
                                                                <li class="not-available"><a href="javascript:;">2 <span class="badge-area">0 Seats</span></a></li>
                                                                <li class="disabled"><a href="javascript:;">3 <span class="badge-area">Science</span></a></li>
                                                                <li class="purpose"><a href="javascript:;">4 <span class="badge-area">Mathematics</span></a></li>
                                                                <li class="available"><a href="javascript:;">5 <span class="badge-area">50 Seats</span></a></li>
                                                                <li class="booked"><a href="javascript:;">6 <span class="badge-area">0 Seats</span></a></li>
                                                                <li class="disabled"><a href="javascript:;">7 <span class="badge-area">Science</span></a></li>
                                                                <li class="purpose"><a href="javascript:;">8 <span class="badge-area">Mathematics</span></a></li>
                                                                <li class="booked"><a href="javascript:;">9 <span class="badge-area">50 Seats</span></a></li>
                                                                <li class="disabled"><a href="javascript:;">10 <span class="badge-area">0 Seats</span></a></li>
                                                                <li class="booked"><a href="javascript:;">11 <span class="badge-area">Mathematics</span></a></li>
                                                                <li class="disabled"><a href="javascript:;">12 <span class="badge-area">Science</span></a></li>
                                                                <li class="not-available"><a href="javascript:;">13 <span class="badge-area">0 Seats</span></a></li>
                                                                <li class="available"><a href="javascript:;">14 <span class="badge-area">50 Seats</span></a></li>
                                                                <li class="purpose"><a href="javascript:;">15 <span class="badge-area">Mathematics</span></a></li>
                                                                <li class="disabled"><a href="javascript:;">16</a></li>
                                                                <li class="disabled"><a href="javascript:;">17</a></li>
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
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <button type="button" class="is__accordion__paging--prev" name="button">Previous</button>
                        <button type="submit" class="is__accordion__paging--next active" name="button">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="button button--small grey" data-dismiss="modal">Close</button>
                    <button type="button" class="button button--small blue">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

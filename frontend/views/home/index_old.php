
<?php
$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <button class="button firstUpload">Upload</button>
            <button class="button secondUpload">Upload1</button>
            <button class="button thirdUpload">Upload2</button>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Basic Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <div class="form-group has-error">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Name of Candidate</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Candidate Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please enter a valid name</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Father's Name</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father's Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Father's Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please choose a username.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Mother's Name</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father's Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Mother's Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please choose a username.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Date of Birth</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field datePicker" />
                                                <div class="help-block">Please enter your DOB.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Gender</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select Gender</option>
                                                        <option>Male</option>
                                                        <option>Female</option>
                                                        <option>Trans-gender</option>
                                                    </select>
                                                </div>
                                                <div class="help-block">Please enter your DOB.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Aadhar Number</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Aadhar Number" />
                                                <div class="help-block">Please enter valid aadhar number.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Mobile Number</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Mobile Number" />
                                                <div class="help-block">Please enter valid Mobile number.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Email id</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="email" class="form-control is__form__field" placeholder="Email id" />
                                                <div class="help-block">Please enter valid email id.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Photo</span>
                                                    <span class="is__form__label--iconMulti">
                                                        <span class="is__form__label--view" data-toggle="tooltip" title="View photo"><i class="fa fa-eye"></i></span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>
                                                    </span>
                                                </label>
                                                <div class="custom-upload">
                                                    <span class="custom-upload--title">dsd sds ds dsds dsdddddd dsds ds dsdsd sssssssssssssssssssssssssss</span>
                                                    <button class="custom-upload--button"><i class="fa fa-upload"></i> Browse</button>
                                                </div>
                                                <div class="help-block">Please enter valid email id.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Textarea</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <textarea class="form-control is__form__field"></textarea>
                                                <div class="help-block">Please enter valid email id.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button class="button button--right-res-full button--small button--radius blue">Generate OTP</button>
                                            <div class="clearfix"></div>
                                            <div class="is__button__container is__button__container--left">
                                                <button class="button button--right-res-full button--small button--radius blue">First</button>
                                                <button class="button button--right-res-full button--small button--radius blue">Second</button>
                                            </div>
                                            <div class="is__button__container is__button__container--right">
                                                <button class="button button--right-res-full button--small button--radius blue">First</button>
                                                <button class="button button--right-res-full button--small button--radius blue">Second</button>
                                            </div>
                                            <div class="is__button__container is__button__container--seprate">
                                                <button class="button button--right-res-full button--small button--radius blue">First</button>
                                                <button class="button button--right-res-full button--small button--radius blue">Second</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                    <span class="is__accordion__header--icon"><i class="fa fa-address-card-o"></i></span>
                                    <span class="is__accordion__header--title">Address</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <div class="form-group has-error">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Name of Candidate</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Candidate Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please enter a valid name</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Father's Name</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father's Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Father's Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please choose a username.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Mother's Name</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father's Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Mother's Name" />
                                                <span class="aditional-text">Display Name: First Name: <span></span> , Middle Name: <span></span>, Last Name: <span></span></span>
                                                <div class="help-block">Please choose a username.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Date of Birth</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field datePicker" />
                                                <div class="help-block">Please enter your DOB.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Gender</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select Gender</option>
                                                        <option>Male</option>
                                                        <option>Female</option>
                                                        <option>Trans-gender</option>
                                                    </select>
                                                </div>
                                                <div class="help-block">Please enter your DOB.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Aadhar Number</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Aadhar Number" />
                                                <div class="help-block">Please enter valid aadhar number.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Mobile Number</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Mobile Number" />
                                                <div class="help-block">Please enter valid Mobile number.</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Email id</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>
                                                </label>
                                                <input type="email" class="form-control is__form__field" placeholder="Email id" />
                                                <div class="help-block">Please enter valid email id.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <div class="is__accordion__paging--prev">Previous</div>
                        <div class="is__accordion__paging--next active">Next</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="col-12 calendar__view white--bg">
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
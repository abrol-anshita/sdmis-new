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
                                    <span class="is__accordion__header--title">Choose Subjects</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Select The Board From Which You Appeared</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Andhra Pradesh Board of Secondary Education hyderabad</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select The Board</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required">
                                                    <span class="is__form__label--title">Year You Appeared</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Year You Appeared</option>
                                                        <option value="">2015</option>
                                                        <option value="">2016</option>
                                                        <option value="">2017</option>
                                                        <option value="">2018</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>	
                                        </div>
                                        <div class="col-12 col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Enter Roll No</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Enter Roll No" />
                                                <div class="help-block">Please enter valid enter roll no.</div>
                                            </div>
                                        </div> 
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Please specify subjects you have already studies* (Whether Passed of Failed), *means subjects mentioned in your marksheet. In case these Subjects are not available in the Drop Down Subject. kindly leave the subject Column blank</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 1</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 2</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 3</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 4</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 5</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 6</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border__btm"> 
                                        <div class="col-12 col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Select A Subject 7</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Year You Appeared</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Other Subject</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Other Subject" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Toc</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Toc</option>
                                                        <option value="">Yes</option>
                                                        <option value="">No</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block">Please Select Toc</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Theory</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Theory" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-2 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Practical</span>
                                                </label>
                                                <input type="text" class="form-control is__form__field" placeholder="Practical" />
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Upload Failed Marksheet</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <span class="custom-upload--title"></span>
                                                    <button class="custom-upload--button"><i class="fa fa-upload"></i> Browse</button>

                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF/PDF, Max Size : 1MB)</span>
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Choose Subjects for the Course</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label"><span class="is__form__label--title">Group A - A - Maximum Subjects 2</span></label>
                                                <div class="custom-multiSelect">
                                                    <select class="multiSelect" name="character" multiple="multiple">
                                                        <option>Peter Griffin</option>
                                                        <option>Lois Griffin</option>
                                                        <option>Chris Griffin</option>
                                                        <option>Meg Griffin</option>
                                                        <option>Stewie Griffin</option>
                                                        <option>Cleveland Brown</option>    
                                                        <option>Joe Swanson</option>    
                                                        <option>Glenn Quagmire</option>    
                                                        <option>Evil Monkey</option>
                                                        <option>John Herbert</option>    
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Group A - B - Maximum Subjects 1</span>
                                                </label>
                                                <div class="chsn-noSearch">
                                                    <select class="chzn-search">
                                                        <option>Select A Subject</option>
                                                        <option value="">Subject 1</option>
                                                        <option value="">Subject 2</option>
                                                        <option value="">Subject 3</option>
                                                        <option value="">Subject 4</option>
                                                        <option value="">Subject 5</option> 
                                                    </select>
                                                </div>
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="is__form__label"><span class="is__form__label--title">Group B - Maximum Subjects 5</span></label>
                                                <div class="custom-multiSelect">
                                                    <select class="multiSelect" name="character" multiple="multiple">
                                                        <option>Peter Griffin</option>
                                                        <option>Lois Griffin</option>
                                                        <option>Chris Griffin</option>
                                                        <option>Meg Griffin</option>
                                                        <option>Stewie Griffin</option>
                                                        <option>Cleveland Brown</option>    
                                                        <option>Joe Swanson</option>    
                                                        <option>Glenn Quagmire</option>    
                                                        <option>Evil Monkey</option>
                                                        <option>John Herbert</option>    
                                                    </select>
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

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
                                <span class="is__accordion__header--title">Study Center Preference</span>
                            </button>
                        </h5>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                        <div class="card-body">
                            <div class="is__form white--bg">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">Please Choose State / UT & District for your Exam Center</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">Country</span>
                                            </label>
                                            <div class='chsn-noSearch'>
                                                <select class="chzn-search">
                                                    <option>Select Country</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">State</span>
                                            </label>
                                            <div class='chsn-noSearch'>
                                                <select class="chzn-search">
                                                    <option>Select State</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">District</span>
                                            </label>
                                            <div class='chsn-noSearch'>
                                                <select class="chzn-search">
                                                    <option>Select District</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                    <option>First value</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">Please Choose State / UT & District for your Exam Center</div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="is__preference__list">
                                            <div class="is__preference__list-view head">
                                                <div class="is__preference__list-view--ls">
                                                    <ul>
                                                        <li>Name</li>
                                                        <li>Seat</li>
                                                        <li>Availability</li>
                                                    </ul>
                                                </div>
                                                <div class="is__preference__list-view--rs">
                                                    <ul>
                                                        <li>Preference</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="is__preference__list-view">
                                                <div class="is__preference__list-view--ls">
                                                    <ul>
                                                        <li>P.I. Shaiksha Niketan <span class="code">030410</span></li>
                                                        <li>300</li>
                                                        <li>300</li>
                                                        <li class="multi">
                                                            <span class="label">Address</span>
                                                            <span>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="is__preference__list-view--rs">
                                                    <ul>
                                                        <li class="label">Preference</li>
                                                        <li>
                                                            <a href="javascript:;">1</a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript:;">2</a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript:;">3</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div> 
                                            <div class="is__preference__list-view">
                                                <div class="is__preference__list-view--ls">
                                                    <ul>
                                                        <li>P.I. Shaiksha Niketan <span class="code">030410</span></li>
                                                        <li>300</li>
                                                        <li>300</li>
                                                        <li class="multi">
                                                            <span class="label">Address</span>
                                                            <span>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="is__preference__list-view--rs">
                                                    <ul>
                                                        <li class="label">Preference</li>
                                                        <li class="active preferenceOne">
                                                            <a href="javascript:;">1</a>
                                                        </li>
                                                        <li class="preferenceTwo">
                                                            <a href="javascript:;">2</a>
                                                        </li>
                                                        <li class="preferenceThree">
                                                            <a href="javascript:;">3</a>
                                                        </li>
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
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

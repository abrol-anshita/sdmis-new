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
                                            <div class="is__form__sub-head--title">Please Choose State / UT & District for your Study Center</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'study_center_country', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Country'])
                                                ->label('<span class="is__form__label--title">Country</span>');
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'study_center_state', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'study_center_district', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                ->label('<span class="is__form__label--title">District</span>');
                                        ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">Please Choose State / UT & District for your Study Center</div>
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

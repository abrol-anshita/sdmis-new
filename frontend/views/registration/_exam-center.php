<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ExamCenterForm',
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
                                        <?=
                                                $form->field($model, 'exam_center_country', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Country'])
                                                ->label('<span class="is__form__label--title">Country</span>');
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'exam_center_state', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'exam_center_district', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                ->label('<span class="is__form__label--title">District</span>');
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?=
                                                $form->field($model, 'exam_center', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                ->dropDownList([], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Exam Center'])
                                                ->label('<span class="is__form__label--title">Exam Center</span>');
                                        ?> 
                                    </div>
                                    <div class="col-12">
                                        <?= Html::button('Get Exam Dates', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GetExamDate']) ?>
                                        <div class="clearfix"></div> 
                                    </div>
                                </div>
                            </div>
                            <div class="is__calendar p-0 pt-3">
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
<?php ActiveForm::end(); ?>

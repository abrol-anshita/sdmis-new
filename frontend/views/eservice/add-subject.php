<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Stream;
use common\models\Subject;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Eservice - Add Subject';
?>
<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentSubjectForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);

//Check applied for agniveer subjects are only for agniveer students
$is_agniveer_yes_no = Subject::IS_AGNIVEER_SUBJECT_NO;
if(in_array(Yii::$app->student->identity->is_special_category, array(Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE))){
    $is_agniveer_yes_no = Subject::IS_AGNIVEER_SUBJECT; 
}

$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Add Subject Form For Stream <?= Yii::$app->student->identity->stream_code ?> |
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingZero">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseZero" aria-expanded="true" aria-controls="collapseZero">
                                    <span class="is__accordion__header--icon"><i class="fa fa-mobile"></i></span>
                                    <span class="is__accordion__header--title"> Generate OTP</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseZero" class="collapse show" aria-labelledby="headingZero" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="clearfix"></div>
                                            <div class="col-12 col-md-4">
                                                <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC) : ?>
                                                    <div class="form-group">
                                                        <?= Html::label('Registered Mobile No', 'mobile_no') ?>
                                                        <?=
                                                        Html::textInput('mobile_no', \components\Helper::mask($mobile_no, 0, 7), [
                                                            'autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field',  'readOnly' => true
                                                        ]);
                                                        ?>
                                                        <?=
                                                        Html::hiddenInput("otp_verified", '0', [
                                                            'autofocus' => false,
                                                            'class' => 'c9n-ippt otp-verified'
                                                        ]);
                                                        ?>
                                                    </div>
                                                <?php else : ?>
                                                    <div class="form-group">
                                                        <?= Html::label('Registered Email', 'email') ?>
                                                        <?=
                                                        Html::textInput('email', $email, [
                                                            'autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field',  'readOnly' => true
                                                        ]);
                                                        ?>
                                                        <?=
                                                        Html::hiddenInput("otp_verified", '0', [
                                                            'autofocus' => false,
                                                            'class' => 'c9n-ippt otp-verified'
                                                        ]);
                                                        ?>
                                                    </div>

                                                <?php endif ?>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <div class="row vocalBtnAdjust">
                                                    <div class="col-12">
                                                        <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="scLocation hide">
                            <div class="card-header is__accordion__header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span class="is__accordion__header--icon"><i class="fa fa-bars"></i></span>
                                        <span class="is__accordion__header--title">Already Registered Subjects</span>
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="is__form white--bg">

                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive">
                                                <tbody>
                                                    <?php foreach ($registeredSubjects as $subject) : ?>
                                                        <tr>
                                                            <td><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <?php if (isset($previousSubjects) && !empty($previousSubjects)) : ?>
                                <div class="card-header is__accordion__header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                                            <span class="is__accordion__header--icon"><i class="fa fa-bars"></i></span>
                                            <span class="is__accordion__header--title">Previous TOC Subjects</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body">
                                        <div class="is__form white--bg">
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <thead>
                                                            <tr>
                                                                <td>Subject </td>
                                                                <td>TOC</td>
                                                                <td>Theory Marks</td>
                                                                <td>Practical Marks</td>
                                                                <td>TOC Status</td>
                                                            </tr>
                                                        </thead>
                                                        <?php foreach ($previousSubjects as $subject) : ?>
                                                            <tr>
                                                                <td><?php echo $subject['subject_name'] . "-" . $subject['subject_code']; ?></td>
                                                                <td><?php echo ($subject['is_transfer_of_credit'] == 1) ? 'YES' : 'NO'; ?></td>
                                                                <td><?php echo $subject['transfer_of_credit_thory_mark'] ?></td>
                                                                <td><?php echo $subject['transfer_of_credit_practical_mark'] ?></td>
                                                                <td><?php echo $subject['is_transfer_of_credit'] == 1 ? $tocStatusList[$subject['transfer_of_credit_status']] : '-'; ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="card-header is__accordion__header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                        <span class="is__accordion__header--icon"><i class="fa fa-plus"></i></span>
                                        <span class="is__accordion__header--title">Choose Subjects to Add</span>
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="is__form white--bg">
                                        <div class="col-12 ">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">
                                                    <?php if (!empty($eserviceModel['description'])) : ?>
                                                        (Note: <?= ($eserviceModel['description']); ?>)
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <?php $i = 1; ?>
                                            <?=
                                            yii\bootstrap\Html::hiddenInput("eserviceId", '1', [
                                                'autofocus' => false,
                                                'class' => 'c9n-ippt',
                                            ]);
                                            ?>
                                            <?php
                                            if (Yii::$app->student->identity->stream_code == Stream::STREAM_1CODE) { ?>
                                                <?php $newSubjects = Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                                                    'tradeIsNull' => TRUE,
                                                    'isAgniveerOnly' => $is_agniveer_yes_no
                                                ]);
                                            }
                                            else if (in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_2CODE, Stream::STREAM_5CODE])) { ?>
                                                <?php $newSubjects = Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                                                    'tradeIsNull' => TRUE,
                                                    'isvocational' => Subject::IS_VOCATIONAL_NO,
                                                    'isAgniveerOnly' => $is_agniveer_yes_no
                                                ]);
                                            }
                                            //                                        if (Yii::$app->student->identity->existing_learner == 1 && Yii::$app->student->identity->stream_code >= 3) {
                                            //                                                $newSubjects = \common\models\Subject::getExistingLearnerSubject([
                                            //                                                            'courseCode' => Yii::$app->student->identity->course_code,
                                            //                                                            'enrollmentNo' => Yii::$app->student->identity->enrollment_no
                                            //                                                ]);
                                            //                                        }
                                            else if (in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
                                                $newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                                                    'onDemand' => 1,
                                                    'tradeIsNull' => TRUE,
                                                    'isvocational' => Subject::IS_VOCATIONAL_NO,
                                                    'isAgniveerOnly' => $is_agniveer_yes_no
                                                ]);
                                            }

                                            foreach ($subjects as $key => $val) {
                                                if (isset($newSubjects[$key])) {
                                                    unset($newSubjects[$key]);
                                                }
                                            }

                                            ?>
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <div class="chsn-noSearch">
                                                        <?=
                                                        yii\bootstrap\Html::dropDownList("subject", NULL, $newSubjects, [
                                                            'class' => 'main__subject_single chznSearchSingle chzn-search',
                                                            'prompt' => 'Select Subject',
                                                            'required' => TRUE

                                                        ]);
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?= $this->render('partials/_payment-gateway', ['eserviceFees' => isset($eserviceFees) ? $eserviceFees : []]); ?>
                            <?= '' //\yii\helpers\Html::submitButton('Add Subject', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row scLocation hide" style='margin:10px'>
                <div class="col-12">
                    <div class="is__form white--bg">
                        <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN) : ?>
                            <a href="javascript:;" class="button button--right-res-full button--small button--radius blue ml-1" data-toggle="modal" data-target="#inrPaymentModal">
                                Pay in INR
                            </a>
                        <?php endif; ?>
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
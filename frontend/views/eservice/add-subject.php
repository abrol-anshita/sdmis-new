<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

//components\Helper::debug($courseGroups); exit; 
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
?>
<div class="container">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    <div class="row">

        <div class="col-12">
            <div class="is__section-head">
                <div class="stream__data"> 
                    <h4>Already Registered Subjects</h4> 
                    <div class="data--table">
                        <table class="table table-bordered table-responsive"> 
                            <tbody>
                                <?php foreach ($subjects as $subject): ?>
                                    <tr>
                                        <td><?php echo $subject; ?></td> 
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <h4>Previous Subjects</h4> 
                    <div class="data--table">
                        <table class="table table-bordered table-responsive"> 
                            <tbody>
                            <thead>
                                <tr>
                                    <td>Subject </td> 
                                    <td>TOC</td>
                                    <td>Theory Marks</td> 
                                    <td>Practical Marks</td>
                                </tr>
                            </thead>
                            <?php foreach ($previousSubjects as $subject): ?>
                                <tr>
                                    <td><?php echo $subject['subject_name'] . "-" . $subject['subject_code']; ?></td> 
                                    <td><?php echo ($subject['is_transfer_of_credit'] == 1) ? 'YES' : 'NO'; ?></td>
                                    <td><?php echo $subject['transfer_of_credit_thory_mark'] ?></td> 
                                    <td><?php echo $subject['transfer_of_credit_practical_mark'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                                <?php $i = 1; ?>
                              <?=  yii\bootstrap\Html::hiddenInput("eserviceId", '1', [
                                                    'autofocus' => false,
                                                    'class' => 'c9n-ippt',]); ?>
                                <?php foreach ($courseGroups as $courseGroup): ?>

                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label class="is__form__label " for="course_group">
                                                <span class="is__form__label--title"><?= $courseGroup['course_group'] ?> - Maximum Subjects <?= $courseGroup['max_limit'] ?></span></label>
                                            <div class="chsn-noSearch">
                                                <?=
                                                yii\bootstrap\Html::hiddenInput("Subjects[$i][course_group_id]", $courseGroup['id'], [
                                                    'autofocus' => false,
                                                    'class' => 'c9n-ippt',
                                                ]);
                                                ?>
                                                <?php
                                                $multiple = false;
                                                if ($courseGroup['max_limit'] > 1) {
                                                    $multiple = true;
                                                }
                                                ?>
                                                <?=
                                                yii\bootstrap\Html::dropDownList("Subjects[$i][subjects]", NULL, \common\models\CourseGroupSubject::getCourseGroupSubjectDropdown($courseGroup['id']), [
                                                    'class' => 'main__subject_single chznSearchSingle chzn-search',
                                                    'multiple' => $multiple,
                                                    'prompt' => 'Select Subject'
                                                ]);
                                                ?>
                                            </div>
                                    <?php $i++; ?>
                                        </div></div>
<?php endforeach; ?>

                            </div>	 
                        </div>
                    </div>
                </div>

                <div class="is__review-section">
                    <div class="is__review-section--title"><span class="text">Payment Mode</span></div> 
                    <ul class="is__review-section__payment-mode">
                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios1" value="<?= \common\models\StudentFee::PAYMENT_MODE_UBI ?>" type="radio" checked>
                                    <span for="exampleRadios1">UBI</span>
                                </label>
                            </div>
                        </li>
                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                    <span for="exampleRadios2">IDBI</span>
                                </label>
                            </div>
                        </li>
                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                    <span for="exampleRadios2">HDFC</span>
                                </label>
                            </div>
                        </li>
                    </ul>

<?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>

                </div>
<!--                <div class="is__accordion__paging white--bg">
<?= \yii\helpers\Html::submitButton('Add Subject', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>
                </div>-->
            </div>

        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
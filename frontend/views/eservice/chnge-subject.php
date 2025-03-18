<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Eservice - Change Subject';
$this->registerJs('EserviceController.createUpdate();');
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
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Change Subject Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>
           <?php if (Yii::$app->student->identity->existing_learner == 1) {
                $newSubjects = \common\models\Subject::getExistingLearnerSubject([
                            'courseCode' => Yii::$app->student->identity->course_code,
                            'enrollmentNo' => Yii::$app->student->identity->enrollment_no
                ]);
            } else {
                $newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                            'onDemand' => 1
                ]);
            }
            $commonSubjects = array_intersect($newSubjects, $subjects);
            $newSubjects = array_diff($newSubjects, $commonSubjects);

            $commonSubjects = array_intersect($newSubjects, $tocSubjects);
            $newSubjects = array_diff($newSubjects, $commonSubjects); ?>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                         <?php if(isset($previousSubjects) && !empty($previousSubjects)): ?>
                        <div class="card-header is__accordion__header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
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
                        <?php endif; ?>
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Choose Subjects to Change</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">

                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                                 <?php $i = 1; ?>
                                                <tr>
                                                    <td>Already Registered Subject</td>
                                                    <td>Choose New Subject to change</td>
                                                </tr>
                                                <?php foreach ($subjects as $key => $subject): ?>
                                                    <tr>
                                                        <td><?php echo $subject; ?></td> 
                                                       
                                                        <?=
                                                            yii\bootstrap\Html::hiddenInput("Subjects[$i][prev_subject]", $key, [
                                                                'autofocus' => false,
                                                                'class' => 'c9n-ippt',
                                                            ]);
                                                        ?>
                                                        <td> 

                                                        <?=
                                                            yii\bootstrap\Html::dropDownList("Subjects[$i][new_subject]", NULL, $newSubjects, [
                                                                'class' => 'main__subject_single chznSearchSingle chzn-search new_subject',
                                                                'id' => "new_subject{$i}",
                                                                'prompt' => 'Select Subject'

                                                            ]);
                                                        ?></td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="card-header is__accordion__header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Payment Mode</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseFour" class="collapse show" aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <ul class="is__review-section__payment-mode">
                                        <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN ): ?>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" checked>
                                                        <span for="exampleRadios2">HDFC</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio">
                                                        <span for="exampleRadios4">SYNDICATE</span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php else: ?>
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
                                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                                        <span for="exampleRadios2">HDFC</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <!-- <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?=''// \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                        <span for="exampleRadios2">ICICI</span>
                                                    </label>
                                                </div>
                                            </li> -->
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                        <span for="exampleRadios2">IDBI</span>
                                                    </label>
                                                </div>
                                            </li>
                                            
                                            
                                        <?php endif;?>
                                    </ul>

                                </div>
                                <!--                <div class="is__accordion__paging white--bg">
                                <?= \yii\helpers\Html::submitButton('Add Subject', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>
                                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style='margin-top:10px'>
                <div class="col-12">
                    <div class="is__form white--bg">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Stream;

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
                                                <div class="form-group">
                                                <?= Html::label('Registered Mobile No', 'mobile_no') ?>
                                                <?=
                                                    Html::textInput('mobile_no', $mobile_no,[
                                                        'autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field mobile-field',  'readOnly' => true])
                                                    ;
                                                ?>
                                                 <?=
                                                   Html::hiddenInput("mobile_verified", '0', [
                                                        'autofocus' => false,
                                                        'class' => 'c9n-ippt mobile-verified']);
                                                    ?>
                                               </div>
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
                    <div class ="scLocation hide">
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
                                                <?php foreach ($registeredSubjects as $subject): ?>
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

                        <?php if(isset($previousSubjects) && !empty($previousSubjects)): ?>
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
                                            <?php foreach ($previousSubjects as $subject): ?>
                                                <tr>
                                                    <td><?php echo $subject['subject_name'] . "-" . $subject['subject_code']; ?></td> 
                                                    <td><?php echo ($subject['is_transfer_of_credit'] == 1) ? 'YES' : 'NO'; ?></td>
                                                    <td><?php echo $subject['transfer_of_credit_thory_mark'] ?></td> 
                                                    <td><?php echo $subject['transfer_of_credit_practical_mark'] ?></td>
                                                    <td><?php echo $subject['is_transfer_of_credit'] == 1 ? $tocStatusList[$subject['transfer_of_credit_status']]: '-'; ?></td>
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
                                    <div class="row">
                                        <?php $i = 1; ?>
                                        <?=
                                        yii\bootstrap\Html::hiddenInput("eserviceId", '1', [
                                            'autofocus' => false,
                                            'class' => 'c9n-ippt',]);
                                        ?>
                                        <?php 
                                        if (in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) { ?>
                                            <?php   $newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                                                'tradeIsNull' => TRUE
                                            ]);
                                        }
//                                        if (Yii::$app->student->identity->existing_learner == 1 && Yii::$app->student->identity->stream_code >= 3) {
//                                                $newSubjects = \common\models\Subject::getExistingLearnerSubject([
//                                                            'courseCode' => Yii::$app->student->identity->course_code,
//                                                            'enrollmentNo' => Yii::$app->student->identity->enrollment_no
//                                                ]);
//                                        }
                                        else {
                                            $newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                                                        'onDemand' => 1,
                                                        'tradeIsNull' => TRUE
                                            ]);
                                        }
                                        
                                        foreach($subjects as $key => $val){
                                            if(isset($newSubjects[$key])){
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
                        <div class="card-header is__accordion__header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                    <span class="is__accordion__header--icon"><i class="fa fa-money"></i></span>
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
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                        <span for="exampleRadios2">ICICI</span>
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
    </div>
             <div class="row scLocation hide" style='margin:10px'>
                    <div class="col-12">
                        <div class="is__form white--bg">
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
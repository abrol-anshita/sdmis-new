<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Stream;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Eservice - Remove Subject';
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
            <div class="is__section-head">Remove Subject Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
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
                                                <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC): ?>
                                                <div class="form-group">
                                                <?= Html::label('Registered Mobile No', 'mobile_no') ?>
                                                <?=
                                                    Html::textInput('mobile_no', \components\Helper::mask($mobile_no, 0, 7),[
                                                        'autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field',  'readOnly' => true])
                                                    ;
                                                ?>
                                                 <?=
                                                   Html::hiddenInput("otp_verified", '0', [
                                                        'autofocus' => false,
                                                        'class' => 'c9n-ippt otp-verified']);
                                                    ?>
                                               </div>
                                                <?php else: ?>
                                                <div class="form-group">
                                                <?= Html::label('Registered Email', 'email') ?>
                                                <?=
                                                    Html::textInput('email', $email,[
                                                        'autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field',  'readOnly' => true])
                                                    ;
                                                ?>
                                                 <?=
                                                   Html::hiddenInput("otp_verified", '0', [
                                                        'autofocus' => false,
                                                        'class' => 'c9n-ippt otp-verified']);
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
                         <div class ="scLocation hide">
                    
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-bars"></i></span>
                                    <span class="is__accordion__header--title">Student Subjects</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">

                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                                <tr>
                                                        <td>Subject Code</td>
                                                        <td>Subject Name</td> 
                                                        <td>Result Status</td>
                                                    </tr>   
                                                <?php $k = 1; ?>
                                                <?php foreach($studentSubjects as $key => $subject): ?>
                                                    <tr>
                                                        <td><?php echo $subject->subject_code ?></td>
                                                        <td><?php echo $subject->subjectCode->name ?></td> 
                                                        <td><?php if(isset($subject->result)){
                                                                    if($subject->result == \common\models\StudentSubject::IS_RESULT_PASS)
                                                                        echo "Pass";
                                                                    elseif($subject->result == \common\models\StudentSubject::IS_FAILED)
                                                                        echo "Fail";
                                                                    elseif($subject->result == \common\models\StudentSubject::IS_BLOCKED)
                                                                        echo "Blocked";
                                                                    elseif($subject->result == \common\models\StudentSubject::IS_ATTEMPTED)
                                                                        echo "Attempted";
                                                                    else 
                                                                        echo "Pending";
                                                                }
                                                                ?>
                                                        </td>
                                                    </tr>                                                  
                                                    <?php $k++; ?>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div> 
                         <div class="card-header is__accordion__header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                    <span class="is__accordion__header--icon"><i class="fa fa-exchange"></i></span>
                                    <span class="is__accordion__header--title">Choose Subjects to Remove</span>
                                </button>
                            </h5>
                        </div>

                         <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="col-12 ">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">
                                                <?php if(!empty($eserviceModel['description'])):?>
                                                    (Note: <?= ($eserviceModel['description']); ?>)
                                                <?php endif;?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                                <tr>
                                                    <td>Select Subject to Remove</td>
                                                </tr>
                                                    <tr>
                                                         <td> 

                                                      <?=
                                                    yii\bootstrap\Html::dropDownList("remove_subject", NULL, $eligibleSubjects, [
                                                        'class' => 'main__subject_single chznSearchSingle chzn-search',
                                                        'prompt' => 'Select Subject',
                                                        'required' => TRUE

                                                    ]);
                                                    ?>
                                                        
                                                        </td>
                                                    </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?= $this->render('partials/_payment-gateway'); ?>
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
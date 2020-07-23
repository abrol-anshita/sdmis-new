<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Eservice - Add TOC';
?>
<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSubjectForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);

$newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code,[
                'tradeIsNull' => TRUE,
                'isToc' => \common\models\Subject::IS_TOC_YES
    ]);
$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
if(Yii::$app->student->identity->existing_learner == 1 && Yii::$app->student->identity->stream_code >= 3) {
    $newSubjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code, [
                'onDemand' => 1
    ]);
}
foreach($subjects as $key => $val){
    if(isset($newSubjects[$key])){
        unset($newSubjects[$key]);
    }
}
if(!empty($rejectedToc)){
    foreach($rejectedToc as $code){
        if(isset($newSubjects[$code])){
            unset($newSubjects[$code]);
        }
    }
}
$disabled = false;
if($model->is_toc == 1){
    $disabled = 'true';
}
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Add TOC Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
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
                                    <span class="is__accordion__header--icon"><i class="fa fa-barsr"></i></span>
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
                                    <span class="is__accordion__header--title">TOC Details</span>
                                </button>
                            </h5>
                        </div>
                         <div id="collapseThree" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
<!--                                        <div class="col-12 col-lg-6 col-md-6">
                                            <?=
                                                    $form->field($model, 'is_toc', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle' , 'disabled' => $disabled])
                                                    ->label('<span class="is__form__label--title">Apply For TOC</span>');
                                            ?>
                                        </div>-->
                                        <div id="previous_board" class="col-12 col-lg-4 col-md-4">
                                            <?=
                                                    $form->field($model, 'previous_board', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(\common\models\Board::getBoardDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Board', 'disabled' => $disabled])
                                                    ->label('<span class="is__form__label--title">Select The Board From Which You Appeared</span>');
                                            ?>
                                        </div>
                                        <div id="previous_passing_year" class="col-12 col-lg-4 col-md-4">
                                            <?=
                                                    $form->field($model, 'previous_passing_year', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year',  'disabled' => $disabled])
                                                    ->label('<span class="is__form__label--title">Year You Appeared</span>');
                                            ?>	
                                        </div>
                                        <div id="previous_roll_number" class="col-12 col-lg-4 col-md-4">
                                            <?=
                                                    $form->field($model, 'previous_roll_number', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Roll Number', 'disabled' => $disabled])
                                                    ->label('<span class="is__form__label--title">Enter Roll No</span>');
                                            ?>
                                        </div> 
                                    </div>
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Please specify subjects you have already studied* (Whether Passed or Failed), *means subjects mentioned in your marksheet. In case these Subjects are not available in the Drop Down Subject, kindly leave the subject Column blank</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row border__btm"> 
                                            <div class="col-12 col-lg-6 col-md-6">
                                                <?=
                                                        $form->field($model, 'previous_subject', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList($newSubjects, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                        ->label('<span class="is__form__label--title">Select Subject 1</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-2 col-md-6">
                                                <?=
                                                        $form->field($model, 'previous_other_subject', [
                                                            'options' => ['class' => 'form-group disabled'],
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject'])
                                                        ->label('<span class="is__form__label--title">Other Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-2 col-md-4">
                                                <?=
                                                        $form->field($model, 'previous_theory', [
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                        ->label('<span class="is__form__label--title">Theory</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-2 col-md-4">
                                                <?=
                                                        $form->field($model, 'previous_practical', [
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                        ->label('<span class="is__form__label--title">Practical</span>');
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Previous Failed Marksheet</span>')
                                            ?>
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
            <div class ="scLocation hide">     
            <div class="row" style='margin:10px'>
                <div class="col-12">
                    <div class="is__form white--bg">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div></div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
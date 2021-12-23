<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;  
use common\models\Course;
use common\models\Stream;
use common\models\Block;
use common\models\caching\ModelCache;
use common\models\Student;

$model = new \backend\models\BasicDetailForm;  
$model->attributes = $studentModel->attributes;
$model->date_of_birth = date('d-m-Y', strtotime($studentModel->date_of_birth));
if($studentModel->course_code == Course::SECONDARY){
    $initialDate = '31-07-'. ($studentModel->academic_year_code - 14); 
    if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($studentModel->academic_year_code - 13);
    }
} 
if($studentModel->course_code == Course::SENIOR_SECONDARY){
    $initialDate = '31-07-'. ($studentModel->academic_year_code - 15);
    if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($studentModel->academic_year_code - 14);
    }
}
if($studentModel->course_code == Course::OBE_LEVEL_A){
    $initialDate = '31-03-'. ($studentModel->academic_year_code - 7); 
}elseif($studentModel->course_code == Course::OBE_LEVEL_B){
    $initialDate = '31-03-'. ($studentModel->academic_year_code - 9);
}elseif($studentModel->course_code == Course::OBE_LEVEL_C){
    $initialDate = '31-03-'. ($studentModel->academic_year_code - 12);
}
// $initialDate = '2006-31-07';
// var_dump($initialDate); die;
?>
<?php if($studentModel->pay_status == \common\models\Student::PAY_STATUS_UNPAID && Yii::$app->user->hasProjectManagerRole()):?>
<div id="updateBasicDetailsModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
  <div class="modal-dialog" role="document">    
    <div class="modal-content">    
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title"><i class="fa fa-check"></i> Update student basic details</h4>
      </div>
      <div class="modal-body">
            <?php $form = ActiveForm::begin([
                'id' => 'update-basic-details-form',
                'action' => \yii\helpers\Url::to(['update-student-basic-details', 'guid' => $studentModel->guid]),
                'options'=>[
                    'class' => 'widget__wrapper-searchFilter',
                    'autocomplete' => 'off'
                ]]); ?>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <?=
                        $form->field($model, 'name', [
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Candidate\'s Full Name'])
                        ->label('<span class="is__form__label--title">Name of Candidate</span>');
                    ?>
                </div>
                <div class="col-md-6 col-sm-12">
                    <?=
                        $form->field($model, 'father_name', [
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Father\'s Name'])
                        ->label('<span class="is__form__label--title">Father\'s Name</span>');
                    ?>
                </div>
                <div class="col-md-6 col-sm-12">
                    <?=
                       $form->field($model, 'mother_name', [
                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mother\'s Name'])
                    ->label('<span class="is__form__label--title">Mother\'s Name</span>');
                    ?>
                </div>
                <div class="col-md-6 col-sm-12">
                    <?=
                        $form->field($model, 'date_of_birth', [
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $model->course_code, 'data-initial' => date('d-m-Y', strtotime($initialDate))])
                        ->label('<span class="is__form__label--title">Date of Birth</span>');
                    ?>
                </div>
                <div class="col-md-6 col-sm-12">
                    <?=
                            $form->field($model, 'gender', [
                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(\frontend\models\RegistrationForm::getGender(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
                            ->label('<span class="is__form__label--title">Gender</span>');
                    ?>
                </div>
                <div class="col-md-6 col-sm-12">
                    <?=
                       $form->field($model, 'aadhaar_number', [
                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Aadhaar Number'])
                    ->label('<span class="is__form__label--title">Aadhaar Number</span>');
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="form-group">
                        <div class="grouping equal-button grouping__leftAligned">
                            <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                            <a class="button grey small" href="<?= \yii\helpers\Url::to(['view-details', 'guid' => $studentModel->guid]); ?>">Cancel</a>      
                        </div>
                    </div>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
      </div>      
    </div>   
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<?php endif;?>
  
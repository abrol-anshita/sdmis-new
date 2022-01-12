<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpert;
use common\models\SubjectExpertQualification;
use common\models\MstQualification;
use common\models\MstUniversity;

$qualificationCount = 1;
$employmentCount = 1;
if(!empty($model->qualifications)){
    $qualificationCount = count($model->qualifications);
}
if(!empty($model->employments)){
    $employmentCount = count($model->employments);
}

$this->registerJs('SubjectExpertController.createUpdate();');

?>
<?php
$form = ActiveForm::begin([
            'id' => 'SubjectExpertForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter c-form--registrationForm',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('_tabs.php', ['optionalDetail' => 1]) ?>            
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Otherr Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="qualification-div" id="template-university" data-form= <?=$qualificationCount - 1?>>
                                        <div class="row" id="row_0"> 
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][board_university_id]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-search chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                                                    ->label('<span class="is__form__label--title">University</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][qualification_degree_id]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
                                                    ->label('<span class="is__form__label--title">Degree</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][subject]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Subjects', 'id' => 'subject-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][division]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
                                                    ->label('<span class="is__form__label--title">Division</span>');
                                                ?>
                                            </div>
                                        </div>  
                                    </div>
                                    <div class="qualification-data">
                                        <?php
                                            if($qualificationCount > 1) : 
                                                for($i = 1; $i < $qualificationCount; $i++) : 
                                                    $universityString = 'qualifications['. $i .'][board_university_id]';
                                                    $degreeString = 'qualifications['. $i .'][qualification_degree_id]';
                                                    $divisionString = 'qualifications['. $i .'][division]';
                                                    $subjectString = 'qualifications['. $i .'][subject]';
                                        ?>
                                        <div  class="row" id="row<?=$i ?>">
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $universityString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-search chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                                                    ->label('<span class="is__form__label--title">University</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $degreeString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
                                                    ->label('<span class="is__form__label--title">Degree</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $subjectString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Subjects', 'id' => 'subject-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $divisionString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
                                                    ->label('<span class="is__form__label--title">Division</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php endfor; endif; ?>
                                </div>
                                <div class="clearfix"></div>
                                <div class="">
                                    <button class="button button--right-res-full button--small button--radius blue add-qualification">add</button> 
                                    <div class="clearfix"></div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['basic-detail'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<style>
.chosen-container {
    width: 100% !important;
}
</style>

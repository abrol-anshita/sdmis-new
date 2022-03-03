<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use frontend\models\RegistrationForm;
use common\models\Student;

$this->title = 'Registration For Digital Library';
$this->registerJs('DigitalLibraryController.createUpdate();');

$disableClassEl = '';
$disableClass = '';

?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'action' => components\Helper::buildUrl("library-users/register"),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            
            <div id="consentMessage" class="is__section-head">
                You are registering for Digital Library
                
            </div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>

            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Digital Library Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'first_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='first-name'></span> </span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'First Name'])
                                                    ->label('<span class="is__form__label--title">First Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'last_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Last Name: <span id='father-last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Last Name'])
                                                    ->label('<span class="is__form__label--title">Last Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'email', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
                                                    ->label('<span class="is__form__label--title">Email id</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getGender(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'age_group', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getAgeGroup(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Age Group'])
                                                    ->label('<span class="is__form__label--title">Age Group</span>');
                                            ?>
                                        </div>
                                        
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'state_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                'isPermanent' => 1
                                                            ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT']
                                                    )->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'profession', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getProfession(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Profession'])
                                                    ->label('<span class="is__form__label--title">Select Profession</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4 js-students">
                                            <?=
                                                    $form->field($model, 'institute_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>   </span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Institution Name'])
                                                    ->label('<span class="is__form__label--title">Institution Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>

                                        <div class="col-12 col-md-4 js-students">
                                            <?=
                                                    $form->field($model, 'class', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getClass(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Class'])
                                                    ->label('<span class="is__form__label--title">Select Class</span>');
                                            ?>
                                        </div>

                                        <div class="col-12 col-md-4 js-students">
                                            <?=
                                                    $form->field($model, 'board', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>   </span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Board / University'])
                                                    ->label('<span class="is__form__label--title">Board / University</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>

                                        <div class="col-12 col-md-4 js-working">
                                            <?=
                                                    $form->field($model, 'organization', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>   </span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Organization'])
                                                    ->label('<span class="is__form__label--title">Organization</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>

                                        <div class="col-12 col-md-4 js-working">
                                            <?=
                                                    $form->field($model, 'designation', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>   </span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Designation'])
                                                    ->label('<span class="is__form__label--title">Designation</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        
                                    </div>

                                </div>
                            </div>
                        </div>             
                    </div>
                    
                    
                    <div class="is__accordion__paging white--bg">
                        
                        <?= Html::submitButton('Submit', ['class' => 'is__accordion__paging--next active', 'id' => 'basicSubmitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>

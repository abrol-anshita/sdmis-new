<?php

use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Select Type';
?>
<?php

$specialCategoryDropdown = student::getSpecialCategoryDropDown();

if($studyCentreType == \common\models\StudyCenter::TYPE_IS_SPQEM){
    unset($specialCategoryDropdown[1]);
    unset($specialCategoryDropdown[2]);
    unset($specialCategoryDropdown[4]);
    unset($specialCategoryDropdown[5]);
    unset($specialCategoryDropdown[6]);
    unset($specialCategoryDropdown[7]);
    unset($specialCategoryDropdown[8]);
    unset($specialCategoryDropdown[10]);
    unset($specialCategoryDropdown[11]);
    unset($specialCategoryDropdown[12]);
    unset($specialCategoryDropdown[14]);
    unset($specialCategoryDropdown[15]);
    unset($specialCategoryDropdown[16]);
}else if($studyCentreType == \common\models\StudyCenter::TYPE_IS_ITI){
    unset($specialCategoryDropdown[1]);
    unset($specialCategoryDropdown[2]);
    unset($specialCategoryDropdown[3]);
    unset($specialCategoryDropdown[5]);
    unset($specialCategoryDropdown[6]);
    unset($specialCategoryDropdown[7]);
    unset($specialCategoryDropdown[8]);
    unset($specialCategoryDropdown[10]);
    unset($specialCategoryDropdown[11]);
    unset($specialCategoryDropdown[12]);
    unset($specialCategoryDropdown[14]);
    unset($specialCategoryDropdown[15]);
    unset($specialCategoryDropdown[16]);
}
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head text-center">
                                        <?= $this->title;?>
                                    </div>
                                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                                    <div class="inner__wrapper__main">
                                        <div class="login__content is__form mt-5 mb-5">

                                            <h3 class="login__content-form-title">Please Select Type For Registration</h3> 
                                                <?=
                                                    $form->field($model, 'selected_category', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($specialCategoryDropdown, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Type'])
                                                    ->label('<span class="is__form__label--title">Select Type</span>');
                                                ?>
                                                     
                                            <div class="is__button__container">
                                                <button onClick="window.location.reload()" type="reset" class="button button--right-res-full button--small button--radius blue" name="reset-button" href="">Reset</button>            
                                                <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Submit</button>        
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
    </div>
</div>
<?php ActiveForm::end(); ?>
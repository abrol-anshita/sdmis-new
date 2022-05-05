<?php
use yii\helpers\Url;
use common\models\search\AddressExportSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AddressExportForm',
    'action' => Url::toRoute(['address-export/export']),
    'method' => 'GET',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);

$this->registerJS('CommonStudentController.addressExport();');
?>

<div class="filters-wrapper adm-u-pad7_10">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton">
        <div class="form-grider design1">   
            <div class="cop-form--container">    
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
              
                    <?=
                        $form->field($model, 'type', [
                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(AddressExportSearch::getTypeArr(), ['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Type'])
                        ->label('<span class="is__form__label--title">Type</span>');
                    ?>
              </div>
            </div>
        </div>
  



        <div class="form-grider design1">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
            <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Academic Year'])
                ->label('<span class="is__form__label--title">Academic Year</span>');
            ?>
            </div>
            </div>
        </div>


        <div class="form-grider design1">
        <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
            <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList([], ['class' => 'chzn-select chznSearchSingle blockCode', 'prompt' => 'Select Block'])
                ->label('<span class="is__form__label--title">Block</span>');
            ?>
        </div>
    </div>
    </div>
                </div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
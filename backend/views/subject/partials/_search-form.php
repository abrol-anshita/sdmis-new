<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

$searchParams = Yii::$app->request->queryParams;
$showSearchCls = (isset($searchParams['SubjectSearch']) && !empty($searchParams['SubjectSearch'])) ? "" : "hide";

$url =  Url::toRoute(['/subject/index']);

?>

<div class="filters-wrapper  adm-u-pad7_10 <?= $showSearchCls ?>">
    <?php
    $form = ActiveForm::begin([
        'id' => 'SubjectSearchForm',
        'method' => 'GET',
        'action' => $url,
        'options' => [
            'class' => 'widget__wrapper-searchFilter',
            'autocomplete' => 'off'
        ],
    ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                   $form->field($model, 'code', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->textInput([
                        'autofocus' => true,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Code'
                    ])->label(false)
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'course_code', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->dropDownList(common\models\Course::getCourseDropdown(),
                        ['class' => 'chzn-select', 
                        'prompt' => 'Select Course'
                    ])->label(false)
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                   $form->field($model, 'name', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->textInput([
                        'autofocus' => true,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Name'
                    ])->label(false)
                ?>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'is_practical', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->dropDownList(['1' => 'Yes', '0' => 'No'],
                        ['class' => 'chzn-select', 
                        'prompt' => 'Is Practical'
                    ])->label(false)
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'is_vocational', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->dropDownList(['1' => 'Yes', '0' => 'No'],
                        ['class' => 'chzn-select', 
                        'prompt' => 'Is Vocational'
                    ])->label(false)
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'on_demand', [
                        'labelOptions' => ['class' => 'sr-only']
                        ])->dropDownList(['1' => 'Yes', '0' => 'No'],
                        ['class' => 'chzn-select', 
                        'prompt' => 'On Demand'
                    ])->label(false)
                ?>
            </div>
        </div>
 
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                <a href="<?= $url ?>"  class = 'btn btn-dark  adm-u-pad15_22 mb-1'>Reset</a>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
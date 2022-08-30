<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'SubjectSearchForm',
    'action' => \yii\helpers\Url::toRoute(['subject/index']),
    'method' => 'GET',
]);
$showSearchCls = (isset($searchParams['SubjectSearch']) && array_filter($searchParams['SubjectSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                
                <?=
                    $form->field($model, 'code')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Code'
                    ])->label(FALSE);
                ?>
                
            </div>
        </div>

        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'name')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Name'
                    ])->label(FALSE)
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'is_practical', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Practical']
                )->label(FALSE);
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'is_vocational', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Vocational']
                )->label(FALSE);
                ?>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'on_demand', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'On Demand']
                )->label(FALSE);
                ?>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="<?= yii\helpers\Url::toRoute(['/subject/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </div>
        
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
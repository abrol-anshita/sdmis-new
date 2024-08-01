<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'tmaDetailSearchForm',
    'action' => \yii\helpers\Url::toRoute(['tma-detail/index']),
    'method' => 'GET',
]);

$showSearchCls = (isset($searchParams['TmaDetailSearch']) && array_filter($searchParams['TmaDetailSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearsForFilter(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     
                <?=
                $form->field($model, 'status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['0' => 'Inactive', '1' => 'Active'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
    
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
                <a href="/tma-detail/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </div>
    </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>
                      
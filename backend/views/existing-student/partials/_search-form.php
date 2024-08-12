<?php
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['existingStudentSearch']) && array_filter($searchParams['existingStudentSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?> ">
    <?php
    $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'existingStudentSearchForm',
            'action' => \yii\helpers\Url::toRoute(['existing-student/index']),
            'method' => 'GET',
        ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'enrollment')->textInput([
                            'placeholder' => 'Search By Enrollment',
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'name')->textInput([
                            'placeholder' => 'Search By Name',
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'fname')->textInput([
                            'placeholder' => 'Search By Father Name',
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'mname')->textInput([
                            'placeholder' => 'Search By Mother Name',
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="/existing-student/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </div>
    </div>

    <?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
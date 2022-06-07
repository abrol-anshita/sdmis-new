<?php

$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper hide adm-u-pad7_10 " <?= $showSearchCls ?>>
    <?php
    
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'CourseSearchForm',
            'action' => \yii\helpers\Url::toRoute(['course/index']),
            'method' => 'GET',
            'options' => [ ]
        ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'code')->textInput([
                                'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'placeholder' => 'Code'
                            ])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>

            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'name')->textInput([
                                'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'placeholder' => 'Name'
                                
                            ])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>
            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                    <a href="/course/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                </div>
                
            </div>
        </div>
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>

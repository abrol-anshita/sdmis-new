<?php

$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper " <?= $showSearchCls ?>>
    <?php
    
    $form = \yii\bootstrap\ActiveForm::begin([
        'id' => 'CourseSearchForm',
        'action' => \yii\helpers\Url::toRoute(['course/index']),
        'method' => 'GET',
        'options' => [
            'class' => 'widget__wrapper-searchFilter'
        ]
    ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton" <?= (isset($searchParams['CourseSearch']) && !empty($searchParams['CourseSearch'])) ? "style='display:block;'": "" ?>>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group field-usersearch-search has-success">
                    <?=
                        $form->field($model, 'code')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Code'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group field-usersearch-search has-success">
                    <?=
                        $form->field($model, 'name')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Name'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
            
            <div class="filters-wrapper__action">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                    </div>
                    </div>
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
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
	<div class="adm-c-tableGrid__wrapper__head">
    <div class="filters-wrapper" <?= (isset($searchParams['CourseSearch']) && !empty($searchParams['CourseSearch'])) ? "style='display:block;'": "" ?>>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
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
        <div class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
         </div>
    
</div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>
</div>
</div>
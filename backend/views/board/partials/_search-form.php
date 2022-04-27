<?php

$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper hide adm-u-pad7_10 " <?= $showSearchCls ?>>
    <?php


<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'BoardSearchForm',
    'action' => \yii\helpers\Url::toRoute(['board/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper adm-u-pad7_10" <?= (isset($searchParams['BoardSearch']) && !empty($searchParams['BoardSearch'])) ? "style='display:block;'": "" ?>>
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
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
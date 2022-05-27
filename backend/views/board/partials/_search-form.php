<?php
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper hide adm-u-pad7_10 " <?= $showSearchCls ?>>
    <?php
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'BoardSearchForm',
            'action' => \yii\helpers\Url::toRoute(['board/index']),
            'method' => 'GET',
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton" <?= (isset($searchParams['BoardSearch']) && !empty($searchParams['BoardSearch'])) ? "style='display:block;'": "" ?>>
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
        <div class="filters-wrapper__action">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
      </div>
        <div class="adm-c-button cml-10">
    <?= \yii\helpers\Html::submitButton('Reset', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
  </diV>
     </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
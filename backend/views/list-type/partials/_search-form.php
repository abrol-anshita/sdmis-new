<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'listTypeSearchForm',
            'action' => \yii\helpers\Url::toRoute(['list-type/index']),
            'method' => 'GET',
        ]);
?>


<div class="filters-wrapper  hide adm-u-pad7_10" <?= (isset($searchParams['ListTypeSearch']) && !empty($searchParams['ListTypeSearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                        <?=
                            $form->field($model, 'name')->textInput([
                                'placeholder' => 'Search',
                                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date'
                            ])->label(FALSE)
                        ?>
                </div>
            </div>
        </div>   
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                <?=
                        $form->field($model, 'type', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($listTypeArr, ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
                ?>
                </div>
            </div>
        </div>   
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
        </div>
       
     </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>
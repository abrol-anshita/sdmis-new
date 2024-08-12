<?php
use yii\helpers\Url;
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['BoardSearch']) && array_filter($searchParams['BoardSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    <?php
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'BoardSearchForm',
            'action' => \yii\helpers\Url::toRoute(['board/index']),
            'method' => 'GET',
        ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton" <?= (isset($searchParams['BoardSearch']) && !empty($searchParams['BoardSearch'])) ? "style='display:block;'": "" ?>>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'code')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Code',
                            'maxlength' => true,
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
                            'placeholder' => 'Name',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
                <a href="<?= Url::toRoute(['board/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
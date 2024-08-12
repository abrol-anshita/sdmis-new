<?php
use common\models\AccountHead;
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['AccountHeadSearch']) && array_filter($searchParams['AccountHeadSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    <?php
    
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'AccountHeadForm',
            'action' => \yii\helpers\Url::toRoute(['account-head/index']),
            'method' => 'GET',
        ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
        <div class="form-grider design1">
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
                        $form->field($model, 'title')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Title',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'parent_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        AccountHead::getParentCodes(), ['class' => 'chzn-select' , 'prompt' => 'Select Parent']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="/account-head/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
            
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>

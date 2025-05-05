<?php

use common\models\Regional;
use common\models\report\TmaReports;

$searchParams = Yii::$app->request->queryParams;
$action = Yii::$app->controller->action->id;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TmaReports',
            'method' => 'GET',
        ]);
$showSearchCls = (isset($searchParams['AccountSearchForm']) && array_filter($searchParams['AccountSearchForm'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()):?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                    ?>
                  
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($action == 'tma-recieved-rc-ai')  : ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'received_by', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        TmaReports::getTmsStatusDropdown(), ['class' => 'chzn-select']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Enrollment No'
                           
                        ])->label(FALSE)
                    ?>
              </div>
            </div>
        </div>
        <?php endif; ?>
        
        
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 exportStudent', 'type' => 'submit']) ?>
                <?= \yii\helpers\Html::a('Reset', $action, ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 resetForm', 'type' => 'reset']) ?>
            </div>
        </div>
    </div>
</div>


<?php \yii\bootstrap\ActiveForm::end(); ?>


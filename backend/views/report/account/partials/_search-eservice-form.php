<?php
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => $formName,
            'action' => \yii\helpers\Url::toRoute([$actionUrl]),
            'method' => 'GET',
        ]);
?>

<div class="filters-wrapper hide adm-u-pad7_10"<?= (isset($searchParams[$formName]) && !empty($searchParams[$formName])) ? "style='display:block;'" : "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                        $form->field($model, 'from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from_date',
                            'placeholder' => 'From Date'
                        ])->label(FALSE)
                    ?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                        $form->field($model, 'to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to_date',
                            'placeholder' => 'To Date'
                        ])->label(FALSE)
                    ?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()):?>
                    <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                   )->label(FALSE);
                  ?>
                   <?php endif;?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()):?>
                    <?=
                    $form->field($model, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        [
                    common\models\Transaction::PAYMENT_TYPE_UBI => 'UBI',
                    common\models\Transaction::PAYMENT_TYPE_IDBI => 'IDBI',
                    common\models\Transaction::PAYMENT_TYPE_HDFC => 'HDFC'
                        ], ['class' => 'chzn-select', 'prompt' => 'Select Payment Type']
                   )->label(FALSE);
                  ?>
                   <?php endif;?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
          
                    <?=
                    $form->field($model, 'group_by_payment', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Payment Type']
                   )->label(FALSE);
                  ?>
            
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
          
                    <?=
                    $form->field($model, 'group_by_eservice', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Eservice']
                   )->label(FALSE);
                  ?>
            
              </div>
            </div>
        </div>
    </div>
</div>


<div class="filters-wrapper" <?= (isset($searchParams[$formName]) && !empty($searchParams[$formName])) ? "style='display:block;'" : "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'from_date')->textInput([
                'placeholder' => 'From Date',
                'class' => 'from_date',
                'autocomplete' => 'off'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'to_date')->textInput([
                'placeholder' => 'To Date',
                'class' => 'to_date',
                'autocomplete' => 'off'
            ])->label(FALSE)
            ?>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()):?>
            <li>
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
        <li>
            <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [
                    common\models\Transaction::PAYMENT_TYPE_UBI => 'UBI',
                    common\models\Transaction::PAYMENT_TYPE_IDBI => 'IDBI',
                    common\models\Transaction::PAYMENT_TYPE_HDFC => 'HDFC'
                        ], ['class' => 'chzn-select', 'prompt' => 'Select Payment Type']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'group_by_payment', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Payment Type']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'group_by_eservice', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Eservice']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>


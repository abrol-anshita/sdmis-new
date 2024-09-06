<?php
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'accountSearchForm',
            'action' => \yii\helpers\Url::toRoute(['report/account/index']),
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['AccountSearchForm']) && array_filter($searchParams['AccountSearchForm'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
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
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                    <?=
                        $form->field($model, 'account_head', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            common\models\report\AccountSearchForm::accountHeadList(), ['class' => 'chzn-select', 'prompt' => 'Select Account Head']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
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
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'gender', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    [
                        'male' => 'Male',
                        'female' => 'Female',
                    ], ['class' => 'chzn-select', 'prompt' => 'Select Gender']
                   )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'disablity', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    [
                        '1' => 'Yes',
                        '2' => 'No',
                    ], ['class' => 'chzn-select', 'prompt' => 'Select Disablity']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'group_by_month', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Month']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'group_by_course', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Course']
                )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'group_by_regional', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Regional Center']
                  )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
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
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'group_by_account_head', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Account Head']
                )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'group_by_gender', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['No', 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Group By Gender']
                )->label(FALSE);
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


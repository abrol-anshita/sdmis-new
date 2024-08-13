<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'userSearchForm',
            'action' => \yii\helpers\Url::toRoute(['user/index']),
            'method' => 'GET',
        ]);
$showSearchCls = (isset($searchParams['UserSearch']) && array_filter($searchParams['UserSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     
                     <?=
                        $form->field($model, 'search')->textInput([
                            'placeholder' => 'Username/Name',
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                    $form->field($model, 'email')->textInput([
                        'placeholder' => 'Email',
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                $form->field($model, 'role_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\AuthItem::rolesArr(), ['class' => 'chzn-select', 'prompt' => 'Select Role']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     
                <?=
                $form->field($model, 'status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['0' => 'Inactive', '10' => 'Active'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="action-button">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <a href="/user/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </diV>
    </div>
</div>


<?php \yii\bootstrap\ActiveForm::end(); ?>
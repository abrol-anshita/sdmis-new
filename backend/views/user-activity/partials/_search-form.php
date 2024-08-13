<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'logUserActivityForm',
            'action' => \yii\helpers\Url::toRoute(['user-activity/index']),
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['LogUserActivitySearch']) && array_filter($searchParams['LogUserActivitySearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'username')->textInput([
                        'placeholder' => 'Username',
                        'class'   => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                        'placeholder' => 'Student Name',
                        'class'   => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                    $form->field($model, 'enrollment_no')->textInput([
                        'placeholder' => 'Student Enrollment No',
                        'class'   => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                    $form->field($model, 'ip_address')->textInput([
                        'placeholder' => 'IP Address',
                        'class'   => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'maxlength' => true,

                    ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', [''], ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 ', 'type' => 'submit']) ?> 
            </div>
            
        </div>
        
    </div>
</div>


<?php \yii\bootstrap\ActiveForm::end(); ?>
<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'logStudentProfileSearchForm',
            'action' => \yii\helpers\Url::toRoute(['tejasvini/index']),
            'method' => 'GET',
        ]);
$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">      
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) : ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                                $form->field($model, 'studyCenterId', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                        common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                                )->label(FALSE);
                        ?>
                        </div>
                </div>
            </div>
                            
        <?php endif; ?>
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
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'email')->textInput([
                        'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Email',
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
                    $form->field($model, 'mobile')->textInput([
                        'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'autofocus' => true,
                        'placeholder' => 'Mobile',
                        'maxlength' => true,
                    ])->label(False)
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'medium_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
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
                        ->dropDownList([0 => 'Pending', 1 => 'Approved', '2' => 'Rejected'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>

                <a href="<?= yii\helpers\Url::toRoute(['tejasvini/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>

                <a href="<?= yii\helpers\Url::toRoute(['tejasvini/export']) ?>" class="btn theme-button adm-u-pad15_22 text-light mb-1">Export</a>
            </div>
            
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>

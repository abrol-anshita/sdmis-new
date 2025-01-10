<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'userSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center-datesheet/index']),
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['StudyCenterDatesheetSearch']) && array_filter($searchParams['StudyCenterDatesheetSearch'])) ? "" : "hide";
$studyCenterParams = [];
if (Yii::$app->user->hasRegionalCenterRole()) {
    $studyCenterParams['regionalCenterCode'] = $regionalCenterCode;
}
$studyCenterList = common\models\StudyCenter::getStudyCenterDropdown($studyCenterParams);
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' => true,
                            'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() ||  Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()) : ?>    
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                  <?=
                        $form->field($model, 'regionalCenterCode', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            \common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Centre']
                        )->label(FALSE);
                  ?>
                   
                       
                </div>
            </div>
        </div>  
        <?php endif; ?>
    
    
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()) : ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                  <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            $studyCenterList, ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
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
                $form->field($model, 'search')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Name'
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                  <?=
                        $form->field($model, 'is_active', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([0 => 'Inactive', 1 => 'Active'], ['class' => 'chzn-select', 'prompt' => 'Select Status']
                        )->label(FALSE);
                  ?>
                       
                </div>
            </div>
        </div>
        <div class="action-button">
            <div class="adm-c-button cml-10">
               <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
               <a href="<?= yii\helpers\Url::toRoute(['study-center-datesheet/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </diV>
     </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>
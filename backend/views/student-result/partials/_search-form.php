<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'studentGradeForm',
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['StudentResultGradeSearch']) && array_filter($searchParams['StudentResultGradeSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' => true,
                            'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php if(Yii::$app->user->hasAdminRole()) : ?>    
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                    <?=
                        $form->field($model, 'regional_code', [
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
    
    
        <?php if(Yii::$app->user->hasAdminRole()) : ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                    <?=
                        $form->field($model, 'study_center_id', [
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
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Name',
                    'maxlength' => true,
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div c+lass="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'enrollment_no')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Enrollment No',
                    'maxlength' => true,
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'reference_no')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Reference No',
                    'maxlength' => true,
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        
        
        
        <div class="action-button">
            <div class="adm-c-button cml-10">
               <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
               <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
               <?php if (\Yii::$app->user->hasAdminRole()): ?>
               <input type="submit" class="btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3  theme-button" value="Export"
                formaction="/student-result/export" />
                <?php endif; ?>
                <?php if (\Yii::$app->user->hasStudyCenterRole()): ?>
               <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="Export CSV"
                formaction="/modules/student-result/export" />
               <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="Print Pdf"
                formaction="/modules/student-result/pdf-export" />
                <?php endif; ?>
            </div>
        </diV>
     </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>
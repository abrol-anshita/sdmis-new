<?php
use common\models\AttendanceView;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
        'id' => 'StudentSearchForm',
    ]
    
]);
?>


<div class="filters-wrapper hide adm-u-pad7_10"<?= (isset($searchParams['StudentSearch']) && !empty($searchParams['StudentSearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                   ?>   
                       <?php endif;?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasMakerRole()): ?> 
                    <?=
                            $form->field($model, 'public_exam_center_id', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\PublicExamCenter::getExamCenterDropdown([
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                            ]), ['class' => 'chzn-select', 'prompt' => 'Public Exam Center']
                            )->label(FALSE);
                    ?>
                       <?php endif;?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               
                    <?=
                    $form->field($model, 'is_freezed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([
                        AttendanceView::ATTENDANCE_FREEZED_YES => 'Yes', 
                        AttendanceView::ATTENDANCE_FREEZED_NO => 'No'
                    ], ['class' => 'chzn-select', 'prompt' => 'Is Attendance Marked'])
                    ->label(FALSE);
                ?>
                     
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               
                <?=
                    $form->field($model, 'is_freezed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([
                        AttendanceView::ATTENDANCE_FREEZED_YES => 'Yes', 
                        AttendanceView::ATTENDANCE_FREEZED_NO => 'No'
                    ], ['class' => 'chzn-select', 'prompt' => 'Is Attendance Marked'])
                    ->label(FALSE);
                ?>
                     
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               
                <?=
                $form->field($model, 'public_sub_exam_center_id')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Public Sub Exam Center',
                    'autocomplete' => 'off',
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
                $form->field($model, 'total_students')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Total Student',
                    'autocomplete' => 'off',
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
                $form->field($model, 'total_present')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Total Present',
                    'autocomplete' => 'off',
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
                $form->field($model, 'total_absent')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Total absent',
                    'autocomplete' => 'off',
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
                $form->field($model, 'total_absent')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Total absent',
                    'autocomplete' => 'off',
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
                $form->field($model, 'total_unfair')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Total Unfair',
                    'autocomplete' => 'off',
                    'maxlength' => true,
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 ', 'type' => 'submit']) ?>

<a href="<?= yii\helpers\Url::toRoute(['/'.Yii::$app->request->getPathInfo()]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1 mr-3">Reset</a>
            </div>
        </div>
    </div>
</div>



           
        
<?php \yii\bootstrap\ActiveForm::end(); ?>
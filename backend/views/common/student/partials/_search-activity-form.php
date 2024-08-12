<?php

use common\models\StudentActivity;
use common\models\Student;
use common\models\Role;
use common\models\User;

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
<div class="filters-wrapper hide adm-u-pad7_10">
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton" <?= (isset($searchParams['StudentSearch']) && !empty($searchParams['StudentSearch'])) ? "style='display:block;'" : "" ?>>
<div class="form-grider cop-form design1 field-formSearch-media_directory_id">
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
    <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
        <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
            <?=
                    $form->field($model, 'stream_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Stream::getStreamDropdown([
                                'showBlock' => TRUE,
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                            ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                    )->label(FALSE);
            ?>
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
       </div>
    </div>
  </div>
  <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
            $form->field($model, 'reference_no')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Reference No',
                'autocomplete' => 'off',
                'maxlength' => true,
            ])->label(FALSE);
            ?>
        </div>
     </div>
</div>
<div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Enrollment No',
                'autocomplete' => 'off',
                'maxlength' => true,
            ])->label(FALSE);
            ?>
      </div>
            </div>
            <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'application_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Student::getStatusDropdown(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Application Status']
                    )->label(FALSE);
            ?>
      </div>
   </div>
 </div>
 <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'user_by', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(User::getUserDropdown([
                                'roleId' => [
                                    Role::ROLE_MAKER,
                                    Role::ROLE_VERIFIER,
                                    Role::ROLE_ONDEMAND_MAKER,
                                    Role::ROLE_ONDEMAND_CHECKER
                                ]
                            ]), ['class' => 'chzn-select'
                        , 'prompt' => 'Select User']
                    )->label(FALSE);
            ?>
      </div>
</div>
</div>

<div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'role_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Role::rolesArr(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Role']
                    )->label(FALSE);
            ?>
            </div>
        </div>
  </div>

       <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
            $form->field($model, 'from_date')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datetimepicker from__date',
                'placeholder' => 'From Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
     </div>
</div>
 </div>
 <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            
            <?=
            $form->field($model, 'to_date')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datetimepicker from__date',
                'placeholder' => 'To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
          </div>
</div>
 </div>
 <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'device_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\StudentActivity::getDeviceTypeDropDown(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Device Type']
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
          <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
            </div>

</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
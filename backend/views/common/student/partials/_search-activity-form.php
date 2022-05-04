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
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </div>
     </div>
</div>
<div class="form-grider cop-form design1 field-formSearch-media_directory_id">
            <div class="cop-form--container">
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment No',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
      </div>
            </div>
        <li>
            <?=
                    $form->field($model, 'application_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Student::getStatusDropdown(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Application Status']
                    )->label(FALSE);
            ?>
        </li>
        <li>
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
        </li>
        <li>
            <?=
                    $form->field($model, 'role_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Role::rolesArr(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Role']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'from_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'From Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'to_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'device_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\StudentActivity::getDeviceTypeDropDown(), ['class' => 'chzn-select'
                        , 'prompt' => 'Select Device Type']
                    )->label(FALSE);
            ?>
        </li>

        <li class="action-button">
<?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
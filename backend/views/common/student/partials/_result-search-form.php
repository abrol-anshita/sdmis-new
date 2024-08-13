<?php
use common\models\User;
use common\models\Role;
use common\models\search\StudentResultSearch;

//$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
//print_r($searchParams);exit;
$form = yii\bootstrap\ActiveForm::begin([
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
        'id' => 'StudentResultSearchForm',
    ]
]);
$showSearchCls = (isset($searchParams['StudentResultSearch']) && array_filter($searchParams['StudentResultSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col3">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
       
                    <div data-index='1'>
                        <?=
                                $form->field($model, 'course_code', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                        common\models\Course::getObeCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                                )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
                 

        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
          
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div data-index='2'>
                        <?=
                            $form->field($model, 'regional_code', [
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
        </div>
        <?php endif; ?>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
                    <div data-index='3'>
                        <?=
                            $form->field($model, 'reference_no')->textInput([
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'placeholder' => 'Reference Number',
                                'autocomplete' => 'off',
                                'maxlength' => true,
                            ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
                    <div data-index='4'>
                        <?=
                            $form->field($model, 'enrollment_no')->textInput([
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'placeholder' => 'Enrollment Number',
                                'autocomplete' => 'off',
                                'maxlength' => true,
                            ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
                    <div data-index='5'>
                        <?=
                            $form->field($model, 'name')->textInput([
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'placeholder' => 'Student Name',
                                'autocomplete' => 'off',
                                'maxlength' => true,
                            ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
                    <div  data-index='6'>
                        <?=
                            $form->field($model, 'study_center_id', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown([
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
                                'studyCenterCategory' => \common\models\StudyCenter::CATEGORY_OBE
                            ]), ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Center']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
            
        <?php if ( \Yii::$app->user->hasRcExaminationRole() ): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"> 
                    <div  data-index='6'>
                        <?=
                            $form->field($model, 'study_center_id', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown([
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
                                'studyCenterCategory' => \common\models\StudyCenter::CATEGORY_OBE,
                                'regionalCenterCode' => $model->regional_code
                            ]), ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Center']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
     
        <div  class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
                <?= \yii\helpers\Html::submitButton('Export', ["class" => "btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn"]) ?>
                <?= \yii\helpers\Html::submitButton('Print', ["class" => "btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn"]) ?>
                <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1 has-margin-left-10">Reset</a>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
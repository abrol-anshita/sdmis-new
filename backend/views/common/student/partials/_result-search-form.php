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
?>
<div class="filters-wrapper" <?= (isset($searchParams['StudentResultSearch']) && !empty($searchParams['StudentResultSearch'])) ? "style='display:block;'" : "" ?>>
    <ul class="studentSummaryFilters">
       
        <li data-index='1'>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Course::getObeCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li data-index='2'>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                                    'forceCache' => TRUE,
                                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
       
        <li data-index='3'>
            <?=
            $form->field($model, 'reference_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Reference Number',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='4'>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment Number',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='5'>
            <?=
            $form->field($model, 'name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Student Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
       
      
       <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li  data-index='6'>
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
            </li>

       
        <?php endif; ?>
            
        <?php if ( \Yii::$app->user->hasRcExaminationRole() ): ?>
            <li  data-index='6'>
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
            </li>

       
        <?php endif; ?>
     
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
         <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Export', ["class" => "button blue small obe_result_export"]) ?>
        </li>
         <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Print', ["class" => "button blue small obe_result_print"]) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
    
    </ul>
    <div class="clearfix"></div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
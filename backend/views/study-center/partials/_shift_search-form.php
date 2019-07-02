<?php
$searchParams = Yii::$app->request->queryParams;
$studyCenters = \common\models\StudyCenter::getStudyCenterDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/shift-students']),
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);
?>
<div class="filters-wrapper" <?=  "style='display:block;'"?>>
    <ul>
        <li>
           <?=
                $form->field($model, 'study_center_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($studyCenters, ['class' => 'chzn-select country', 'prompt' => 'Select Study Center']
                )->label(false)
            ?>
        </li>
         <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown([
                        'forceCache' => TRUE,
                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>               
        </li>
       
        <li>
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
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
 <?= $this->render('_sc-modal.php') ?>
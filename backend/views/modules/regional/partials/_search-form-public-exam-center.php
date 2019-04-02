<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'PublicExamAttendanceSearchForm',
    'action' => \yii\helpers\Url::toRoute(['modules/regional/public-exam-center']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['PublicExamCenterSearch']) && !empty($searchParams['PublicExamCenterSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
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
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
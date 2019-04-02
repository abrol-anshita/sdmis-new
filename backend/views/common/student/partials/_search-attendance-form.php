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
<div class="filters-wrapper" <?= (isset($searchParams['StudentSearch']) && !empty($searchParams['StudentSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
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
        <?php endif;?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasMakerRole()): ?> 
                <li>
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
                </li>
            <?php endif; ?>
            <li>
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
            </li>
            <li>
                <?=
                $form->field($model, 'public_sub_exam_center_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Public Sub Exam Center',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                $form->field($model, 'total_students')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Total Student',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>    
            <li>
                <?=
                $form->field($model, 'total_present')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Total Present',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>    
            <li>
                <?=
                $form->field($model, 'total_absent')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Total absent',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>    
            <li>
                <?=
                $form->field($model, 'total_unfair')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Total Unfair',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/'.Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
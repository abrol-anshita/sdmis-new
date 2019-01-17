<?php
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['AccountSearchForm']) && !empty($searchParams['AccountSearchForm'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()):?>
            <li>
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
        <li>
            <?=
                $form->field($model, 'state_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'district_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select District']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'study_center_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'sort', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\report\PublicExamSearch::getSortDropDown(), ['class' => 'chzn-select', 'prompt' => 'Sort']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'sort_type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([4 => 'SORT_ASC', 3 => 'SORT_DESC']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="/report/public-exam/exam-fee-export">
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>


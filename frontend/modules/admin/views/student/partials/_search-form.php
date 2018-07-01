<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSearchForm',
            'action' => \yii\helpers\Url::toRoute(['student/registration']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
            $form->field($model, 'academic_year_code')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Code'
            ])->label(FALSE);
            ;
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'stream_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'admissionStatus', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'bookStatus', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <!--        <li>
        <?
        $form->field($model, 'reference_no')->textInput([
            'placeholder' => 'Reference No'
        ])->label(FALSE)
        ?>
                </li>-->
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Enrollment No'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Name'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'email')->textInput([
                'placeholder' => 'Email'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'fromDate')->textInput([
                'placeholder' => 'From Date'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'toDate')->textInput([
                'placeholder' => 'To Date'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'existingLearner', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([1 => 'YES', 0 => 'NO'], ['class' => 'chzn-select', 'prompt' => 'Select Existing Learner']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'toc', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([1 => 'YES', 0 => 'NO'], ['class' => 'chzn-select', 'prompt' => 'Select TOC']
                    )->label(FALSE);
            ?>
        </li>


        <li class="action-button">
<?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
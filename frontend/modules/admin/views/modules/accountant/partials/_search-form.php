<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSearchForm',
            'action' => \yii\helpers\Url::toRoute(['accountant/index', 'type' => $type]),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\AcademicYear::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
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
                    ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                    )->label(FALSE);
            ?>
        </li>

        <li>
            <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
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
        <?php if($type==\common\models\Student::TYPE_PAID):?>
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Enrollment No'
            ])->label(FALSE)
            ?>
        </li>
        <?php endif;?>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Name'
            ])->label(FALSE)
            ?>
        </li>

        <li>
            <?=
            $form->field($model, 'fromDate')->textInput([
                'placeholder' => 'From Date',
                'class' => 'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'toDate')->textInput([
                'placeholder' => 'To Date',
                'class' => 'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
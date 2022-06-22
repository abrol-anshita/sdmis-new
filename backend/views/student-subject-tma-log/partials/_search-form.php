<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('CommonStudentController.createUpdate();');
?>

<?php
$form = ActiveForm::begin([
            'id' => 'searchForm',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="clearfix"></div>
<div class="filters-wrapper ">
    <ul class="c-columnd c-columnd--col-5 c-columnd-xs"> 
    <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                common\models\Stream::getStreamDropdown([
                    'showBlock' => TRUE,
                ]), ['class' => 'chzn-select', 'prompt' => 'Select Block']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'autofocus' => true,
                'placeholder' => 'Student Name',
            ])->label(False)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'subject_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Subject::getSubjectDropdown([
                        ]), ['class' => 'chzn-select dropdownSubject', 'prompt' => 'Select Subject']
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
        <li class="action-button">
            <?= Html::submitButton( 'Search', ['class' => 'button blue small', 'name' => 'search-button']) ?>
        </li>
        <li class="action-button">  
            <a href="<?= yii\helpers\Url::toRoute(['student-subject-tma-log/index']) ?>" class="button grey small">Reset</a>
        </li>
    </ul>
</div>
<?php ActiveForm::end(); ?>
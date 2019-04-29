<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'existingStudentSearchForm',
            'action' => \yii\helpers\Url::toRoute(['existing-student/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ExistingStudentSearch']) && !empty($searchParams['ExistingStudentSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'enrollment')->textInput([
                'placeholder' => 'Search By Enrollment'
            ])->label(FALSE)
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search By Name'
            ])->label(FALSE)
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'fname')->textInput([
                'placeholder' => 'Search By Father Name'
            ])->label(FALSE)
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'mname')->textInput([
                'placeholder' => 'Search By Mother Name'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
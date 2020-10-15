<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'logUserActivityForm',
            'action' => \yii\helpers\Url::toRoute(['user-activity/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['LogUserActivitySearch']) && !empty($searchParams['LogUserActivitySearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'username')->textInput([
                'placeholder' => 'Username'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Student Name'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Student Enrollment No'
            ])->label(FALSE)
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'ip_address')->textInput([
                'placeholder' => 'IP Address'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::a('Reset', [''], ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
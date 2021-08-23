<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSearchForm',
            //'action' => \yii\helpers\Url::toRoute(['student/student-video-screen']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        
        
        <li>
            <?=
            $form->field($model, 'reference_no')->textInput([
                'placeholder' => 'Reference No'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Enrollment No'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'from_date')->textInput([
                'placeholder' => 'From Date',
                'class'=>'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'to_date')->textInput([
                'placeholder' => 'To Date',
                'class'=>'selectdatePicker'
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
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
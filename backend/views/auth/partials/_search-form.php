<?php
use common\models\Eservice;
use common\models\StudentEservice;

$this->registerJs('CommonStudentController.createUpdate();');
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'EserviceReportForm',
    'action' => \yii\helpers\Url::toRoute(['auth/eservice-report']),
    'method' => 'GET',
]);
?>
    <ul>
        <li>
            <?=
                    $form->field($model, 'eservice_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    Eservice::getEserviceDropdown(), ['class' => '', 'prompt' => 'Eservice']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'eservice_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    StudentEservice::getStatus(), ['class' => '', 'prompt' => 'Eservice Status']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'from_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Approved From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'to_date')->textInput([
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'Approved To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', ['auth/eservice-report'], ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
        </li>
        <li class="action-button">
            
        </li>
    </ul>
<?php \yii\bootstrap\ActiveForm::end(); ?>
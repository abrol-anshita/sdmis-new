<?php 
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'norificationForm',
            'action' => $action,
                'method' => 'GET',
                'options' => [
                    'autocomplete' => 'off'
                ],
        ]);
?>
<div class="filters-wrapper" style='display:block;'>
    <ul>
       
        <li>
            <?=
                    $form->field($searchModel, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
        </li>

        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Print', ['class' => 'button blue small', 'type' => 'submit','target' => '_blank']) ?>
        </li>

    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>


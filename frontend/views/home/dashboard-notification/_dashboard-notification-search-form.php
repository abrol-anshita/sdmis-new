<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'DashboardNotificationForm',
    'action' => \yii\helpers\Url::toRoute(['home/dashboard-notifications']),
    'method' => 'GET',
]);

$this->registerJs('StudentEserviceController.fromDatePicker();');
$this->registerJs('StudentEserviceController.toDatePicker();');
?>
<div class="filters-wrapper" <?= (isset($searchParams['DashboardNotificationSearch']) && !empty($searchParams['DashboardNotificationSearch'])) ? "style='display:block;'": "" ?>>
    <div class="row">
        <div class="col-md-5 col-sm-6 col-xs-12">            
            <?=
                $form->field($model, 'title', [
                    'options' => ['class' => 'form-group ' ],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                ->textInput(['class' => 'form-control new__field is__form__field', 'placeholder' => 'Title', 'maxlength' => true,])
                ->label('Title');
            ?>
        </div>
        <div class="col-md-5 col-sm-6 col-xs-12">
            <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n <div class='new_select'>{input} </div> \n{hint}\n{error}",
                    'options' => ['class' => 'form-group '],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList($notificationType, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Type'])
                ->label('Type');
            ?>
        </div>               
        <div class="col-md-2 col-sm-6 col-xs-12 action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button search-button blue small', 'type' => 'submit']) ?>
        </div>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
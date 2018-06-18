<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'SelectStreamForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::button('Stream 1 Block 1', ['class' => 'btn btn-primary streamOne', 'name' => 'button']) ?>
<?= Html::button('Stream 2', ['class' => 'btn btn-primary streamTwo', 'name' => 'button']) ?>
<?= Html::button('On Demand', ['class' => 'btn btn-primary streamThree', 'name' => 'button']) ?>
<br/>
<div class="container">
    <div class="row">
        <div class="col-12 col-md-4">
            <input hidden="true" name="stream" type="text" class="form-control is__form__field streamCode" />
            <input hidden="true" name="block" type="text" class="form-control is__form__field blockCode" />
        </div>
    </div>
</div>


<?= Html::submitButton('Register', ['class' => 'button blue small', 'name' => 'button']) ?>
<?php ActiveForm::end(); ?>


<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'StateSelection',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<h1>Please Choose Your State/UT</h1>
<?=
    $form->field($model, 'state_code')
    ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
    )->label('STATE/UT');
?>
<?=
    $form->field($model, 'identity_type')
    ->dropDownList($model->getIdentityType(), ['class' => 'chzn-select', 'prompt' => 'Select Indetity Type']
    )->label('IDENTITY TYPE');
?>
<?=
    $form->field($model, 'identity_no')
    ->textInput()->label('IDENTITY NO');
?>
<?=
    $form->field($model, 'course_id')
    ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
    )->label('COURSE APPLYING FOR');
?>
<?= Html::submitButton('Submit', ['class' => 'btn btn-primary', 'name' => 'button']) ?>

<?php ActiveForm::end(); ?>

<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$stateList = $districtList = [];
if ($model->code > 0) {
    $stateList = \common\models\location\State::getStateDropdown(['countryCode' => $model->country_code]);
    $districtList = \common\models\location\District::getDistrictDropdown(['stateCode' => $model->state_code]);
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'examCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Exam Center Name'
        ])->label('Exam Center Name');
        ?>
    </div>

</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Code'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'regional_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Country']
                )->label('Regional');
        ?>
    </div>
</div>
<div class="row">
     <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'is_public_exam_center', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                    [
                \common\models\ExamCenter::IS_PUBLIC_EXAM_CENTER_NO => 'No',
                \common\models\ExamCenter::IS_PUBLIC_EXAM_CENTER_YES => 'Yes'
                    ], ['class' => 'chzn-select']
            )->label('Is Public Exam');
         ?>
    </div>
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'address')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Address');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Address Line 1');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Address Line 2');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'country_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country']
                )->label('Country');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'state_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
                )->label('State');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'district_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
                )->label('District');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'pincode')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pin code'
        ]);
        ?>
    </div> 
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'seats_available')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Seat Available'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['exam-center/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
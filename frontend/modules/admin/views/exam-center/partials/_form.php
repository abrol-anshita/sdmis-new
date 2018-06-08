<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$stateList = $districtList =[];
if($model->id > 0) {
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
        $form->field($model, 'regional_code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'exam_center_code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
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
                        $stateList, ['class' => 'chzn-select state', 'prompt' =>'Select State']
                )->label('State');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'district_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [], ['class' => 'chzn-select district', 'prompt' =>'Select District']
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
<?php if ($model->id <= 0): ?>
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="sectionHead__wrapper">
                <ul class="upper">
                    <li class="active"><a href="javascript:;">User Information</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'firstname')->textInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'First Name'
            ]);
            ?>
        </div>
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'lastname')->textInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Last Name'
            ]);
            ?>
        </div>
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'username')->textInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Username'
            ]);
            ?>
        </div>
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'email')->textInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Email'
            ]);
            ?>
        </div>
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'password')->passwordInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Password'
            ]);
            ?>
        </div>
        <div class="col-md-6 col-xs-12">
            <?=
            $form->field($model, 'verifypassword')->passwordInput([
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Confirm Password'
            ]);
            ?>
        </div>
    </div>
<?php endif;?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['board/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
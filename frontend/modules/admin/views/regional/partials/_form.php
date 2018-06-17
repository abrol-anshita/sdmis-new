<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$stateList = $districtList = [];
if (!empty($model->guid)) {
    $stateModel = common\models\location\State::findByCode($model->state_code);
    if ($stateModel !== NULL) {
        $stateList[$stateModel['code']] = $stateModel['name'];
    }

    $districtModel = common\models\location\District::findByCode($model->district_code);
    if ($districtModel !== NULL) {
        $districtList[$districtModel['code']] = $districtModel['name'];
    }
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'regionalCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Regional center name'
        ])
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Regional code'
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'country_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country']
            )->label('Country');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'state_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
            )->label('State');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'district_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
            )->label('District');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <?=
        $form->field($model, 'address')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Address'
        ])
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'mobile_no')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Mobile number'
        ])->label('Mobile Number');
        ?>
    </div>
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'phone_no')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Phone number'
        ])->label('Phone Number');
        ?>
    </div>
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'fax_no')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Fax number'
        ])->label('Fax number');
        ?>
    </div>
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'regional_email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Email'
        ])
        ?>
    </div>
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'alternet_email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Other email'
        ])->label('Other Email')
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
<?php if (empty($model->guid)): ?>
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
                <?= Html::submitButton((empty($model->guid)) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['regional/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
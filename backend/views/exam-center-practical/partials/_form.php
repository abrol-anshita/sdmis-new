<?php

use common\models\ExamCentrePracticalSubject;
use common\models\caching\ModelCache;
use common\models\Subject;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$stateList = $districtList = [];
if ($model->code > 0) {
    $stateList = \common\models\location\State::getStateDropdown(['countryCode' => $model->country_code]);
    $districtList = \common\models\location\District::getDistrictDropdown(['stateCode' => $model->state_code]);
    $model->subject = ExamCentrePracticalSubject::getSubjectList($model->code);
}
// echo "<pre>"; print_r($model); die;
$subjectList = Subject::getSubjectDropdown(NULL, ['isPractical'=> ModelCache::IS_ACTIVE_YES, 'onDemand' => ModelCache::IS_ACTIVE_YES]);

?>

<?php
$form = ActiveForm::begin([
            'id' => 'ExamCenterPracticalForm',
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
                        \common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Region']
                )->label('Regional');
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
            'maxlength'=>6,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pin code'
        ]);
        ?>
    </div> 
    <div class="col-md-6 col-sm-6 col-xs-12">
    <?=
                $form->field($model, 'subject', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $subjectList, ['class' => 'chzn-select', 'prompt' => 'Select Subjects', 'multiple' => 'multiple']
                )->label('Subjects');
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
                <a href="<?= Url::toRoute(['exam-center-practical/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
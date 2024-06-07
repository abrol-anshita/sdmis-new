<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use common\models\Regional;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Locate (Study centre)';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php $form = ActiveForm::begin(['id' => 'locate-ai-form', 'options'=>['autocomplete' => 'off']]); ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header is__accordion__header--noIcon">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title"><?= $this->title; ?></span>
                                </button>
                            </h5>
                        </div>
                        <div class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'category', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\StudyCenter::getStudyCenterCategories(), ['class' => 'chzn-search chznSearchSingle showStudyCenter', 'prompt' => 'Select Category'])
                                                    ->label('<span class="is__form__label--title">Category</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'country_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-search chznSearchSingle showStudyCenter', 'prompt' => 'Select Country'])
                                                    ->label('<span class="is__form__label--title">Country</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'state_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                'isStudyCenterState' => 1
                                                            ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                    ->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'regional_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(Regional::getRegionalCenterDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Regional Center'])
                                                    ->label('<span class="is__form__label--title">Regional Center</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'district_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\District::getDistrictDropdown([
                                                                'isStudyCenterDistrict' => 1
                                                            ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                    ->label('<span class="is__form__label--title">District</span>');
                                            ?>
          
                                        </div>
<!--                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'stream_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(common\models\Stream::getStreamDropdown([
                                                            'showBlock' => TRUE,
                                                            'forceCache' => TRUE,
                                                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Stream'])
                                                    ->label('<span class="is__form__label--title">Stream</span>');
                                            ?>
          
                                        </div>-->
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'code', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field js-ai-code', 'placeholder' => 'AI Code'])
                                                    ->label('<span class="is__form__label--title">AI Code</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'study_medium_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList([], ['class' => 'chzn-search chznSearchSingle js-study-medium', 'prompt' => 'Study Medium'])
                                                    ->label('<span class="is__form__label--title">Study Medium</span>');
                                            ?>
          
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'study_center_type', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(common\models\StudyCenter::getStudyCenterType(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Type'])
                                                    ->label('<span class="is__form__label--title">Type</span>');
                                            ?>
          
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'status', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList([common\models\StudyCenter::STATUS_ACTIVE => 'Active', common\models\StudyCenter::STATUS_INACTIVE => 'Inactive',common\models\StudyCenter::STATUS_DISACCREDITED => 'Disaccredited'], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Status'])
                                                    ->label('<span class="is__form__label--title">Status</span>');
                                            ?>
          
                                        </div>
                                        <div class="col-md-4 col-12">
                                                    <?=
                                                        $form->field($model, 'renewal_from_date', [
                                                            'labelOptions' => ['class' => 'is__form__label']
                                                            ])->textInput([
                                                            'autofocus' => true,
                                                            'class' => 'form-control is__form__field from__date',
                                                            'placeholder' => 'Renewal From Date'
                                                        ])->label('Renewal From Date');
                                                    ?>
                                                </div>

                                            <div class="col-md-4 col-12">
                                                    <?=
                                                        $form->field($model, 'renewal_to_date', [
                                                            'labelOptions' => ['class' => 'is__form__label']
                                                            ])->textInput([
                                                            'autofocus' => true,
                                                            'class' => 'form-control is__form__field to__date',
                                                            'placeholder' => 'Renewal To Date'
                                                        ])->label('Renewal To Date');
                                                    ?>
                                                </div>

                                            <div class="col-md-4 col-12">
                                                    <?=
                                                        $form->field($model, 'accreditation_from_date', [
                                                            'labelOptions' => ['class' => 'is__form__label']
                                                            ])->textInput([
                                                            'autofocus' => true,
                                                            'class' => 'form-control is__form__field from__date',
                                                            'placeholder' => 'Accreditation From Date'
                                                        ])->label('Accreditation From Date');
                                                    ?>
                                                </div>

                                            <div class="col-md-4 col-12">
                                                    <?=
                                                        $form->field($model, 'accreditation_to_date', [
                                                            'labelOptions' => ['class' => 'is__form__label']
                                                            ])->textInput([
                                                            'autofocus' => true,
                                                            'class' => 'form-control is__form__field to__date',
                                                            'placeholder' => 'Accreditation To Date'
                                                        ])->label('Accreditation To Date');
                                                    ?>
                                                </div>
                                                </div>
                                    <div class="row">
                                        <div class="col-12"> 
                                            <div class="is__button__container is__button__container--right">
                                                <?= Html::a('Reset', [''], ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                                                <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row studycenter__main">
                                            <?= $this->render('partials/_study-center-detail', [
                                                'studyCenterData' => $studyCenterData,
                                                'model' => $model
                                                    ]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
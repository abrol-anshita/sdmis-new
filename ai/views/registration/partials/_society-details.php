<?php
$boardList[NULL] = 'Any Other';
$boardList = yii\helpers\ArrayHelper::merge($boardList, common\models\Board::getBoardDropdown());

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;

$form = ActiveForm::begin([
            'id' => 'AccreditationForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="col-12">
    <div class="is__form white--bg is__form-designTwo">
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-head d2">
                    Trust/Society Details
                </div>
            </div>
        </div>
        <div class="row">
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'management_name', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Name of Trust/Society</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-8">
                <?=
                        $form->field($model, 'management_address', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Address of Trust/Society</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'registration_year', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                        ->label('<span class="is__form__label--title">Year of Registration</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'registration_no', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Registration No.</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'registration_period', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Period of Registration</span>');
                ?>
            </div>
            <div class="col-12">
                <div id="" class="is__section-subhead mb-3">
                    Affiliation Details
                </div>
            </div> 
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'affiliation_board_code', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($boardList, ['class' => 'chzn-search chznSearchSingle'])
                        ->label('<span class="is__form__label--title">Name of the Board with which affiliated</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4 other-board <?= (empty($model->affiliation_board_code)) ? '' : 'd-none' ?>">
                <?=
                        $form->field($model, 'other_board_name', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Board Name'])
                        ->label('<span class="is__form__label--title">Other Board Name</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'affiliation_no', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Affiliation No</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'affiliation_year', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                        ->label('<span class="is__form__label--title">Year of Affiliation</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'affiliation_level', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getAffiliationLevel(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Level up to which Affiliated</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'affiliation_type', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getAffiliationType(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Is the affiliation permanent or temporary?</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4 affiliation_period <?= ($model->affiliation_type == common\models\CenterRegistration::AFFILIATION_TYPE_SENIOR_Temporary) ? '' : 'd-none' ?>">
                <?=
                        $form->field($model, 'affiliation_period', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">If the affiliation is temporary, up to what period?</span>');
                ?>
            </div>

        </div>
        <div class="next-section">
            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <a id="state-reset" href="<?= yii\helpers\Url::toRoute(['registration/other-details']) ?>" class="button button--right-res-full button--small button--radius blue" name="button">Back</a>
                        <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
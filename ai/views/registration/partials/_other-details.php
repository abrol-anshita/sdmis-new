<?php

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
                    Other Details
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-subhead mb-3">
                    No. of students in the school
                </div>
            </div>
            <?= $form->field($model, 'school_level')->hiddenInput()->label(false); ?>
            <?= $form->field($model, 'gender')->hiddenInput()->label(false); ?>
            <div id="" class="col-12 col-md-3 secondary secondary-boys">
                <?=
                        $form->field($model, 'sec_boys', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">Boys (Secondary)</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-3 secondary secondary-girls">
                <?=
                        $form->field($model, 'sec_girls', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">Girls (Secondary)</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-3 senior-secondary senior-secondary-boys">
                <?=
                        $form->field($model, 'srsec_boys', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">Boys (Senior Secondary)</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-3 senior-secondary  senior-secondary-girls">
                <?=
                        $form->field($model, 'srsec_girls', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">Girls (Senior Secondary)</span>');
                ?>
            </div>
            <div class="col-12">
                <div id="" class="is__section-subhead mb-3">
                    No. of classroom in the school
                </div>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'classroom', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">No. of Classrooms</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'hall', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">No. of Halls</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'computers', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">No. of Computers</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'is_library', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Library'])
                        ->label('<span class="is__form__label--title">Library</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4 library_book <?= ($model->is_library == \common\models\caching\ModelCache::IS_ACTIVE_YES) ? '' : 'd-none' ?>">
                <?=
                        $form->field($model, 'library_book', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">Library Book</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'pgt_tch', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">No. of Teachers (PGT)</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'tgt_tch', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                        ->label('<span class="is__form__label--title">No. of Teachers (TGT)</span>');
                ?>
            </div>
            <div class="col-12">
                <div id="" class="is__section-subhead mb-3">
                    Details of Laboratories
                </div>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'composite_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Composite Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'physics_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Physics Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'chemistry_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Chemistry Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'biology_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Biology Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'math_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Math Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'home_science_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Home Science Lab</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'computer_lab', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Computer Lab</span>');
                ?>
            </div>

        </div>
        <div class="next-section">
            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <a id="state-reset" href="<?= yii\helpers\Url::toRoute(['registration/basic-details']) ?>" class="button button--right-res-full button--small button--radius blue" name="button">Back</a>
                        <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
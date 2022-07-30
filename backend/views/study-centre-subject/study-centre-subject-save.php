<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->title =  "Study Centre Subject Form";
?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="row">
                        <?= Html::activeHiddenInput($model, 'study_center_id') ?>
                        
                        <div class="col-md-6 col-xs-6">
                            <?=
                                $form->field($model, 'subject_code', [
                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label']])
                                ->dropDownList(\common\models\Subject::getSubjectDropdown(NULL, [
                                    'isvocational' => \common\models\Subject::IS_VOCATIONAL_YES,
                                ]), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Subject',])
                                ->label('<span class="is__form__label--title">Subject</span>');
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Save' , ['class' => 'button blue small', 'name' => 'button']) ?>
                                    <a href="<?= Url::toRoute(['/study-centre-subject/study-centre-subject-save']) ?>" class="button grey small">Cancel</a>            
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </section>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
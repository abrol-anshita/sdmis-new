<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->title =  "Study Centre Vocational Subject Form";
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
<?php
if (Yii::$app->user->hasStudyCenterRole()) {
?>
<section class="widget__wrapper">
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
                                    ]), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Subject','multiple' => 'multiple', 'max_selected_options' => 3])
                                    ->label('<span class="is__form__label--title">Select Vocational Subject-(Maximum 3)</span>');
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
</section>
<?php
}
?>
<section class="widget__wrapper">
    <div class="is__review-container">
    
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Selected Vocational Subject Details </span>
            </div> 
            
            <div class="grid-view">
                <div class="table-responsive scrolling ">
                    <table>
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Subject</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subjectArr = [];
                            if(!empty($model->subject_code)){
                                $subjectArr = \common\models\Subject::getSubjectDropdown(NULL, [
                                    'isvocational' => \common\models\Subject::IS_VOCATIONAL_YES,
                                    'code' => $model->subject_code
                                ]); 
                            }else{
                            ?> 
                                <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>No Subject Selected!</strong></td>
                                </tr>
                            <?php    
                                }
                            ?>
                            <?php $srNo=1; foreach($subjectArr as $subjectName): ?>
                                <tr>
                                    <td><?=($srNo++)?></td>
                                    <td><?=($subjectName)?></td>
                                    
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        
                    </table>
                </div>
            </div> 
            
            
        </div>
    </div>
</section>

<style>
    table {
        width: 100%;
    }
    td, th {
        width: 25%;
        position: relative;
        padding: 12px;        
        border: 1px solid #f2f2f2;
    }
    td {
        color: #3c9cc9;
    }
</style>

<?php ActiveForm::end(); ?>
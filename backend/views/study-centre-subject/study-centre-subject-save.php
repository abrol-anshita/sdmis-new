<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
use common\models\CourseGroup;

$this->registerJs('StudyCenterController.levelMaxLimit();');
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
$courseGroups = CourseGroup::getCourseGroupDropDown(null,[
    'selectCols' => [
        'course_group.*',
        'course.name as courseName',
        'course.code as courseCode',
    ],
    'joinWithCourse' => 'innerJoin',
    'courseCodeInCourseTbl' => [
        \common\models\Course::OBE_LEVEL_A,
        \common\models\Course::OBE_LEVEL_B,
        \common\models\Course::OBE_LEVEL_C,
    ],
    'id' => [
        \common\models\CourseGroup::LEVEL_A_PRE_VOCATIONAL_ID,
        \common\models\CourseGroup::LEVEL_B_PRE_VOCATIONAL_ID,
        \common\models\CourseGroup::LEVEL_C_PRE_VOCATIONAL_ID,
    ],
    'orderBy' => [
        'course.name' => SORT_ASC
    ]
]);
  // print_r($postData);
            // die;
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
                            <?php
                                foreach ($courseGroups as $CourseGroupId => $courseGroup) {

                                $htmlParams = [
                                    'class' => 'levelCourseDropdown',
                                    'data-maxLimit' => $courseGroup['maxLimit'],
                                    'multiple' => 'multiple',
                                ];
                                
                            ?>
                            <div class="col-md-6 col-xs-6">
                                <?=
                                    $form->field($model, 'subject_code['.$courseGroup['courseCode'].']', [
                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                        'labelOptions' => ['class' => 'is__form__label']])
                                    ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown($CourseGroupId , null), $htmlParams)
                                    ->label('<span class="is__form__label--title">'.$courseGroup['courseName'].' - Course ' . $courseGroup['name'] . ' - Maximum Subjects ' . $courseGroup['maxLimit'] . '</span>');
                                ?>
                            </div>
                            <?php
                                }
                            ?>    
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
                                <th>Course</th>
                                <th>Subject</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subjectArr = [];
                            if(!empty($model->subject_code)){
                                $subjectCodes = [];
                                foreach( $model->subject_code as $codes){
                                    $subjectCodes = array_merge($subjectCodes,array_values($codes));
                                }

                            
                                $subjectArr = \common\models\Subject::getSubjectDropdown(NULL, [
                                    'selectCols' => [
                                        'subject.*',
                                        'course.code as courseCode',
                                        'course.name as courseName'
                                    ],
                                    'joinWithCourse' => 'leftJoin',
                                    'code' => $subjectCodes,
                                    ],
                                    true
                                ); 
                            
                            }else{
                            ?> 
                                <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>No Subject Selected!</strong></td>
                                </tr>
                            <?php    
                                }
                            ?>
                            <?php $srNo=1; foreach($subjectArr as $data): ?>
                                <tr>
                                    <td><?=($srNo++)?></td>
                                    <td><?=($data['courseCode'] . '-' . $data['courseName'])?></td>
                                    <td><?=($data['code'] . '-' . $data['name'])?></td>
                                    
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
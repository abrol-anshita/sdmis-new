<?php
use common\models\StudentSubject;
use common\models\Student;
use common\models\Stream;
use yii\helpers\Html;

$url = 'student';
if (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
}
if (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
}

$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['student_subject.subject_code' => SORT_ASC],
    'notToc' => 1
];
$studentSubjects = StudentSubject::findByStudentId($model->id, $subjectParams);
?>

<div class="u-generic__box design2 cmt-15">
    <div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Subject Details</div>
                </div>
            </div>
        </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                    <div class="adm-c-tableGrid__wrapper">
                        <div class="adm-c-tableGrid__container">
                            <div class="adm-c-tableGrid__box table-responsive withScroll">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Subject</th>
                                            <th>Result Status</th>
                                            <?php if($model->stream_code == Stream::STREAM_1CODE): ?>
                                            <th>Applied For TMA</th>
                                        
                                            <th>TMA Submission Status</th>
                                            <th>TMA Allocation Status</th>
                                            <th>TMA Evaluation Status</th>
                                            <th>TMA Marks</th>
                                            <th>TMA File</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                        <?php if(!empty($studentSubjects)): ?>
                            <?php foreach($studentSubjects as $key => $subject): ?>
                                <tr>
                                    <td><?= ++$key; ?></td>
                                    <td><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></td>
                                    <td><?php
                                        if($subject->result == StudentSubject::IS_RESULT_PASS){
                                           echo 'Passed';
                                        }else{
                                           echo '';      
                                        }
                                    ?></td>
                                     <?php if($model->stream_code == Stream::STREAM_1CODE): ?>
                                    <td><?php
                                        if($subject->is_tma == StudentSubject::IS_TMA_YES){
                                           echo 'Yes';
                                        }else{
                                           echo '';      
                                        }
                                    ?></td>
                                    
                                    <td>
                                        <?php //$subject->result != StudentSubject::IS_RESULT_PASS && !empty(StudentSubject::getTmsStatus()[$subject->tma_received]) ? 
                                       // StudentSubject::getTmsStatus()[$subject->tma_received] : 
                                       // '-'; ?>
                                         <?php 
                                         if($subject->result != StudentSubject::IS_RESULT_PASS && !empty(StudentSubject::getTmsStatus()[$subject->tma_received])){
                                            if($subject->subjectCode->is_vocational == \common\models\Subject::IS_VOCATIONAL_YES){
                                             echo "Not Applicable";
                                         }else{
                                             echo  StudentSubject::getTmsStatus()[$subject->tma_received];
                                            }
                                        }
                                         ?>
                                 
                                        
                                    </td>
                                    <td>
                                        <?php
                                        
                                        $status = $subject->tma_allocation_status  == StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED ? 'Tma Allocated' : 'Tma Allocation Pending';
                                        

                                        if($subject->tma_received == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject->tma_received == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                            echo $status;
                                        }elseif($subject->subjectCode->is_vocational == \common\models\Subject::IS_VOCATIONAL_YES){
                                             echo "Not Applicable";
                                            }else{
                                            echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                   <?php 
                                        
                                        if(empty($subject['tma_upload_date']) && empty($subject['tma_reupload_date']))
                                        {
                                           if($subject->subjectCode->is_vocational == \common\models\Subject::IS_VOCATIONAL_YES){
                                             echo "Not Applicable";
                                            }
                                            }
                                            
                                        elseif(!empty($subject['tma_reupload_date'])){
                                                echo $subject['tma_reupload_date'];
                                        }else{
                                                echo $subject['tma_upload_date'];
                                        }
                                   ?>
                                    </td>
                                    <td>
                                        <?php
                                        
                                        $status = $subject->tma_evaluation_status  == StudentSubject::TMA_EVALUATION_STATUS_COMPLETED ? 'Tma Evaluated' : 'Evaluation in Progress';
                                        if($subject->tma_received == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject->tma_received == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                            echo $status;
                                        }elseif($subject->subjectCode->is_vocational == \common\models\Subject::IS_VOCATIONAL_YES){
                                             echo "Not Applicable";
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?= !empty($subject->tma_marks) ? $subject->tma_marks : '-'; ?>
                                        
                                    </td>
                                    <td>
                                    <?php
                                        $urlTma = Html::a('<i class="fa fa-file-pdf-o"></i>', yii\helpers\Url::toRoute(['/student/tma-marks', 'guid' => $model->guid, 'subjectCode' => $subject->subject_code]),['class' => 'media',
                                    ]);
                                    ?>
                                        <?php if(!empty($subject->tma_media_id)) :?>
                                            <td><?= $urlTma ;?></td>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                            && $subject->result != StudentSubject::IS_RESULT_PASS
                                            && Student::deleteSubjectValidation($model->id)): ?>
                                        <td>
                                            <div class="action-bars">
                                            <a class="delete action-bars__link" href="javascript:;" title="View" data-url="<?= $url ?>" data-guid="<?= $model->guid ?>" data-subjectCode="<?= $subject->subject_code ?>">
                                                        <i class="far fa-trash-alt"></i>
                                                    </a>    
                                           
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                    
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?> 
                                <tr>No subject(s) Found.</tr>   
                    <?php endif; ?>
                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
    </div>
</div>










<?php
use common\models\StudentSubject;
use common\models\Student;
use common\models\Stream;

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
<div class="is__review-section">
        <div class="is__review-section--title"><span class="text">Subject Details</span></div>
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Result Status</th>
                             <?php if($model->stream_code == Stream::STREAM_1CODE): ?>
                            <th>Applied For TMA</th>
                           
                            <th>TMA Status/Marks</th>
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
                                    
                                    <td><?= empty($subject->tma_marks) && !empty(StudentSubject::getTmsStatus()[$subject->tma_received]) ? 
                                        StudentSubject::getTmsStatus()[$subject->tma_received] : 
                                        $subject->tma_marks; ?>
                                    </td>
                                    <?php endif; ?>
                                    <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                            && $subject->result != StudentSubject::IS_RESULT_PASS
                                            && Student::deleteSubjectValidation($model->id)): ?>
                                        <td><a href="javascript:;" class="deleteSubject" style="color:#e73c51" data-url="<?= $url ?>" data-guid="<?= $model->guid ?>" data-subjectCode="<?= $subject->subject_code ?>"><i class="fa fa-trash"></i></a></td>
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
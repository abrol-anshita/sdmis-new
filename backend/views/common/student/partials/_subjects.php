<?php
$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['student_subject.subject_code' => SORT_ASC],
    'notToc' => 1
];
$studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, $subjectParams);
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
                            <th>Applied For TMA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($studentSubjects)): ?>
                            <?php foreach($studentSubjects as $key => $subject): ?>
                                <tr>
                                    <td><?= ++$key; ?></td>
                                    <td><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></td>
                                    <td><?php
                                        if($subject->result == \common\models\StudentSubject::IS_RESULT_PASS){
                                           echo 'Passed';
                                        }else{
                                           echo '';      
                                        }
                                    ?></td>
                                    <td><?php
                                        if($subject->is_tma == \common\models\StudentSubject::IS_TMA_YES){
                                           echo 'Yes';
                                        }else{
                                           echo '';      
                                        }
                                    ?></td>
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
<?php
$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['student_subject.subject_code' => SORT_ASC],
];
$studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, $subjectParams);
?>
<div class="is__review-section">
        <div class="is__review-section--title"><span class="text">Result Details</span></div>
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Status</th>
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
                                        }elseif ($subject->result == \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE) {
                                           echo 'Failed';         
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
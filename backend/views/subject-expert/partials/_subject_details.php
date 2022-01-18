<?php 
use common\models\caching\ModelCache;
$subjectExpertSubject = \common\models\SubjectExpertSubject::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<?php if(!empty($subjectExpertSubject)): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10"><span class="text">Subject Details </span></div>
    <?php foreach($subjectExpertSubject as $subject): ?> 
        <ul class="is__review-section__list">
            <li>
                <span class="is__review-section__list--field">Subject</span>
                <span class="is__review-section__list--detail"><?=\common\models\Subject::getName($subject['subject_code']) ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Medium Code</span>
                <span class="is__review-section__list--detail"><?= \common\models\Medium::getName($subject['medium_code']) ?></span>
            </li>
            

        </ul>
    <?php endforeach; ?>
<?php endif; ?>
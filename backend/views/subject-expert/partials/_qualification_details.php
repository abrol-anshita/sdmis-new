<?php 
use common\models\caching\ModelCache;
use common\models\MstUniversity;
use common\models\MstQualification;
use common\models\SubjectExpertQualification;

$memberQualifications = [];
if(!empty($model)){
    $memberQualifications = SubjectExpertQualification::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
}
$subjectExpertQualification = \common\models\SubjectExpertQualification::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<?php if(!empty($subjectExpertQualification)): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10">
        <span class="text">Qualification Details </span>
        <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
    </div>
    <?php foreach($subjectExpertQualification as $qualification): ?> 
        <ul class="is__review-section__list">
            <li>
                <span class="is__review-section__list--field">Board/University</span>
                <span class="is__review-section__list--detail"><?=$qualification['board_university'] ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Qualification Degree</span>
                <span class="is__review-section__list--detail"><?= $qualification['qualification_degree'] ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Division</span>
                <span class="is__review-section__list--detail"><?= $qualification['division'] ? SubjectExpertQualification::getDivisionDropdown()[$qualification['division']] : 'Nil' ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Subjects</span>
                <span class="is__review-section__list--detail"><?= $qualification['subject'] ? $qualification['subject'] : 'Nil' ?></span>
            </li>
        </ul>
    <?php endforeach; ?>
<?php endif; ?>
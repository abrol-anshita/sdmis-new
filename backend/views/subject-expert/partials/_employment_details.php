<?php 
use common\models\caching\ModelCache;

$subjectExpertEmployment = \common\models\SubjectExpertEmployment::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<?php if(!empty($subjectExpertEmployment)): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10">
        <span class="text">Employment Details </span>
        <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
    </div>
    <?php foreach($subjectExpertEmployment as $employment): ?>
        <ul class="is__review-section__list">
            <li>
                <span class="is__review-section__list--field">Office Name</span>
                <span class="is__review-section__list--detail"><?=$employment['office_name'] ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Designation</span>
                <span class="is__review-section__list--detail"><?= $employment['designation'] ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Start Date</span>
                <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($employment['start_date'])) ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">End Date</span>
                <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($employment['end_date'])) ?></span>
            </li>

        </ul>
    <?php endforeach; ?>
<?php endif; ?>
<?php 
$subjectExpertAddress = \common\models\SubjectExpertAddress::getSubjectExpertAddress($model->id);
?>
<?php if(!empty($subjectExpertAddress) && !empty($subjectExpertAddress['permanentAddress'])): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10">
        <span class="text">Permanent Address Details </span>
        <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
    </div> 
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">House / Flat No</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['permanentAddress']['address1']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Street / Village</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['permanentAddress']['address2']?> <?=(!empty($studentAddress['permanentAddress']['address2'])) ? ','.$studentAddress['permanentAddress']['address2'] : '' ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Village/Ward No/Landmark</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['permanentAddress']['address3']?> <?=(!empty($studentAddress['permanentAddress']['address3'])) ? ','.$studentAddress['permanentAddress']['address3'] : '' ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Country </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($subjectExpertAddress['permanentAddress']['country_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">State </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($subjectExpertAddress['permanentAddress']['state_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">District </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($subjectExpertAddress['permanentAddress']['district_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Pincode </span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['permanentAddress']['pincode']; ?></span>
        </li>
        

    </ul>
<?php endif; ?>
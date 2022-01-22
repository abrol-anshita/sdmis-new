<?php 
$subjectExpertAddress = \common\models\SubjectExpertAddress::getSubjectExpertAddress($model->id);
?>
<?php if(!empty($subjectExpertAddress) && !empty($subjectExpertAddress['correspondenceAddress'])): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10">
        <span class="text">Correspondence Address Details </span>
        <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
    </div> 
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">House / Flat No</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['correspondenceAddress']['address1']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Street / Village</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['correspondenceAddress']['address2']?> <?=(!empty($studentAddress['correspondenceAddress']['address2'])) ? ','.$studentAddress['correspondenceAddress']['address2'] : '' ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Village/Ward No/Landmark</span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['correspondenceAddress']['address3']?> <?=(!empty($studentAddress['correspondenceAddress']['address3'])) ? ','.$studentAddress['correspondenceAddress']['address3'] : '' ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Country </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($subjectExpertAddress['correspondenceAddress']['country_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">State </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($subjectExpertAddress['correspondenceAddress']['state_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">District </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($subjectExpertAddress['correspondenceAddress']['district_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Pincode </span>
            <span class="is__review-section__list--detail"><?= $subjectExpertAddress['correspondenceAddress']['pincode']; ?></span>
        </li>
        

    </ul>
<?php endif; ?>
<?php 
$studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
?>
<?php if(!empty($studentAddress) && !empty($studentAddress['correspondenceAddress'])): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10"><span class="text">Correspondence Address Details </span></div> 
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">House/Door/Flat No.</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['house_number']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Street/Village/Ward No</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['street']; ?> <?= (!empty($studentAddress['correspondenceAddress']['village'])) ? ','.$studentAddress['correspondenceAddress']['village'] : '' ?></span>
        </li>
         <li>
            <span class="is__review-section__list--field">State </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($studentAddress['correspondenceAddress']['state_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">District </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($studentAddress['correspondenceAddress']['district_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Pincode </span>
            <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['pincode']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Telephone</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['std_code'].' '.$studentAddress['correspondenceAddress']['telephone'] ?></span>
        </li>
        <?php if (!empty($model->nearest_post_office)) :
            $postOfficeDetail = json_decode($model->nearest_post_office, true);
            if (is_array($postOfficeDetail) && isset($postOfficeDetail['Name'])):
        ?>
            <li class="single">
                <span class="is__review-section__list--field">Nearest Post Office</span>
                <span class="is__review-section__list--detail"><?=$postOfficeDetail['Name']?>, <?=$postOfficeDetail['BranchType']?> </span>
            </li>
        <?php endif; ?>
        <?php endif; ?>
    </ul>
<?php endif; ?>
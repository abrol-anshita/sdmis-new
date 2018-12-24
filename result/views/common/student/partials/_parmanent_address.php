<?php 
$studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
?>
<?php if(!empty($studentAddress) && !empty($studentAddress['permanentAddress'])): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10"><span class="text">Permanent Address Details </span></div> 
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">House/Door/Flat No.</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['house_number']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Street/Village/Ward No</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['street']?> <?=(!empty($studentAddress['permanentAddress']['village'])) ? ','.$studentAddress['permanentAddress']['village'] : '' ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">State </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($studentAddress['permanentAddress']['state_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">District </span>
            <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($studentAddress['permanentAddress']['district_code']) ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Pincode </span>
            <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['pincode']; ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Telephone</span>
            <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['std_code'].' '.$studentAddress['permanentAddress']['telephone'] ?></span>
        </li>

    </ul>
<?php endif; ?>
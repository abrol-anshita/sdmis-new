<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Correspondence Address Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">House/Door/Flat No.</span>
        <span class="is__review-section__list--detail"><?= $model->cros_house_number ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Street/Village/Ward No</span>
        <span class="is__review-section__list--detail"><?= $model->cros_street.''.!empty($model->cros_village) ? ','.$model->cros_village : '' ?></span>
    </li>
    <?php /**
     <li>
        <span class="is__review-section__list--field">State </span>
        <span class="is__review-section__list--detail"><?= !empty($model->cros_state_code) ?  $model->crosStateCode->name : '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">District </span>
        <span class="is__review-section__list--detail"><?= !empty($model->cros_district_code) ? $model->crosDistrictCode->name : '' ?></span>
    </li>
     * 
     */?>
    <li>
        <span class="is__review-section__list--field">Pincode </span>
        <span class="is__review-section__list--detail"><?= $model->pincode ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Telephone</span>
        <span class="is__review-section__list--detail"><?= $model->cros_std_code.' '.$model->cros_telephone ?></span>
    </li>
    
</ul>
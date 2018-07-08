<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Correspondence Address Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">House/Door/Flat No.</span>
        <span class="is__review-section__list--detail"><?= $model->cros_house_number ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Street/Village/Ward No</span>
        <span class="is__review-section__list--detail"><?= $model->cros_street.''.$model->cros_village ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">State/UT/District/Pincode </span>
        <span class="is__review-section__list--detail"><?= $model->cros_pincode ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Telephone</span>
        <span class="is__review-section__list--detail"><?= $model->cros_std_code.' '.$model->cros_telephone ?></span>
    </li>
    
</ul>
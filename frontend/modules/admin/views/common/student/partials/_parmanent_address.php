<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Permanent Address Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">House/Door/Flat No.</span>
        <span class="is__review-section__list--detail"><?= $model->house_number ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Street/Village/Ward No</span>
        <span class="is__review-section__list--detail"><?= $model->street.''.(!empty($model->village)) ? ','.$model->village : '' ?></span>
    </li>
<!--    <li>
        <span class="is__review-section__list--field">Country </span>
        <span class="is__review-section__list--detail"><?= !empty($model->country_code) ?  $model->countryCode->name : '' ?></span>
    </li>-->
    <li>
        <span class="is__review-section__list--field">State </span>
        <span class="is__review-section__list--detail"><?= !empty($model->state_code) ?  $model->stateCode->name : '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">District </span>
        <span class="is__review-section__list--detail"><?= !empty($model->district_code) ? $model->districtCode->name : '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Pincode </span>
        <span class="is__review-section__list--detail"><?= $model->pincode ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Telephone</span>
        <span class="is__review-section__list--detail"><?= $model->std_code.' '.$model->telephone ?></span>
    </li>
    
</ul>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Permanent Address Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">House/Door/Flat No.</span>
        <span class="is__review-section__list--detail"><?= $model->house_number ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Street/Village/Ward No</span>
        <span class="is__review-section__list--detail"><?= $model->street.''.$model->village ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">State/UT/District/Pincode </span>
        <span class="is__review-section__list--detail"><?= $model->pincode ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Telephone</span>
        <span class="is__review-section__list--detail"><?= $model->std_code.' '.$model->telephone ?></span>
    </li>
    
</ul>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Other Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">Social Category/Caste </span>
        <span class="is__review-section__list--detail"><?= $model->social_class_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Type Of Disability (if any)</span>
        <span class="is__review-section__list--detail"><?= $model->disability_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Ex-Serviceman</span>
        <span class="is__review-section__list--detail"><?= $model->is_exserviceman ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Orphan</span>
        <span class="is__review-section__list--detail"><?= $model->orphan_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Guardian's/Institution's Name</span>
        <span class="is__review-section__list--detail"><?= $model->guardian_name ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Medium of Study</span>
        <span class="is__review-section__list--detail"><?= $model->father_name ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Your Previous Qualification</span>
        <span class="is__review-section__list--detail"><?= $model->mother_name ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Date of Birth</span>
        <span class="is__review-section__list--detail"><?= $model->date_of_birth ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Part Admission Or Dual Enrollment:</span>
        <span class="is__review-section__list--detail"><?= ucfirst($model->gender) ?></span>
    </li>
</ul>
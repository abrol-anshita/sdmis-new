<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Student Details </span></div> 
 <ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">Enrollment No</span>
        <span class="is__review-section__list--detail"><?= $model->student->enrollment_no ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Reference No</span>
        <span class="is__review-section__list--detail"><?= $model->student->reference_no ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Name Of Candidate</span>
        <span class="is__review-section__list--detail"><?= $model->student->name ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Academic year</span>
        <span class="is__review-section__list--detail"><?= $model->student->academic_year_code ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Course</span>
        <span class="is__review-section__list--detail"><?= $model->student->courseCode->name ?></span>
    </li>
     <li>
        <span class="is__review-section__list--field">Block</span>
        <span class="is__review-section__list--detail"><?= $model->student->blockCode->name ?></span>
    </li>
    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
        <li>
            <span class="is__review-section__list--field">Email</span>
            <span class="is__review-section__list--detail">
                <?= \components\Helper::emailMasking($model->student->email); ?>
            </span>
        </li>
    <?php else: ?>
        <li>
            <span class="is__review-section__list--field">Email</span>
            <span class="is__review-section__list--detail">
                <?php
                if (!empty($model->student->email)) {
                    $emailArr = explode('@', $model->student->email);
                    $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                    echo $maskData . '@' . $emailArr[1];
                }
                ?>
            </span>
        </li>
    <?php endif; ?>

    <?php //if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
        <li>
            <span class="is__review-section__list--field">Mobile</span>
            <span class="is__review-section__list--detail"><?= $model->student->mobile_no ?></span>
        </li>
    <?php //else: ?>
<!--        <li>
            <span class="is__review-section__list--field">Mobile</span>
            <span class="is__review-section__list--detail"><?//= \components\Helper::mask($model->student->mobile_no, 0, 7) ?></span>
        </li>-->
    <?php //endif; ?>
</ul>
<div class="is__review-section has-margin-top-20">
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10"><span class="text">Result</span>
    </div> 
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">Enrollment No</span>
            <span class="is__review-section__list--detail"><?= $result['enrollment_no'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Name</span>
            <span class="is__review-section__list--detail"><?= $result['student_name'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Father Name</span>
            <span class="is__review-section__list--detail"><?= $result['father_name'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Mother Name</span>
            <span class="is__review-section__list--detail"><?= $result['mother_name'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Guardian Name</span>
            <span class="is__review-section__list--detail"><?= $result['guardian_name'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Final Result</span>
            <span class="is__review-section__list--detail"><?= \result\models\Result::getFinalResult($result['final_result']) ?></span>
        </li>
    </ul>
    <?= $this->render('_result-subject', ['result' => $result]) ?>
</div>
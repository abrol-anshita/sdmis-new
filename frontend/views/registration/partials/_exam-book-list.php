<?php
use yii\helpers\Url;
?>
<?php foreach ($studentSubject as $subjectCode => $subjectName): ?>
    <div class="is__review-section--title mt-4"><span class="text">Exam Center: </span> 
        <a class="icon" title="Book this subject" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' =>  $subjectCode]) ?>">Book Subject</a>
    </div>
    <ul class="is__review-section__list">  
        <li class="third">
            <span class="is__review-section__list--field">Subject</span>
            <span class="is__review-section__list--detail"><?= array_key_exists($subjectCode, $studentSubjectsResult) ? $subjectName.' (Passed)' : $subjectName ?></span>
        </li>
        <li class="third">
            <span class="is__review-section__list--field">Proposed Date</span>
            <span class="is__review-section__list--detail">Not-Confirmed</span>
        </li>
        <li class="third">
            <span class="is__review-section__list--field">Confirmed Date</span>
            <span class="is__review-section__list--detail">Not-Confirmed</span>
        </li>
    </ul>
<?php endforeach; ?>
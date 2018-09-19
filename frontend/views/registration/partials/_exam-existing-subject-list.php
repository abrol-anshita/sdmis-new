<?php
use yii\helpers\Url;
?>
<?php foreach ($existingSubject as $subjectCode => $subjectName): ?>
    <div class="is__review-section--title"><span class="text">Exam Center: </span> 
        <a class="icon" title="Book this subject" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' =>  $subjectCode]) ?>">Book Subject</a>
    </div>
    <ul class="is__review-section__list">  
        <li class="third">
            <span class="is__review-section__list--field">Subject</span>
            <span class="is__review-section__list--detail"><?= $subjectName ?></span>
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
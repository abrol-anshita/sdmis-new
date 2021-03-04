<?php
use yii\helpers\Url;
?>
<?php 
$rebook = [];
foreach ($studentExamCentes as $examCenter): ?>
    <div class="is__review-section--title mt-4"><span class="text">Exam Center: <?= $examCenter['name'] ?></span> 
        
        <?php
            $rebookFlag = TRUE;
            foreach ($studentExamCentes as $checkRebook){
                if($examCenter['subject_code'] == $checkRebook['subject_code'] && strtotime($checkRebook['proposed_date']) > strtotime($examCenter['proposed_date'])) {
                    $rebookFlag = FALSE;
                }
            }
        ?>
        <?php if(empty($examCenter['confirm_date']) || ($rebookFlag && strtotime($examCenter['confirm_date']) < strtotime(date('Y-m-d')))): ?>
            <a class="icon" title="<?= (!empty($examCenter['confirm_date'])) ? 'Re-Book this subject' : 'Confirm Date' ?>" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' => $examCenter['subject_code']]) ?>"><?= (!empty($examCenter['confirm_date'])) ? 'Re-Book Subject' : 'Confirm Date' ?></a>
        <?php endif; 
        
            $rebookText = (in_array($examCenter['subject_code'], $rebook)) ? ' (Re-appear)' : '';

            if((!empty($examCenter['confirm_date']))) {
                $rebook[$examCenter['subject_code']] = $examCenter['subject_code'];
            }
        ?>
    </div>
    <ul class="is__review-section__list">  
        <li class="third">
            <span class="is__review-section__list--field">Subject</span>
            <span class="is__review-section__list--detail"><?= array_key_exists($examCenter['subject_code'], $studentSubjectsResult) ? $examCenter['subject_code'] . '-'. $examCenter['subjectName'].' (Passed)' : $examCenter['subject_code'] . ' - ' . $examCenter['subjectName'] ?></span>
        </li>
        <li class="third">
            <span class="is__review-section__list--field">Proposed Date</span>
            <span class="is__review-section__list--detail"><?= date('d-M-Y', strtotime($examCenter['proposed_date'])) ?></span>
        </li>
        <li class="third">
            <span class="is__review-section__list--field">Confirmed Date</span>
            <span class="is__review-section__list--detail"><?= (!empty($examCenter['confirm_date'])) ?  date('d-M-Y', strtotime($examCenter['confirm_date'])).$rebookText : 'Not-Confirmed' ?></span>
        </li>
    </ul>
<?php endforeach; ?>
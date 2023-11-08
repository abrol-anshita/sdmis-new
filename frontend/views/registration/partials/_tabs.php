<?php
use common\models\Student;
use common\models\Stream;

$isExistingLearner = !Yii::$app->student->isGuest && Yii::$app->student->identity->existing_learner == Student::IS_EXISTING_LEARNER_YES ? true : false;
?>
<div class="is__steps">
    <ul>
        <?php if (Yii::$app->student->isGuest) { ?>
            <li class="<?= !empty($filled_state) ? 'completed' : 'selected' ?>">
                <a>
                    <span class="is__steps--icon"><i class="fa fa-map-marker"></i></span>
                    <span class="is__steps--title">Choose State/UT</span>
                    <span class="is__steps--abbr">CS</span>
                </a>
            </li>
        <?php } ?>
        <?php
        $basicClass = '';
        if (!empty($basicDetail)) {
            $basicClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 1) {
            $basicClass = 'completed';
        }
        ?>
        <li class="<?= $basicClass; ?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-files-o"></i></span>
                <span class="is__steps--title">Basic Details</span>
                <span class="is__steps--abbr">BD</span>
            </a>
        </li>
        <?php
        $optionalClass = '';
        if (!empty($optionalDetail)) {
            $optionalClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 2) {
            $optionalClass = 'completed';
        }
        ?>
        <?php 
        if((!Yii::$app->student->isGuest) && (Yii::$app->student->identity->is_special_category == Student::AGNIVEER_ID_NAVY || 
            Yii::$app->student->identity->is_special_category == Student::AGNIVEER_ID_AIRFORCE ||
                Yii::$app->student->identity->is_special_category == Student::AGNIVEER_ID_ARMY)): ?>
        <li class="<?= $optionalClass; ?> <?= $isExistingLearner == true ? 'd-none' : ''?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                <span class="is__steps--title">Optional Details</span>
                <span class="is__steps--abbr">OD</span>
            </a>
        </li>
        <?php 
            endif; 
            ?>
        <?php 
        if(Yii::$app->student->isGuest): ?>
        <li class="<?= $optionalClass; ?> <?= $isExistingLearner == true ? 'd-none' : ''?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                <span class="is__steps--title">Optional Details</span>
                <span class="is__steps--abbr">OD</span>
            </a>
        </li>
        <?php 
            endif; 
            ?>
        <?php
        $subjectClass = '';
        if (!empty($subject)) {
            $subjectClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 3) {
            $subjectClass = 'completed';
        }
        ?>
        <li class="<?= $subjectClass; ?><?= $isExistingLearner == true ? 'd-none' : ''?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-book"></i></span>
                <span class="is__steps--title">Subjects</span>
                <span class="is__steps--abbr">SUB</span>
            </a>
        </li>
        <?php if(!Yii::$app->student->isGuest && Yii::$app->student->identity->stream_code < 3) {?>
            <?php
                $studyCenterClass = '';
                if (!empty($studyCenter)) {
                    $studyCenterClass = 'selected';
                } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 4) {
                    $studyCenterClass = 'completed';
                }
            ?>
            <li class="<?= $studyCenterClass; ?> <?= $isExistingLearner == true ? 'd-none' : ''?>">
                <a>
                    <span class="is__steps--icon"><i class="fa fa-bank"></i></span>
                    <span class="is__steps--title">Study Centers</span>
                    <span class="is__steps--abbr">SC</span>
                </a>
            </li>
        <?php } ?>
        <?php if(!Yii::$app->student->isGuest && in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) { ?>
            <?php
                $examClass = '';
                if (!empty($examCenter)) {
                    $examClass = 'selected';
                } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 4) {
                    $examClass = 'completed';
                }
            ?>
            <li class="<?= $examClass; ?>">
                <a>
                    <span class="is__steps--icon"><i class="fa fa-bank"></i></span>
                    <span class="is__steps--title">Exam Centers</span>
                    <span class="is__steps--abbr">EC</span>
                </a>
            </li>
        <?php } ?>
        <?php
        $docClass = '';
        if (!empty($doc)) {
            $docClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 5) {
            $docClass = 'completed';
        }
        ?>
        <li class="<?= $docClass; ?> <?= $isExistingLearner == true ? 'd-none' : ''?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-file"></i></span>
                <span class="is__steps--title">Document Upload</span>
                <span class="is__steps--abbr">DU</span>
            </a>
        </li>
        <?php
        $reviewClass = '';
        if (!empty($review)) {
            $reviewClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 5) {
            $reviewClass = 'completed';
        }
        ?>
        <li class="<?= $reviewClass; ?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-eye"></i></span>
                <span class="is__steps--title">Review</span>
                <span class="is__steps--abbr">RV</span>
            </a>
        </li>
    </ul>
</div>

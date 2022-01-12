<?php
use common\models\Student;
use common\models\Stream;

$isGuestUser = !Yii::$app->user->isGuest ? true : false;
?>
<div class="is__steps">
    <ul>        
        <?php
        $basicClass = '';
        if (!empty($basicDetail)) {
            $basicClass = 'selected';
        } elseif (!Yii::$app->user->isGuest) {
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
        $otherDetailClass = '';
        if (!empty($otherDetail)) {
            $otherDetailClass = 'selected';
        } elseif (!Yii::$app->user->isGuest) {
            $otherDetailClass = 'completed';
        }
        ?>
        <li class="<?= $otherDetailClass; ?> <?= $isGuestUser == true ? 'd-none' : ''?>">
            <a>
                <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                <span class="is__steps--title">Qualification/Employment</span>
                <span class="is__steps--abbr">OD</span>
            </a>
        </li>       

        <?php
        $docClass = '';
        if (!empty($doc)) {
            $docClass = 'selected';
        } elseif (!Yii::$app->student->isGuest && Yii::$app->student->identity->form_step >= 5) {
            $docClass = 'completed';
        }
        ?>
        <li class="<?= $docClass; ?> <?= $isGuestUser == true ? 'd-none' : ''?>">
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

<?php

use yii\helpers\Url;
use yii\helpers\Html;
use common\models\Stream;
use common\models\Block;
use common\models\AcademicYear;
use common\models\StudentExamSubject;
use common\models\Student;
?>

<nav class="navigation__wrapper mt-up-20">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12 p-0">
                <div class="navigation__wrapper-main">
                    <div class="navigation__wrapper-menu">
                        <div class="navigation__wrapper-menu-icon">Menu <i class="fa fa-bars"></i></div>
                            <ul class="menu-section">
                                <li><a href="<?= Url::toRoute(['/modules/ijos/ijos']) ?>">Home</a></li>
                                <li  class="dropdown"><a href="javascript:;">About the Journal</a>
                                        <ul class="sub-menu"> 
                                           <li>
                                                <a href="<?= Url::toRoute(['/modules/ijos/about-journal']) ?>">About Us</a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute(['/modules/ijos/frequency-of-publications']) ?>">Frequency of Publication</a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute(['/modules/ijos/format-of-publications']) ?>">Format of Publication</a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute(['/modules/ijos/policy']) ?>">Policy</a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute(['/modules/ijos/publishing-ethics']) ?>">Publishing Ethics </a>
                                            </li>
                                        </ul>
                                </li>
                                <li><a href="<?= Url::toRoute(['/modules/ijos/editorial-board']) ?>">Editorial Board</a></li>
                                <li><a href="<?= Url::toRoute(['/modules/ijos/guidelines-authors']) ?>">Authors’ Guidelines</a></li>
                                <!-- <li><a href="</?= Url::toRoute(['/modules/ijos/issues']) ?>">Issues</a></li> -->
                                <li><a href="<?= Url::toRoute(['/modules/ijos/announcement']) ?>">Announcement</a></li>
                                <li><a href="<?= Url::toRoute(['/modules/ijos/contact']) ?>">Contact</a></li>
                            </ul>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</nav>

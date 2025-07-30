<?php

use yii\helpers\Url;
use yii\helpers\Html;
use common\models\Stream;
use common\models\Block;
use common\models\AcademicYear;
use common\models\StudentExamSubject;
use common\models\Student;

$this->registerJs('RegistrationController.createUpdate();');
?>

<nav class="navigation__wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12 p-0">
                <div class="navigation__wrapper-main">
                    <div class="navigation__wrapper-menu">
                        <div class="navigation__wrapper-menu-icon">Menu <i class="fa fa-bars"></i></div>
                        <ul class="menu-section">
                        <?php if (Yii::$app->student->isGuest): ?>
                                <li class="dropdown">
                                    <a href="javascript:;">Admission</a>
                                    <ul class="sub-menu"> 
                                           <li class="dropdown">
                                        <a href="javascript:;">Academic Prospectus</a>
                                        <ul class="sub-sub-menu"> 
                                             <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/Academic_Prospectus_2025-26.pdf" target="_blank"> 
                                                    2025-26
                                                </a> 
                                            </li>
                                             <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/Academic_Prospectus_2025-26-overseas.pdf" target="_blank"> 
                                                    2025-26 Overseas
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2024Website.pdf" target="_blank"> 
                                                    2024-25
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/Acad_Prospectus_2023-24_17Nov2023.pdf" target="_blank"> 
                                                    2023-24
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/Academic_Prospectus_2021_22.pdf" target="_blank"> 
                                                    2021-22
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/Academic_Prospectus_2020_21.pdf" target="_blank"> 
                                                    2020-21
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2019_2020.pdf" target="_blank"> 
                                                    2019-20
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2018_2019.pdf" target="_blank"> 
                                                    2018-19
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2017_2018.pdf" target="_blank"> 
                                                    2017-18
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2016_2017.pdf" target="_blank"> 
                                                    2016-17
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus/AcademicProspectus-2015_2016.pdf" target="_blank"> 
                                                    2015-16
                                                </a> 
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="dropdown">
                                            <a href="javascript:;"> 
                                                Process Flow
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li class="dropdown">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/process-flow/ProcessFlowDetailed_SecSrSec_Stream1and2_June2023.pdf"> 
                                                        Registration Process Stream 1 & 2
                                                    </a>
                                                </li>
                                                <li class="dropdown">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/process-flow/ProcessFlowDetailed_On-Demand_Stream3and4_June2023.pdf"> 
                                                        Registration for On-Demand Examination
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                Academic
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <?php $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE); ?>
                                                <?php $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE); ?>
    <?php $blockName = !empty($blockCode) ? Block::getNameByCode($blockCode) : ''; ?>
                                                <li>
                                                    <a href="<?=  Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode]) ?>"> 
                                                        Stream 1 (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li>
                                                <!--                                                 <li>
                                                                                                    <a href="<?= $blockCode == Block::BLOCK_1CODE ? Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode]) : 'javascript:;' ?>"> 
                                                                                                        Stream 1 ( Block 1 <?= $blockCode == Block::BLOCK_1CODE ? 'Open' : 'Closed'; ?> ) 
                                                                                                    </a>
                                                                                                </li>-->
                                                <!--                                                <li>
                                                                                                    <a href="<?= $blockCode == Block::BLOCK_2CODE ? Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode]) : 'javascript:;' ?>"> 
                                                                                                        Stream 1 ( Block 2 <?= $blockCode == Block::BLOCK_2CODE ? 'Open' : 'Closed'; ?> ) 
                                                                                                    </a>
                                                                                                </li>-->

                                                <?php $blockCode2 = Block::getActiveBlock(Stream::STREAM_2CODE); ?>
    <?php $blockName2 = !empty($blockCode) ? Block::getNameByCode($blockCode2) : ''; ?>
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_2CODE, 'block_code' => $blockCode2]) ?>"> 
                                                        Stream 2 (<?= !empty($blockCode2) ? 'Open' : 'Closed' ?>) 
                                                    </a>
                                                </li> 
                                                <li>
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank">
                                                        Procedure of Admission
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                On-Demand
                                            </a>
                                            <ul class="sub-sub-menu">
    <?php $odeblockCode = Block::getActiveBlock(Stream::STREAM_3CODE); ?>
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_3CODE, 'block_code' => $odeblockCode]) ?>"> 
                                                        July 2025 to Sept 2025
                                                    </a>
                                                </li> 
                                                <li>
                                                    <a href="<?= Url::toRoute(['/registration/exam-center-seats']) ?>"> 
                                                        Seat Availability (On-demand)
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/on-demand/ProcessFlow_On-Demand_2018.pdf" target="_blank">
                                                        Procedure of Admission
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                       
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                NEPIA Project
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_NEPIA]) ?>"> 
                                                        Army Personnel - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                JAIL
                                            </a>
                                            <ul class="sub-sub-menu">
                                                                                              <li>
                                                                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_JAIL]) ?>"> 
                                                                                                        Jail Inmates - (Apr. 2020)
                                                                                                    </a>
                                                                                                </li> 
                                                <li>
                                                    <a href="#JailInmatesModal" data-toggle="modal"> 
                                                        Jail Inmates - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                                <li>
                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_JAIL]) ?>"> 
                                                        Register Inmates (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                ITI Learners
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_ITI]) ?>"> 
                                                        ITI - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                SPQEM
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_SPQEM]) ?>"> 
                                                        SPQEM - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
    <?php $obeBlockCode = \common\models\Block::getActiveBlock(Stream::STREAM_5CODE); ?>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                OBE Registrations
                                            </a>
                                            <ul class="sub-sub-menu">
                                                    <li>
                                                    <a href="<?= Url::toRoute(['modules/obe-registration/obe']) ?>"> 
                                                       OBE 
                                                    </a>
                                                </li> 
                                                <li>
                                                    <a href="<?= Url::toRoute(['modules/obe-registration/index', 'stream_code' => Stream::STREAM_5CODE, 'block_code' => $obeBlockCode]) ?>"> 
                                                        Apply for OBE Registration <?= $academicYearCode; ?> - <?= $academicYearCode + 1; ?>
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?= Url::toRoute(['/home/check-student']) ?>"> 
                                               Find My Details (Students of 1990 - 2017) 
                                            </a>
                                                </li> 
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                ORMAS Project (Odisha)
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="</?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_ORMAS]) ?>"> 
                                                        ORMAS - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
                                        <!-- <li class="dropdown">
                                            <a href="javascript:;"> 
                                                SSSLSG Project (Sri Sathya Sai Loka Seva Gurukulam)
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="</?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode]) ?>"> 
                                                        Sec/Sr.Sec  - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                                 <li>
                                                    <a href="</?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode]) ?>"> 
                                                        OBE  - (</?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> </?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                OoSC Project (School Children)
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_OOSC]) ?>"> 
                                                        Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                                 <li>
                                                    <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_OOSC]) ?>"> 
                                                        OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li> -->
                                      
                                    </ul>
                                </li>

<!--                              <li class="dropdown">
                                            <a href="javascript:;"> 
                                                Projects
                                            </a>
                                            <ul class="sub-menu">  -->
                                    <li class="dropdown">
                                        <a href="javascript:;"> 
                                            Projects
                                        </a>
                                            <ul class="sub-menu">
   
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                    NEPIA Project
                                                    </a>
                                                    <ul class="sub-sub-menu">
                                                         <?php $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE); ?>
                                                            <?php $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE); ?>
                                                            <?php $blockName = !empty($blockCode) ? Block::getNameByCode($blockCode) : ''; ?>
                                                        <li>
                                                            <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_NEPIA]) ?>"> 
                                                                Army Personnel - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li> 
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                    ITI Learners
                                                    </a>
                                                    <ul class="sub-sub-menu">
                                                        <li>
                                                            <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_ITI]) ?>"> 
                                                                ITI - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li> 
                                                <li>
                                                    <a href="<?= Url::toRoute(['/home/jail']); ?>" target="_blank"> 
                                                    JAIL
                                                    </a>
                                                   
                                                </li>
<!--                                               <li>
                                                    <a href="<?php // Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_SPQEM]) ?>"> 
                                                        SPQEM - (<?php // !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?php // $academicYearCode + 1; ?>)
                                                    </a>
                                                </li> -->
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                    ORMAS Project (Odisha)
                                                    </a>
                                                    <ul class="sub-sub-menu">
                                                        <li>
                                                            <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_ORMAS]) ?>"> 
                                                                ORMAS - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li>
                                                <?php $obeBlockCode = \common\models\Block::getActiveBlock(Stream::STREAM_5CODE); ?>
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        SSSLSG Project (Sri Sathya Sai Loka Seva Gurukulam)
                                                    </a>
                                                    <ul class="sub-sub-menu">
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_SSSLSG]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_SSSLSG]) ?>"> 
                                                                OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li>
                                                
                                                 <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        CCI - WB

                                                    </a>
                                                    <ul class="sub-sub-sub-menu">
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_CORRECTION_HOME]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_CORRECTION_HOME]) ?>"> 
                                                                OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="http://ggt.nios.ac.in"> 
                                                        GGT  
                                                    </a>
                                                </li>
                                                 <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        Jamiat Ulama-i-Hind Project
                                                    </a>
                                                    <ul class="sub-sub-menu">
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA]) ?>"> 
                                                                OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                    </ul>
                                                </li>
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        OoSC
                                                    </a>
                                                    <ul class="sub-sub-menu">    
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/oosc/oosc']) ?>" > OoSC
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_OOSC]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_OOSC]) ?>"> 
                                                                OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        Tejaswini
                                                    </a>
                                                    <ul class="sub-sub-menu">                                                       
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password','block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_TEJASVINI]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li> 
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/modules/obe-registration/verify-password','block_code' => $obeBlockCode, 'special_category' => Student::SPECIAL_CATEGORY_TEJASVINI]) ?>"> 
                                                                OBE  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        Karnataka Gram Panchayat Project
                                                    </a>
                                                    <ul class="sub-sub-menu">                                                       
                                                        <li>
                                                            <a href="<?= Url::toRoute(['/registration/verify-password', 'block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_KARNATAKA_GRAM_PANCHAYAT_PROJECT]) ?>"> 
                                                                Sec/Sr.Sec  - (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                               <?php $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE); ?>
                                                <?php $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE); ?>
                                                <?php $blockName = !empty($blockCode) ? Block::getNameByCode($blockCode) : ''; ?>
                                                <li class="dropdown">
                                                    <a href="javascript:;"> 
                                                        Agniveer
                                                    </a>
                                                    <ul class="sub-sub-menu"> 
                                                <li>
                                                    <a href="<?=  Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY]) ?>"> 
                                                       Agniveer - Army (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?=  Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY]) ?>"> 
                                                       Agniveer - Navy (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?=  Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'special_category' => Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE]) ?>"> 
                                                       Agniveer - Airforce (<?= !empty($blockCode) && $blockCode == Block::BLOCK_1CODE ? 'APRIL' : 'OCT.' ?> <?= $academicYearCode + 1; ?>)
                                                    </a>
                                                 </li>
                                                    </ul> 
                                                </li>
                                               
                                            </ul>
                                        </li> 
                                <?php endif; ?>             
                            <li class="dropdown">
                                <a href="javascript:;">Exams &amp; Results</a>
                                <ul class="sub-menu">  
                                    <li class="dropdown">
                                        <a href="javascript:;"> 
                                            Examination
                                        </a>
                                        <ul class="sub-sub-menu"> 
                                            <!-- <li class="">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/DateSheet-2019(Aprtil-May)revised.pdf" target="_blank"> 
                                                    Date Sheet
                                                </a> 
                                            </li> -->
                                            <!--                                            <li class="">
                                                                                            <a href="#feeDetailDateProcess" data-toggle="modal"> 
                                                                                                Fee Details/Dates/Process
                                                                                            </a> 
                                                                                        </li> -->
                                            <?php if (Yii::$app->student->isGuest): ?>
                                                <li class="">
<!--                                                    <a href="javascript:;" class="js-exam-fee"> -->
                                                         <a href="/registration/exam" class="js-exam-fee1"> 
                                                        Pay Exam Fee - <?= \Yii::$app->params['public.exam.label'] ?> 
<!--                                                         Pay Exam Fee - Oct/Nov 2023 (RL Cases)-->
                                                    </a>
                                                </li>
                                                <li class="">
                                                    <a href="<?= Url::toRoute(['/registration/exam-fa']); ?>"> Submit Formative Assessment (FA) Fee</a>
                                                </li>
                                                <li>
                                                    <a href="<?= Url::toRoute(['/search/fa-hall-ticket']) ?>" target="_blank">
                                                    Download Formative Assessment Hall Ticket
                                                    </a>
                                                </li> 
                                                <li class="">
                                                    <a href="<?= Url::toRoute(['/registration/exam-fee-receipt']); ?>"> 
                                                        Download Exam Fee Receipt
                                                    </a> 
                                                </li>
                                                <li class="">
                                                    <a href="<?= Url::toRoute(['/registration/exam-fee-receipt?fa=1']); ?>"> 
                                                        Download FA Exam Fee Receipt
                                                    </a> 
                                                </li>
                                               <li>
                                                    <a href="<?= Url::toRoute(['/search']) ?>" target="_blank">
                                                    Hall Ticket <?= \Yii::$app->params['public.exam.hallticketlabel'] ?> 
                                                    </a>
                                                </li>  
                                                <!-- <li>
                                                    <a href="</?= Url::toRoute(['/search']) ?>" target="_blank">
                                                    Theory Hall Ticket (Public Exam - April/May 2023)
                                                    </a>
                                                </li>  -->
                                            <?php endif; ?>
                                            <?php if (!Yii::$app->student->isGuest && StudentExamSubject::hasPaymentAccess(Yii::$app->student->identity->id)): ?>
                                                <li class="">
                                                    <!--    <a href="<?php echo Url::toRoute(['/home/pay-exam-fee', 'guid' => Yii::$app->student->identity->guid]) ?>"> 
                                                        Pay Exam Fee <?= \Yii::$app->params['public.exam.label'] ?> (closed)
                                                    </a> -->
                                                </li>
                                                <li class="">
                                                    <a href="<?php echo Url::toRoute(['/home/payment-history']) ?>"> 
                                                        Download Receipt
                                                    </a> 
                                                </li>
                                        <?php endif; ?>
                                        </ul>
                                    </li>
                                    <li class="dropdown">
                                        <a href="javascript:;"> 
                                            Result
                                        </a>
                                        <ul class="sub-sub-menu"> 
                                            <li class="">
                                                <a href="https://results.nios.ac.in/" target="_blank"> 
                                                    Check Result (April /May - 2024)
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="https://results.nios.ac.in/home/on-demand?type=2" target="_blank"> 
                                                    Previous Result
                                                </a> 
                                            </li>
                                            
                                             <li class="">
                                                <a href="<?= \Yii::$app->params['examPortalDomain'] ?>/auth/view-student-formative-assessment" target="_blank"> 
                                                   View Assessment
                                                </a> 
                                            </li>
                                            <?php if (Yii::$app->student->isGuest): ?>
<!--                                             <li class="">
                                                    <a href="<?= Url::toRoute(['/registration/recheck-reval']); ?>"> 
                                                        Recheck/Re-evaluation (On Demand Only)
                                                    </a> 
                                                </li>
                                             <li class="">
                                                <a href="<?= Url::toRoute(['/registration/public-exam-recheck-reval']); ?>"> 
                                                    Recheck/Re-evaluation (Public Exam Oct-Nov 2019)
                                                </a> 
                                            </li> -->

<?php endif; ?>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="https://nios.ac.in/student-information-section/question-paper-of-previous-year-examination-academic.aspx" target="_blank"> Previous Year Question Papers</a> 
                                    </li>
                                </ul>
                            </li>  
                            <li class="dropdown">
                                <a href="javascript:;"> Student Section</a>
                                <ul class="sub-menu"> 
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/registration/existing-eservice-registration']); ?>" target="_blank"> 
                                            Old Student Registration
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/check-eservice-status']); ?>">Check E-Service Status</a> 
                                    </li> 
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/registration/tma']); ?>"> 
                                            TMA Late Fee Submission
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/registration/tma-receipt']); ?>"> 
                                            TMA Fee Receipt
                                        </a> 
                                    </li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:;">Study Centres</a>
                                <ul class="sub-menu"> 
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/registration/locate-study-center']); ?>" target="_blank"> 
                                            Search 
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="https://sdmisadmin.nios.ac.in/auth/non-functional?type=1">Pay Renewal Fee</a> 
                                    </li> 
                                    <li class="">
                                        <a href="https://sdmisadmin.nios.ac.in/auth/non-functional?type=2">Paid Renewal Fee</a> 
                                    </li>
                                </ul>
                            </li>
                           
                            <li class="dropdown">
                                <a href="javascript:;">Important Links</a>
                                <ul class="sub-menu">  
                                    <li class="">
                                        <a href="https://nios.ac.in/contact-us/list-of-nios-official-portals.aspx" target="_blank"> 
                                            List of official web portals of NIOS
                                        </a> 
                                    </li>
                                     <li>
                                <a href="<?= Url::toRoute(['/registration/home-notifications']); ?>">Notifications</a>
                                <!-- <ul class="sub-menu">  -->
                                    <!-- <li class="">
                                        <a href="</?= Url::toRoute(['/home/headquarter']); ?>" target="_blank"> 
                                            Headquarter
                                        </a> 
                                    </li> -->
                                    <!-- <li class="">
                                        <a href="</?= Url::toRoute(['/home/regional-center']); ?>">Regional Centres</a> 
                                    </li>  -->
                                    <!--<li class="dropdown">
                                        <a href="javascript:;">Study Centres</a>
                                        <ul class="sub-sub-menu"> 
                                            <li class="">
                                                <a href="javascript:;" target="_blank"> 
                                                    Search
                                                </a> 
                                            </li>
                                        </ul>
                                    </li>-->
                                    <!-- <li class="">
                                        <a href="</?= Url::toRoute(['/home/query-related']); ?>" target="_blank"> 
                                            For Books / Study Material
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="Javascript:;"> 
                                            Learner Support Centre
                                        </a> 
                                    </li> -->
                                <!-- </ul> -->
                            </li>
                            
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/digital-library']); ?>" target="_blank"> 
                                            Digital Library
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/video-gallery']); ?>" target="_blank"> 
                                            Course Video Gallery
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/lab-practical']); ?>" target="_blank"> 
                                            Lab Practicals
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/fees']); ?>" target="_blank"> 
                                            Fee Related Queries
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="Javascript:;"> 
                                            Student Support Services
                                        </a> 
                                    </li> 
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/technical-support']); ?>" target="_blank"> 
                                            Technical Support
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/faqs']); ?>" target="_blank"> 
                                            FAQ's
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/headquarter']); ?>" target="_blank"> 
                                            Headquarter
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/regional-center']); ?>">Regional Centres</a> 
                                    </li> 
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/home/query-related']); ?>" target="_blank"> 
                                            For Books / Study Material
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="Javascript:;"> Learner Support Centre</a> 
                                    </li>
                                </ul>
                            </li>
                            <!-- <li class="">
                                <a href="<?= Url::toRoute(['/subject-expert/basic-details']); ?>">Subject Expert Registration</a>
                            </li> -->
                            <li class="dropdown">
                                <a href="javascript:;">Reports</a>
                                <ul class="sub-menu"> 
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/rc-wise-report" target="_blank"> 
                                            Admission Status
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/subject-wise-medium-wise-admissions-report" target="_blank"> 
                                            Subject And Medium Wise Admission Report
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/pcp-batch" target="_blank"> 
                                            PCP Schedule
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/rc-wise-examination-report" target="_blank"> 
                                            Examination Status
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/eservice-report" target="_blank" > 
                                            E-Services Status
                                        </a> 
                                    </li> 
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/study-centre-list" target="_blank" > 
                                            Study Centre Counter List
                                        </a> 
                                    </li>
                                    <!-- <li class="">
                                        <a href="</?= \Yii::$app->params['adminDomain'] ?>/auth/sc-wise-dril-down-report" target="_blank" > 
                                            AI Wise Students
                                        </a> 
                                    </li> -->
                                    <li class="">

                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/obe-centres-uploaded-datesheet-report" target="_blank" > 
                                            List For OBE Study Centres Datesheet Uploaded 

                                        </a> 
                                    </li>
                                    <!-- <li class="">
                                        <a href="</?= \Yii::$app->params['adminDomain'] ?>/auth/ai-uploaded-pcp-schedule-rc-wise-report" target="_blank" > 
                                            Study Centres Uploaded PCP Schedule
                                        </a> 
                                    </li> -->
                                    <li class="">

                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/rcwise-seats-allocated-and-utilized-report" target="_blank" > 
                                            RC Wise Seats Allocated and Utilized 

                                        </a> 
                                    </li>
<!--                                    <li class="">
                                        <a href="https://sdmisadmin.nios.ac.in/auth/rc-wise-tma-report" target="_blank" > 
                                            TMA Submission Report
                                        </a> 
                                    </li>-->
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/tma-allocation-and-evaluation-status-report" target="_blank" > 
                                            TMA Allocation & Evaluation Status Report
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/subject-wise-number-of-students-report" target="_blank" > 
                                            Subject Wise Number Of Students Report
                                        </a> 
                                    </li>
<!--                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/subject-expert-wise-and-subject-wise-number-of-tma-allocated-and-evaluated" target="_blank" > 
                                            Subject Expert And Subject Wise TMA Allocation And Evaluation Report
                                        </a> 
                                    </li>-->
                                    <li class="">
                                        <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/subject-expert-evaluated-tma-of-other-ai" target="_blank" > 
                                            Subject Expert Evaluated TMA For Other AI Report
                                        </a> 
                                    </li>
                                    <li class="dropdown">
                                        <a href="javascript:void(0)"> 
                                            Statistical Reports
                                        </a>
                                        <ul class="sub-sub-menu"> 
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/age-wise-students" target="_blank"> 
                                                    Enrollment by Age
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/social-category-wise-students" target="_blank"> 
                                                    Enrollment by Social Category
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="<?= \Yii::$app->params['adminDomain'] ?>/auth/disability-wise-students" target="_blank"> 
                                                    Enrollment by Disability
                                                </a> 
                                            </li>
                                        </ul>                                     
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="modal" id="JailInmatesModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">  
            <div class="modal-header">
                <h4 class="modal-title">Jail Inmates - (Oct. 2019)</h4>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>

            <div class="modal-body">
                <p>No Barriers in Education of Jail Inmates</p>
                <p>Apart from affiliated schools, NIOS is presently having Study Centres (AAs, AIs, & AVIs ) in Jails of India also. It was observed that more number of jail inmates wanted to join NIOS courses but because of their poor financial
                    condition, they were unable to do so. Accordingly, it was felt that if NIOS could offer the courses to jail inmates free of cost, it would enable them join NIOS courses for getting themselves educated. Also, if they are provided quality
                    education during their stay  in jails, it would certainly help them in earning their livelihood and bringing them into the mainstream of society after they are released from jails.</p>
            </div>  


        </div>
    </div>
</div>
<?= $this->render('_fee-image-modal.php'); ?>
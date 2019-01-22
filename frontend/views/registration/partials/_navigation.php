<?php
use yii\helpers\Url;
use yii\helpers\Html;
use common\models\Stream;
use common\models\Block;
use common\models\StudentExamSubject;
use common\models\Student;
?>

<nav class="navigation__wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12 p-0">
                <div class="navigation__wrapper-main">
                    <div class="navigation__wrapper-menu">
                        <div class="navigation__wrapper-menu-icon">Menu <i class="fa fa-bars"></i></div>
                        <ul class="menu-section">
                            <?php if(Yii::$app->student->isGuest): ?>
                                <li class="dropdown">
                                    <a href="javascript:;">Admission</a>
                                    <ul class="sub-menu"> 
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                Academic
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <?php $blockCode = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);?>
                                                <?php $blockName = !empty($blockCode) ? \common\models\Block::getNameByCode($blockCode) : '';  ?>
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode])?>"> 
                                                        Stream 1 (<?= $blockName;?>)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                On-Demand
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_3CODE, 'block_code' => 1])?>"> 
                                                        Dec. 2018 - Mar. 2019
                                                    </a>
                                                </li> 
                                                <li>
                                                    <a href="<?= Url::toRoute(['/registration/exam-center-seats'])?>"> 
                                                        Seat Availability (On-demand)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                NEPIA Project
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_nepia' => Student::IS_NEPIA_YES])?>"> 
                                                        Army Personnel - (Oct. 2019)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                JAIL
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_jail' => Student::IS_JAIL_YES])?>"> 
                                                        Jail Inmates - (Oct. 2019)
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
                                                    <a href="javascript:;"> 
                                                        ITI - (Oct. 2019)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="javascript:;"> 
                                                SPQEM
                                            </a>
                                            <ul class="sub-sub-menu">
                                                <li>
                                                    <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode, 'is_special_category' => Student::SPECIAL_CATEGORY_SPQEM])?>"> 
                                                        SPQEM - (Oct. 2019)
                                                    </a>
                                                </li> 
                                            </ul>
                                        </li>  
                                    </ul>
                                </li>
                            <?php endif;?> 
                            <li class="dropdown">
                                <a href="javascript:;">Result</a>
                                <ul class="sub-menu"> 
                                    <li class="">
                                        <a href="https://results.nios.ac.in/" target="_blank"> 
                                            Check Result (Oct-Nov 2018)
                                        </a> 
                                    </li>
                                    <?php if(Yii::$app->student->isGuest): ?>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/registration/tma']); ?>"> 
                                                TMA Late Fee Submission
                                            </a> 
                                        </li>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/registration/tma-receipt']); ?>"> 
                                                TMA Fee Recipt
                                            </a> 
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:;">Exam fee - Mar./Apr. 2019</a>
                                <ul class="sub-menu"> 
                                    <li class="">
                                        <a href="#feeDetailDateProcess" data-toggle="modal"> 
                                            Fee Details/Dates/Process
                                        </a> 
                                    </li>
                                    <?php if(Yii::$app->student->isGuest): ?>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/registration/exam']); ?>"> 
                                                Pay Exam Fee
                                            </a> 
                                        </li>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/registration/exam-fee-receipt']); ?>"> 
                                                Download Receipt
                                            </a> 
                                        </li>
                                    <?php endif; ?>
                                    <?php if(!Yii::$app->student->isGuest && StudentExamSubject::hasPaymentAccess(Yii::$app->student->identity->id)): ?>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/home/pay-exam-fee', 'guid' => Yii::$app->student->identity->guid])?>"> 
                                                Pay Exam Fee
                                            </a> 
                                        </li>
                                        <li class="">
                                            <a href="<?= Url::toRoute(['/home/payment-history'])?>"> 
                                                Download Receipt
                                            </a> 
                                        </li>
                                    <?php endif; ?>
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
                                        <a href="<?= Url::toRoute(['/registration/locate-study-center']); ?>" target="_blank"> 
                                            Study Centres for JAIL
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="<?= Url::toRoute(['/registration/locate-study-center']); ?>" target="_blank"> 
                                            Study Centres for SPQEM
                                        </a> 
                                    </li>
                                </ul>
                            </li>
                            <li class="">
                                <a href="<?= Url::toRoute(['/home/regional-center']); ?>">Regional Centres</a> 
                            </li> 
                        </ul>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</nav>
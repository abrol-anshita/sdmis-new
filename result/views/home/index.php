<?php

use yii\helpers\Url;
use result\models\ResultSetting;

$this->title = 'Home';
$resultSetting = ResultSetting::getSettings(ResultSetting::TYPE_INDEX_HEADER);
?>

<div class="result-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 col-centered">
                <div class="result-wrapper__container">
                    <!--                    <div class="result__tile tClr1 layoutOne">
                                            <div class="result__tile-top">
                                                <div class="result__tile-top-title">
                                                    <h2>Public Examination <span>Result</span></h2>
                                                    <p>Secondary &  Senior Secondary</p>
                                                </div>
                                                <div class="result__tile-top-session">
                    <?php if (!empty($resultSetting)): ?>
                        <span><?= $resultSetting->search_result_heading; ?></span>
                        <p><?= $resultSetting->result_detail_heading; ?></p>
                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="result__tile-bottom">
                                                <span class="newHighlighterV2">New</span>
                                                <a href="<?= Url::toRoute(['/home/public-exam']) ?>" class="check-result">Check Result</a>
                                                <a href="https://sdmis.nios.ac.in/registration/exam" class="check-result" target="_blank">Pay Exam Fee  March/April 2020 (RW Cases)</a>
                                                <a href="https://sdmis.nios.ac.in/registration/tma" class="check-result" target="_blank">Apply for TMA Late Fee</a>
                                                <a href="<?= Url::toRoute(['/home/rw-letter']) ?>" class="check-result" target="_blank">RW Letter</a>
                                                <a href="<?= Url::toRoute(['/home/on-demand', 'type' => 2]) ?>" class="check-result" target="_blank">Recheck/Re-evaluation Result</a>
                                                <a href="<?= "https://sdmis.nios.ac.in/registration/public-exam-recheck-reval" ?>" class="check-result" target="_blank">Apply for Recheck/Re-evaluation</a>
                                            </div>
                                        </div>-->
                    <div class="result__tile tClr2 layoutOne">
                        <div class="result__tile-top">
                            <div class="result__tile-top-title">
                                <h2>Public & On-Demand Examination <span>Result</span></h2>
                                <p>Secondary and Senior Secondary</p>
                            </div>
                            <div class="result__tile-top-session">
                                <span><!-- blank --></span>
                                <p>2020</p>
                            </div>
                        </div>
                        <div class="result__tile-bottom">
                            <span class="newHighlighterV2">New</span>
                            <a href="<?= Url::toRoute(['/home/search-result']) ?>" class="check-result">Check Result</a>
                            <!--<a href="https://sdmis.nios.ac.in/registration/recheck-reval" class="recheck-re-evaluation" target="_blank">Apply Recheck/Re-evaluation</a>-->
                            <!--<a href="<?= Url::toRoute(['/home/on-demand', 'type' => 2]) ?>" class="check-result" target="_blank">Recheck/Re-evaluation Result</a>-->
                        </div>
                    </div>
                    <div class="result__tile tClr1">
                        <a href="javascript:;">
                            <div class="result__tile-top">
                                <div class="result__tile-top-title">
                                    <h2>OBE <span>Result</span></h2>
                                    <p>Level A, B, C</p> 									
                                </div>
                                <div class="result__tile-top-session">
                                    <span><!-- blank --></span>									
                                    <p>2020</p>
                                </div>
                            </div>
                            <div class="result__tile-bottom"> 
                                <p class="current-result">Check Result</p>
                            </div>
                        </a>
                    </div>
                    <div class="result__tile tClr3">
                        <a href="<?= Url::toRoute(['/home/search-result']) ?>">
                            <div class="result__tile-top">
                                <div class="result__tile-top-title">
                                    <h2>Previous Examination <span>Result</span></h2>
                                    <p>Secondary and Senior Secondary</p> 									
                                </div>
                                <div class="result__tile-top-session">
                                    <span><!-- blank --></span>									
                                    <p>1990-2019</p>
                                </div>
                            </div>
                            <div class="result__tile-bottom"> 
                                <p class="current-result">Previous Result</p>
                            </div>
                        </a>
                    </div>]
                </div>
            </div>
        </div>
        <div class="row hide result__view"></div>
    </div>
</div>

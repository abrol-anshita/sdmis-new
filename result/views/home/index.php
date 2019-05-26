<?php

use yii\helpers\Url;
$this->title = 'Home';
?>

<div class="result-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 col-centered">
                <div class="result-wrapper__container">
                    <div class="result__tile tClr1 layoutOne">
                        <div class="result__tile-top">
                            <div class="result__tile-top-title">
                                <h2>Public Examination <span>Result</span></h2>
                                <p>Secondary and Senior Secondary</p>
                            </div>
                            <div class="result__tile-top-session">
                                <span>Oct. - Nov.</span>
                                <p>2018</p>
                            </div>
                        </div>
                        <div class="result__tile-bottom">
                            <span class="newHighlighterV2">New</span>
                            <a href="<?= Url::toRoute(['/home/on-demand', 'type' => 2]) ?>" class="check-result">Check Result</a>
                            <a href="<?= Url::toRoute(['/home/public-exam']) ?>" class="check-result">Check Result(RW Cases Only)</a>
                            <a href="https://sdmis.nios.ac.in/registration/exam" class="recheck-re-evaluation" target="_blank">Exam Fee(RW Cases Only)</a>
                            <!--<a href="<?php //echo Url::toRoute(['/home/rw-letter']) ?>" class="rw-cases">Letter for RW  Cases</a>-->
                            <a href="https://sdmis.nios.ac.in/registration/tma" class="tma-fee" target="_blank">TMA Fee Submission</a>
                        </div>
                    </div>
                    <div class="result__tile tClr2 layoutOne">
                        <div class="result__tile-top">
                            <div class="result__tile-top-title">
                                <h2>On-Demand Examination <span>Result</span></h2>
                                <p>Secondary and Senior Secondary</p>
                            </div>
                            <div class="result__tile-top-session">
                                <span><!-- blank --></span>
                                <p>2018</p>
                            </div>
                        </div>
                        <div class="result__tile-bottom">
                            <span class="newHighlighterV2">New</span>
                            <a href="<?= Url::toRoute(['/home/on-demand', 'type' => 1]) ?>" class="check-result">Current Result</a>
                            <a href="https://sdmis.nios.ac.in/registration/recheck-reval" class="recheck-re-evaluation" target="_blank">Recheck/Re-evaluation</a>
                        </div>
                    </div>
                    <div class="result__tile tClr3">
                        <a href="<?= Url::toRoute(['/home/on-demand', 'type' => 2]) ?>">
                            <div class="result__tile-top">
                                <div class="result__tile-top-title">
                                    <h2>Previous Examination <span>Result</span></h2>
                                    <p>Secondary and Senior Secondary</p> 									
                                </div>
                                <div class="result__tile-top-session">
                                    <span><!-- blank --></span>									
                                    <p>2008-18</p>
                                </div>
                            </div>
                            <div class="result__tile-bottom"> 
                                <p class="current-result">Previous Result</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row hide result__view"></div>
    </div>
</div>

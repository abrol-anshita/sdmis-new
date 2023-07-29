<?php
$this->title = 'Queued Result View';
?> 
<section class="widget__wrapper">
    <div class="is__review-container">
        <?php if(!empty(\Yii::$app->session->has('backResUrl'))): ?> 
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backResUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif;?>
        <div class="is__review-section has-margin-top-20">
            <div class="clearfix"></div>
            <div class="is__review-section--title has-margin-top-10"><span class="text">Result</span>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">OLROLL</span>
                    <span class="is__review-section__list--detail"><?= $result['OLROLL'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">NAME</span>
                    <span class="is__review-section__list--detail"><?= $result['NAME'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">FNAME</span>
                    <span class="is__review-section__list--detail"><?= $result['FNAME'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">MNAME</span>
                    <span class="is__review-section__list--detail"><?= $result['MNAME'] ?></span>
                </li>
                <!-- <li>
                    <span class="is__review-section__list--field">GNAME</span>
                    <span class="is__review-section__list--detail"><?php // $result['GNAME'] ?></span>
                </li> -->
                <li>
                    <span class="is__review-section__list--field">BDATE</span>
                    <span class="is__review-section__list--detail"><?= $result['BDATE'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLCENT(Exam Center)</span>
                    <span class="is__review-section__list--detail"><?= $result['OLCENT'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">EX_YR (Exam Year)</span>
                    <span class="is__review-section__list--detail"><?= $result['EX_YR'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">ODE_MONTH</span>
                    <span class="is__review-section__list--detail"><?= $result['ODE_MONTH'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">REGION</span>
                    <span class="is__review-section__list--detail"><?= $result['REGION'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLIND(Improvement)</span>
                    <span class="is__review-section__list--detail"><?= $result['OLIND'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLTAG(Penalty Tag)</span>
                    <span class="is__review-section__list--detail"><?= $result['OLTAG'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">AINO(Study Center)</span>
                    <span class="is__review-section__list--detail"><?= $result['OLAI_N'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLTRES(Final Result)</span>
                    <span class="is__review-section__list--detail"><?= $result['OLTRES'] ?></span>
                </li>
            </ul>
            
            <?= $this->render('partials/_result-subject', ['result' => $result]) ?>
        
        </div>
    </div>
</section>

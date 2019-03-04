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
                    <span class="is__review-section__list--detail"><?= $result['olroll'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">NAME</span>
                    <span class="is__review-section__list--detail"><?= $result['name'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">FNAME</span>
                    <span class="is__review-section__list--detail"><?= $result['fname'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">MNAME</span>
                    <span class="is__review-section__list--detail"><?= $result['mname'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">GNAME</span>
                    <span class="is__review-section__list--detail"><?= $result['gname'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">BDATE</span>
                    <span class="is__review-section__list--detail"><?= $result['bdate'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLCENT(Exam Center)</span>
                    <span class="is__review-section__list--detail"><?= $result['olcent'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">EX_YR (Exam Year)</span>
                    <span class="is__review-section__list--detail"><?= $result['ex_yr'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">ODE_MONTH</span>
                    <span class="is__review-section__list--detail"><?= $result['ode_month'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">REGION</span>
                    <span class="is__review-section__list--detail"><?= $result['region'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLIND(Improvement)</span>
                    <span class="is__review-section__list--detail"><?= $result['olind'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLTAG(Penalty Tag)</span>
                    <span class="is__review-section__list--detail"><?= $result['oltag'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">AINO(Study Center)</span>
                    <span class="is__review-section__list--detail"><?= $result['aino'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">OLTRES(Final Result)</span>
                    <span class="is__review-section__list--detail"><?= $result['oltres'] ?></span>
                </li>
            </ul>
            
            <?= $this->render('partials/_result-subject', ['result' => $result]) ?>
        
        </div>
    </div>
</section>

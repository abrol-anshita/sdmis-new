<?php

use common\models\Stream;
use common\models\OtherFee;
use yii\helpers\Url;

$this->title = "Dashboard";

?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="counters__wrapper">
                    <div class="row">
                        <?= $this->render('/layouts/partials/flash-message.php') ?>
                        <div class="col-12">
                            <div class="row mt-4">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-purple adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Total Students</div>
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= ($approved+$rejected+$pending) ?></div>
                                            </aside>
                                        </div>  
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-green adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Approved Students</div>
                                            
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= $approved ?></div>
                                            </aside>
                                        </div>  
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-pink adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Rejected</div>
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= $rejected ?></div>
                                            </aside>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-yellow adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Pending</div>
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= $pending ?></div>
                                            </aside>
                                        </div>  
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
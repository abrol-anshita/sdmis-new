<?php

use yii\helpers\Html;

$this->title = 'Digital Library';
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">Digital Library</div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper fees__wrapper">
                                        <div class="fees__wrapper__block">
                                            <div class="table-responsive">
                                               Put banner image here
                                               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 mt-lg-4">
                <div class="is__button__container is__button__container--right">
                    
                    <?= Html::a('Visit Digital Library', 'https://webopac.libsys10.in/?LSR_DOMAIN_NAME=sdmis.nios.ac.in&LSR_REF_NUM=987654321AA', ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                </div>
            </div>
        </div>
    </div>
</div>


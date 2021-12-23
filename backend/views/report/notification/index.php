<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'PCP Report';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                   
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?=
                                $this->render('partials/_search-form.php', [
                                   'searchModel' => $searchModel, 'action' => $action, 'regionalCentres' => $regionalCentres])
                                ?>
                            </div>
                           
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>


<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'PCP Report';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / PCP Centre Allocation', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];


?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
                   
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head  flash_message-ajax">
                   
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                
                                <?=
                                $this->render('partials/_search-form.php', [
                                   'searchModel' => $searchModel, 'action' => $action,
                                    'regionalCentres' => $regionalCentres, 'academicYears' => $academicYears, 'blockCodes' => $blockCodes])
                                ?>
                            </div>
                           
                        </div>
                    </section>
                </div> 
            </div>
        </div>

</div>


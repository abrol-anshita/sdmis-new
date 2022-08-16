<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\caching\ModelCache;
use yii\widgets\LinkPager;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Check Student';

?>
<style>
    .pagination {
        display: inline-block;
        padding-left: 0;
        margin: 20px 0;
        border-radius: 4px;
    }
    .pagination>li {
        display: inline;
    }
    .pagination>li:first-child>a, .pagination>li:first-child>span {
        margin-left: 0;
        border-bottom-left-radius: 4px;
        border-top-left-radius: 4px;
    }
    .pagination>li {
        display: inline;
    }
    .pagination>li:last-child>a, .pagination>li:last-child>span {
        border-bottom-right-radius: 4px;
        border-top-right-radius: 4px;
    }
    .pagination>li>a, .pagination>li>span {
        position: relative;
        float: left;
        padding: 6px 12px;
        line-height: 1.428571429;
        text-decoration: none;
        color: #337ab7;
        background-color: #fff;
        border: 1px solid #ddd;
        margin-left: -1px;
    }
    .pagination>.disabled>span, .pagination>.disabled>span:hover, .pagination>.disabled>span:focus, .pagination>.disabled>a, .pagination>.disabled>a:hover, .pagination>.disabled>a:focus {
        color: #777;
        background-color: #fff;
        border-color: #ddd;
        cursor: not-allowed;
    }
    .pagination>.active>a, .pagination>.active>a:hover, .pagination>.active>a:focus, .pagination>.active>span, .pagination>.active>span:hover, .pagination>.active>span:focus {
        z-index: 3;
        color: #fff;
        background-color: #337ab7;
        border-color: #337ab7;
        cursor: default;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-list-alt"></span><?= $this->title; ?></div>
                <div class="is__review-container">
                       
                    <div class="is__button__container">
                        <?= Html::a('Back', Yii::$app->request->referrer, ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                    </div>
                
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Student Detail</span></div>
                        <div class="table__structure">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SR NO.</th>
                                            <th>NAME</th>
                                            <th>REFERENCE NO</th>
                                            <th>ENROLLMENT NO</th>
                                            <th>COURSE</th>
                                            <th>YEAR OF REGISTRATION</th>
                                            <th>FATHER NAME</th>
                                            <th>MOTHER NAME</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($records as $key => $value): ?>
                                           
                                            <td><?= ++$key; ?></td>
                                            <td><?= $value['name']; ?></td>
                                            <td><?= $value['referenceNumber'] ?></td>
                                            <td><?= $value['enrollmentNumber'] ?></td>
                                            <td><?= \common\models\Course::getNameByCode($value['course']) ?></td>
                                            <td><?= $value['academicYear'] ?></td>
                                            <td><?= $value['fatherName']; ?></td>
                                            <td><?= $value['motherName'] ?></td>
                                            
                                            
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div class="grid__results-pagination">
                                    <div class="c-pagination">
                                        <?= LinkPager::widget(['pagination' => $pages, 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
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
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>

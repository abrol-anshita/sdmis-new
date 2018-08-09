<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Deleted Paid Student Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/student/deleted_index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'actionUrl' => 'student/restore-deleted-student'
            ]);
            ?>
        </div>
    </section>
</div>
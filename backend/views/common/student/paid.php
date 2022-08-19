<?php
$this->title = 'Paid Student Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="adm-c-mainContainer">
  
        <div class="content-wrap">
            <?=
            $this->render('index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'actionUrl' => 'student/view-details',
                'searchUrl' => 'student/index'
            ]);
            ?>
        </div>
   
</div>
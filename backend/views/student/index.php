<?php
$this->title = "Student Manager";

//echo '<pre>'; print_r($counters);die;
?>

<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="/admin/home/index"><?= $this->title ?></a></li>
      </ol>
      </nav>
    </div>
</div>

<?php
$this->title = 'Student Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>

<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'student',
                'actionUrl' => 'student/view-details'
            ]);
            ?>
        </div>
    </section>
</div>
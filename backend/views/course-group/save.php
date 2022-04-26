<?php
$this->title = (isset($model->id) && $model->id > 0) ? "Dashboard / Masters / Course-group / Update Course Group" : "Create Course Group";
?>
<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="javascript:void()"><?= $this->title ?></a></li>
      </ol>
      </nav>
    </div>
</div>
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
</div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
        <?= $this->render('partials/_form.php',['model' => $model]) ?>
         <?= $this->render('/layouts/partials/flash-message.php') ?>
              
        </div>
    </div>
</div>
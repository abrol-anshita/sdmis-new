<?php
$this->title = (isset($model->code) && $model->code > 0) ? "Update Course" : "Create Course";
?>
<!-- Header Title -->
<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="javascript:void()"><?= $this->title ?></a></li>
      </ol>
      </nav>
    </div>
</div>
    <!-- Header title End -->

<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
</div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
           
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                
                    <?= $this->render('partials/_form.php',['model' => $model]) ?>
                
           
        </div>
    </div>
</div>
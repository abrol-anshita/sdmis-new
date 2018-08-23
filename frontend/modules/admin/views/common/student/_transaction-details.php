<?php
$this->title = 'Transaction Details';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/partials/_transaction-details', [
                'model' => $model
            ]);
            ?>
        </div>
    </section>
</div>

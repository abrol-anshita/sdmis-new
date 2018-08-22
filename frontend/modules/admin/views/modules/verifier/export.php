<?php
$this->title = 'Export - Students';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/export.php');
            ?>
        </div>
    </section>
</div>
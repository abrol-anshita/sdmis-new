<?php
$this->title = 'Student Bulk Payment';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/bulk-payment.php', [
                        'students' => $students
                    ]);
                    ?>
            </div>
        </div>
    </section>
</div>
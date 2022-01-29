<?php
$this->title = 'Student Bulk Payment Exam Fee';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/bulk-payment-exam-fee.php', [
                        'students' => $students,
                        'studentFeeIds' => $studentFeeIds
                    ]);
                    ?>
            </div>
        </div>
    </section>
</div>
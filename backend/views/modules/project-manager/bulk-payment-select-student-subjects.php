<?php
$this->title = 'Student Bulk Payment Exam Fee';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/bulk-payment-select-student-subjects.php', [
                        'students' => $students,
                        'studentAllEligibleSubjectsArr' => $studentAllEligibleSubjectsArr
                    ]);
                    ?>
            </div>
        </div>
    </section>
</div>
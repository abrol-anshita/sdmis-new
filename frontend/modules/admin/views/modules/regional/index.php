<?php

$this->title = 'Dashboard';

$firstStreamTotalStudents = $firstStreamSecPaidStudent = $firstStreamSecUnPaidStudent = 0;
$firstStreamSrPaidStudent = $firstStreamSrUnPaidStudent = 0;
if (isset($firstStream) && !empty($firstStream)) {
    foreach ($firstStream as $stream) {
        $firstStreamTotalStudents += $stream['total'];
        if ($stream['course_code'] == common\models\Course::SECONDARY) {
            if ($stream['pay_status']) {
                $firstStreamSecPaidStudent += $stream['total'];
            }
            else {
                $firstStreamSecUnPaidStudent += $stream['total'];
            }
        }
        else {
            if ($stream['pay_status']) {
                $firstStreamSrPaidStudent += $stream['total'];
            }
            else {
                $firstStreamSrUnPaidStudent += $stream['total'];
            }
        }
    }
}
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-3 col-sm-3 col-xs-6">
                    Total Students : <?= $totalStudents[0]['total'] ?>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    First Stream Students : <?= $firstStreamTotalStudents ?>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    First Stream Secondary Paid Students : <?= $firstStreamSecPaidStudent ?>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    First Stream Secondary UnPaid Students : <?= $firstStreamSecUnPaidStudent ?>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    First Stream Sr Secondary Paid Students : <?= $firstStreamSrPaidStudent ?>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    First Stream Sr Secondary UnPaid Students : <?= $firstStreamSrUnPaidStudent ?>
                </div>
            </div>
        </div>
    </section>
</div>
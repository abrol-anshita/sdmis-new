<?php

$this->title = "RC Wise Tma Status Report";

?>

<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                <div class="filters-wrapper  adm-u-pad7_10">
                    <?= $this->render('partials/_tma_status_search-form')?>
                </div>
                <div class="table-responsive scrolling withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>Sr.No.</th>
                                <th>Regional Center</th>
                                <th>Total Students</th>
                                <th>Tma Not Received</th>
                                <th>Tma Received By AI</th>
                                <th>Tma Received By RC</th>
                                <th>Tma Uploaded Online</th>
                                <th>Tma Fee Received</th>
                                <th>Tma Uploaded Online With Late Fee</th>
                                <th>Tma Not Evaluated</th>
                                <th>Tma Evaluated</th>
                                <th>Tma Allocation Pending</th>
                                <th>Tma Allocated</th>
                                <th>Tma Re-Allocated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $totalStudents = 0;
                                $tmaNotReceived = 0;
                                $tmaReceivedAI = 0;
                                $tmaReceivedRC = 0;
                                $tmaUploadedOnline = 0;
                                $tmaFeeReceived = 0;
                                $tmaUploadedOnlineWithLateFee = 0;
                                $tmaNotEvaluated = 0;
                                $tmaEvaluated = 0;
                                $tmaAllocationPending = 0;
                                $tmaAllocated = 0;
                                $tmaReAllocated = 0;
                                foreach ($records as $key => $record):
                                    $totalStudents += $record['totalStudents'];
                                    $tmaNotReceived += $record['tmaNotReceived'];
                                    $tmaReceivedAI += $record['tmaReceivedAI'];
                                    $tmaReceivedRC += $record['tmaReceivedRC'];
                                    $tmaUploadedOnline += $record['tmaUploadedOnline'];
                                    $tmaFeeReceived += $record['tmaFeeReceived'];
                                    $tmaUploadedOnlineWithLateFee += $record['tmaUploadedOnlineWithLateFee'];
                                    $tmaNotEvaluated += $record['tmaNotEvaluated'];
                                    $tmaEvaluated += $record['tmaEvaluated'];
                                    $tmaAllocationPending += $record['tmaAllocationPending'];
                                    $tmaAllocated += $record['tmaAllocated'];
                                    $tmaReAllocated += $record['tmaReAllocated'];
                                    ?>
                                    <tr >
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['RCCode'] . '-' . $record['RCName']; ?></td>
                                        <td><?= $record['totalStudents']; ?></td>
                                        <td><?= $record['tmaNotReceived']; ?></td>
                                        <td><?= $record['tmaReceivedAI']; ?></td>
                                        <td><?= $record['tmaReceivedRC']; ?></td>
                                        <td><?= $record['tmaUploadedOnline']; ?></td>
                                        <td><?= $record['tmaFeeReceived']; ?></td>
                                        <td><?= $record['tmaUploadedOnlineWithLateFee']; ?></td>
                                        <td><?= $record['tmaNotEvaluated']; ?></td>
                                        <td><?= $record['tmaEvaluated']; ?></td>
                                        <td><?= $record['tmaAllocationPending']; ?></td>
                                        <td><?= $record['tmaAllocated']; ?></td>
                                        <td><?= $record['tmaReAllocated']; ?></td>
                                    </tr>
                                    <?php
                                endforeach; ?>
                                    <tr>
                                        
                                        <td align="center" colspan="2">TOTAL COUNT</td>
                                        <td><?= $totalStudents; ?></td>
                                        <td><?= $tmaNotReceived; ?></td>
                                        <td><?= $tmaReceivedAI; ?></td>
                                        <td><?= $tmaReceivedRC; ?></td>
                                        <td><?= $tmaUploadedOnline; ?></td>
                                        <td><?= $tmaFeeReceived; ?></td>
                                        <td><?= $tmaUploadedOnlineWithLateFee; ?></td>
                                        <td><?= $tmaNotEvaluated; ?></td>
                                        <td><?= $tmaEvaluated; ?></td>
                                        <td><?= $tmaAllocationPending; ?></td>
                                        <td><?= $tmaAllocated; ?></td>
                                        <td><?= $tmaReAllocated; ?></td>
                                    </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="14" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$this->registerJs('$(document).ready(function () {
    //Fixing jQuery Click Events for the iPad
    var ua = navigator.userAgent,
    event = (ua.match(/iPad/i)) ? "touchstart" : "click";
    if ($(".table").length > 0) {
        $(".table .header").on(event, function() {
            $(this).find("span.fa").toggleClass("fa-minus", "fa-plus");
            $(this).toggleClass("active", "").nextUntil(".header").css("display", function(i, v) {
                return this.style.display === "table-row" ? "none" : "table-row";
            });
        });
    }
});');
?>


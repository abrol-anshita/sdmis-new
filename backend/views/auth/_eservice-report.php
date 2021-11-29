<?php
use common\models\Block;

$this->title = "E-service Report";

?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">RC Wise E-service Request Report</h1>
                <div class="filters">
                    <?= $this->render('partials/_search-form', ['model' => $model])?>
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR. NO.</th>
                                <th>Regional Center</th>
                                <th>Total Request</th>
                                <th>Total Pending</th>
                                <th>Total Forwarded To DIR</th>
                                <th>Total Verified</th>
                                <th>Total Reverified</th>
                                <th>Total Final verified</th>
                                <th>Total Approved</th>
                                <th>Total Rejected</th>
                                <th>Total Suspended</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $totalRequest = 0;
                                $totalPending = 0;
                                $totalForwarded = 0;
                                $totalVerified = 0;
                                $totalApproved = 0;
                                $totalRejected = 0;
                                $totalReverified = 0;
                                $totalFinalVerified = 0;
                                $totalSuspended = 0;
                                foreach ($records as $key => $record):
                                    $totalRequest += $record['total_requests'];
                                    $totalPending += $record['total_pending'];
                                    $totalForwarded += $record['total_forwarded'];
                                    $totalVerified += $record['total_verified'];
                                    $totalApproved += $record['total_approved'];
                                    $totalRejected += $record['total_rejected'];
                                    $totalReverified += $record['total_reverified'];
                                    $totalFinalVerified += $record['total_finalverified'];
                                    $totalSuspended += $record['total_suspended'];
                                    ?>
                                    <tr >
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['regional_center_code'] . '-' . $record['regional_center']; ?></td>
                                        <td><?= $record['total_requests']; ?></td>
                                        <td><?= $record['total_pending']; ?></td>
                                        <td><?= $record['total_forwarded']; ?></td>
                                        <td><?= $record['total_verified']; ?></td>
                                        <td><?= $record['total_reverified']; ?></td>
                                        <td><?= $record['total_finalverified']; ?></td>
                                        <td><?= $record['total_approved']; ?></td>
                                        <td><?= $record['total_rejected']; ?></td>
                                        <td><?= $record['total_suspended']; ?></td>
                                    </tr>
                                    <?php
                                endforeach; ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td>TOTAL COUNT</td>
                                        <td><?= $totalRequest; ?></td>
                                        <td><?= $totalPending; ?></td>
                                        <td><?= $totalForwarded; ?></td>
                                        <td><?= $totalVerified; ?></td>
                                        <td><?= $totalReverified; ?></td>
                                        <td><?= $totalFinalVerified; ?></td>
                                        <td><?= $totalApproved; ?></td>
                                        <td><?= $totalRejected; ?></td>
                                        <td><?= $totalSuspended; ?></td>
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


<?php
/* @var $this \yii\web\View */
/* @var $content string */

use common\models\OtherFee;
$queryParams = Yii::$app->request->queryParams;
$this->title ="List of AIs with Renewal Fees due";
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?></h1>
                <div class="filters">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/pcp-batch']) ?>" method="get" id="pcp-batch-report">
                        
                    </form>
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>AI Code</th>
                                <th>AI Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($nonFunctionalList)):
                                $count = 1;
                                foreach ($nonFunctionalList as $key => $record): 
                                    ?>
                                    <tr >
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['code'] ?></td>
                                        <td><?= $record['name']; ?></td>
                                        <td>
                                            <?php
                                            $params = [
                                                'referenceId' => $record['id'],
                                                'referenceType' => OtherFee::STUDY_CENTER_RENEWAL_FEES,
                                                'module' => OtherFee::MODULE_RENEWAL
                                            ];
                                            if (OtherFee::checkOtherFeeStatus($params)) {
                                                echo "<a href='javascipt:;' class='button  button--small green text'>Paid</a>".
                                                "&nbsp;<a target='_blank' href='" . yii\helpers\Url::toRoute('/auth/non-functional-renewal-receipt') . "?code=" . $record['code'] . "' class='button  button--small peach text'><i class='fa fa-download'></i>Receipt</a>";
                                            }
                                            else {
                                                ?>
                                                <a data-code = <?= $record['code'] ?> href="<?= yii\helpers\Url::toRoute('/auth/non-functional-renewal') . "?code=" . $record['code'] ?>" class="button  button--small blue">Pay Now</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php  endforeach; endif;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$this->registerJs('$(document).ready(function () {
    $("select.regional-center").on("change", "", function (e) {
        $("#pcp-batch-report").submit();
    });
    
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
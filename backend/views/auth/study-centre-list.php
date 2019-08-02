<?php
/* @var $this \yii\web\View */
/* @var $content string */

$this->title = 'STUDY CENTRE LIST';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title has-margin-bottom-15">STUDY CENTRE LIST (<?= date('d-M-Y H:i:s') ?>)</h1>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr class="header">
                                <th colspan="2"></th>
                                <th class="text-center" colspan="3">TOTAL ACADEMIC AI</th>
                                <th class="text-center" colspan="3">GENERAL AI</th>
                                <th class="text-center" colspan="3">JAIL</th>
                                <th class="text-center" colspan="3">NEPIA</th>
                                <th class="text-center" colspan="3">SPQEM</th>
                                <th class="text-center" colspan="3">ITI</th>
                                <th class="text-center" colspan="3">OBE</th>
                                
                            </tr>
                            <tr class="header">
                                <th class="text-center">SR</th>
                                <th class="text-center">REGIONAL</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">ACTIVE</th>
                                <th class="text-center">INACTIVE</th>                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(!empty($model)):
                            $count = 1;
                            foreach ($model as $key => $record): ?>
                                <tr>
                                    <td align="right"><?= $count++; ?></td>
                                    <td><?= $record['RC_code'].'-'.$record['Regional_Centre']; ?></td>
                                    <td align="right"><?= $record['total_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['total_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['total_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['general_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['general_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['general_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['jail_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['jail_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['jail_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['nepia_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['nepia_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['nepia_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['spqem_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['spqem_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['sqqem_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['ITI_Academic_AI']; ?></td>
                                    <td align="right"><?= $record['ITI_Academic_active_AI']; ?></td>
                                    <td align="right"><?= $record['ITI_Academic_Inactive_AI']; ?></td>
                                    <td align="right"><?= $record['total_OBE_AI']; ?></td>
                                    <td align="right"><?= $record['total_OBE_active_AI']; ?></td>
                                    <td align="right"><?= $record['total_OBE_Inactive_AI']; ?></td>
                                </tr>
                                <?php
                                $grandTotal['total_Academic_AI'] = (isset($grandTotal['total_Academic_AI'])) ? $grandTotal['total_Academic_AI'] + $record['total_Academic_AI'] : $record['total_Academic_AI'];
                                $grandTotal['total_Academic_active_AI'] = (isset($grandTotal['total_Academic_active_AI'])) ? $grandTotal['total_Academic_active_AI'] + $record['total_Academic_active_AI'] : $record['total_Academic_active_AI'];
                                $grandTotal['total_Academic_Inactive_AI'] = (isset($grandTotal['total_Academic_Inactive_AI'])) ? $grandTotal['total_Academic_Inactive_AI'] + $record['total_Academic_Inactive_AI'] : $record['total_Academic_Inactive_AI'];
                                $grandTotal['general_Academic_AI'] = (isset($grandTotal['general_Academic_AI'])) ? $grandTotal['general_Academic_AI'] + $record['general_Academic_AI'] : $record['general_Academic_AI'];
                                $grandTotal['general_Academic_active_AI'] = (isset($grandTotal['general_Academic_active_AI'])) ? $grandTotal['general_Academic_active_AI'] + $record['general_Academic_active_AI'] : $record['general_Academic_active_AI'];
                                $grandTotal['general_Academic_Inactive_AI'] = (isset($grandTotal['general_Academic_Inactive_AI'])) ? $grandTotal['general_Academic_Inactive_AI'] + $record['general_Academic_Inactive_AI'] : $record['general_Academic_Inactive_AI'];
                                $grandTotal['jail_Academic_AI'] = (isset($grandTotal['jail_Academic_AI'])) ? $grandTotal['jail_Academic_AI'] + $record['jail_Academic_AI'] : $record['jail_Academic_AI'];
                                $grandTotal['jail_Academic_active_AI'] = (isset($grandTotal['jail_Academic_active_AI'])) ? $grandTotal['jail_Academic_active_AI'] + $record['jail_Academic_active_AI'] : $record['jail_Academic_active_AI'];
                                $grandTotal['jail_Academic_Inactive_AI'] = (isset($grandTotal['jail_Academic_Inactive_AI'])) ? $grandTotal['jail_Academic_Inactive_AI'] + $record['jail_Academic_Inactive_AI'] : $record['jail_Academic_Inactive_AI'];
                                $grandTotal['nepia_Academic_AI'] = (isset($grandTotal['nepia_Academic_AI'])) ? $grandTotal['nepia_Academic_AI'] + $record['nepia_Academic_AI'] : $record['nepia_Academic_AI'];
                                $grandTotal['nepia_Academic_active_AI'] = (isset($grandTotal['nepia_Academic_active_AI'])) ? $grandTotal['nepia_Academic_active_AI'] + $record['nepia_Academic_active_AI'] : $record['nepia_Academic_active_AI'];
                                $grandTotal['nepia_Academic_Inactive_AI'] = (isset($grandTotal['nepia_Academic_Inactive_AI'])) ? $grandTotal['nepia_Academic_Inactive_AI'] + $record['nepia_Academic_Inactive_AI'] : $record['nepia_Academic_Inactive_AI'];
                                $grandTotal['spqem_Academic_AI'] = (isset($grandTotal['spqem_Academic_AI'])) ? $grandTotal['spqem_Academic_AI'] + $record['spqem_Academic_AI'] : $record['spqem_Academic_AI'];
                                $grandTotal['spqem_Academic_active_AI'] = (isset($grandTotal['spqem_Academic_active_AI'])) ? $grandTotal['spqem_Academic_active_AI'] + $record['spqem_Academic_active_AI'] : $record['spqem_Academic_active_AI'];
                                $grandTotal['sqqem_Academic_Inactive_AI'] = (isset($grandTotal['sqqem_Academic_Inactive_AI'])) ? $grandTotal['sqqem_Academic_Inactive_AI'] + $record['sqqem_Academic_Inactive_AI'] : $record['sqqem_Academic_Inactive_AI'];
                                $grandTotal['ITI_Academic_AI'] = (isset($grandTotal['ITI_Academic_AI'])) ? $grandTotal['ITI_Academic_AI'] + $record['ITI_Academic_AI'] : $record['ITI_Academic_AI'];
                                $grandTotal['ITI_Academic_active_AI'] = (isset($grandTotal['ITI_Academic_active_AI'])) ? $grandTotal['ITI_Academic_active_AI'] + $record['ITI_Academic_active_AI'] : $record['ITI_Academic_active_AI'];
                                $grandTotal['ITI_Academic_Inactive_AI'] = (isset($grandTotal['ITI_Academic_Inactive_AI'])) ? $grandTotal['ITI_Academic_Inactive_AI'] + $record['ITI_Academic_Inactive_AI'] : $record['ITI_Academic_Inactive_AI'];
                                $grandTotal['total_OBE_AI'] = (isset($grandTotal['total_OBE_AI'])) ? $grandTotal['total_OBE_AI'] + $record['total_OBE_AI'] : $record['total_OBE_AI'];
                                $grandTotal['total_OBE_active_AI'] = (isset($grandTotal['total_OBE_active_AI'])) ? $grandTotal['total_OBE_active_AI'] + $record['total_OBE_active_AI'] : $record['total_OBE_active_AI'];
                                $grandTotal['total_OBE_Inactive_AI'] = (isset($grandTotal['total_OBE_Inactive_AI'])) ? $grandTotal['total_OBE_Inactive_AI'] + $record['total_OBE_Inactive_AI'] : $record['total_OBE_Inactive_AI'];
                                ?>
                            <?php endforeach; ?>
                                <tr>
                                    <td bgcolor="#e6fff3" colspan="2" align="center">Total</td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['general_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['general_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['general_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['jail_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['jail_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['jail_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['nepia_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['nepia_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['nepia_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['spqem_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['spqem_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['sqqem_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['ITI_Academic_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['ITI_Academic_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['ITI_Academic_Inactive_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_OBE_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_OBE_active_AI']; ?></td>
                                    <td bgcolor="#e6fff3" align="right"><?= $grandTotal['total_OBE_Inactive_AI']; ?></td>
                                </tr>
                            <?php else: ?>
                                <tr><td colspan="23">No record found!</td></tr>
                            <?php endif; ?>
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
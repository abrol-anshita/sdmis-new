<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParams = $params;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

?>

<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    
    <div class="adm-c-mainContainer">
        <div class="row">
            <div class="col-12">
                <div class="body-content__wrapper">
                    <h1 class="main-title">User Activity Report Data (<?= date('d-M-Y H:i:s') ?>)</h1>
                    
                    <div class="table-responsive">
                        <table class="table-customized table-bordered table table-striped">
                            <thead>
                                <tr>
                                    <th>SR NO.</th>
                                    <th>ACADEMIC YEAR</th>
                                    <th>STREAM</th>
                                    <th>BLOCK</th>
                                    <th>APPLICATION TYPE</th>
                                    <th>APPLICATION STATUS</th>
                                    <th>STUDENT NAME</th>
                                    <th>REFERANCE NUMBER</th>
                                    <th>DATE OF ACTIVITY</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php 
                                    if(!empty($records)):
                                    $count = $srNo;
                                    foreach ($records as $key => $record):
                                ?>
                                <tr>
                                    <td align="right"><?= $count++; ?></td>
                                    <td><?= $record['academic_year_code']; ?></td>
                                    <td><?= $record['streamName']; ?></td>
                                    <td><?= $record['blockName']; ?></td>
                                    <td><?= $record['application_type']; ?></td>
                                    <td><?= $record['ApplicationStatus']; ?></td>
                                    <td><?= $record['stuName']; ?></td>
                                    <td><?= $record['refNo']; ?></td>
                                    <td><?= $record['DateofActivity']; ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="9" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <?php if(!empty($records)): ?>
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                                <div class="grid__results-summary"></div>
                                <div class="summary-actions">
                                    <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</html>

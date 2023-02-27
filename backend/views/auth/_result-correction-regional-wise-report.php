<?php
$this->title = "Regional Centre wise request correction wise number of Result correction requests";
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">Result Correction Status Wise Number of Result Correction Requests</h1>
                <div class="filters">
                    <?= $this->render('partials/_rc_regional_search-form', ['model' => $model])?>
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>RC Name</th>
                                <th>Correction Status</th>
                                <th>AB in Theory</th>
                                <th>Practical marks not included</th>
                                <th>TMA/Internal marks not included</th>
                                <th>TOC subjects not included</th>
                                <th>Grand Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalAbsent = $totalPractical = $totalTma = $totalToc = 0;
                            if (!empty($records)):
//                               $totalAbsent = 0;
//                               $totalPractical = 0;
//                               $totalTma = 0;
//                               $totalToc = 0;
                               
                                foreach ($records as $key => $record):
                                    //echo "<pre>";print_r($records);exit;               
                                     $totalAbsent += $record['Marked_Absent_In_Theory'];
                                     $totalPractical += $record['Practical_Marks_Not_Included_in_Result'];
                                     $totalTma += $record['TMA_Internal_Marks_Not_Included_in_Result'];
                                     $totalToc += $record['TOC_Subjects_Not_Included_in_Result'];
                                    ?>
                                    <tr>
                                        <td align="center"><?= $record['region']; ?></td>
                                        <td align="center"><?= $record['request_status']; ?></td>
                                        <td align="right"><?= $record['Marked_Absent_In_Theory']; ?></td>
                                        <td align="right"><?= $record['Practical_Marks_Not_Included_in_Result']; ?></td>
                                        <td align="right"><?= $record['TMA_Internal_Marks_Not_Included_in_Result']; ?></td>
                                        <td align="right"><?= $record['TOC_Subjects_Not_Included_in_Result']; ?></td>                      
                                        <?php $grandtotal = $record['Practical_Marks_Not_Included_in_Result'] + $record['TMA_Internal_Marks_Not_Included_in_Result']+$record['TOC_Subjects_Not_Included_in_Result']+$record['Marked_Absent_In_Theory']; ?>
                                        <td align="right"><?= $grandtotal; ?></td>
                                    </tr>
                                    <?php
                                endforeach; ?>                      
                            <?php endif;
                            ?>
                             <tr class="total-highlight">
                                <td align="center" colspan="2">TOTAL</td>
                                <td><?= $totalAbsent; ?></td>
                                <td><?= $totalPractical; ?></td>
                                <td><?= $totalTma ?></td>
                                <td><?= $totalToc; ?></td>
                            </tr>       
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



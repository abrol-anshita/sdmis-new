<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
$rcList = \common\models\Regional::getRegionalCenterDropdown();
?>

<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    
    <div class="adm-c-mainContainer">
        <div class="row">
            <div class="col-12">
                <div class="body-content__wrapper">
                    <h1 class="main-title">Study Centre wise admission data status (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['auth/study-center-wise-report']) ?>" method="get" id="study-center-wise-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
                                
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group ">

                                            <select class="chzn-select" name="regional">
                                            <option value="">All Regional</option>
                                            <?php foreach ($rcList as $code => $rcName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regional']) && $queryParams['regional'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                            <?php endforeach; ?>
                                            </select>
                                            
                                        </div>            
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group ">

                                            <select class="chzn-select" name="stream">
                                                <option value="">All Stream</option>
                                                <option value="<?= \common\models\Stream::STREAM_1CODE ?>" <?= (isset($queryParams['stream']) && $queryParams['stream'] == \common\models\Stream::STREAM_1CODE) ? 'selected' : '' ?>>Stream 1</option>
                                                <option value="<?= \common\models\Stream::STREAM_2CODE ?>" <?= (isset($queryParams['stream']) && $queryParams['stream'] == \common\models\Stream::STREAM_2CODE) ? 'selected' : '' ?>>Stream 2</option>
                                            </select>
                                            
                                        </div>            
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group ">

                                            <select class="chzn-select" name="course">
                                                <option value="">Select Course</option>
                                                <option value="<?= \common\models\Course::SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == \common\models\Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                                <option value="<?= \common\models\Course::SENIOR_SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == \common\models\Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                            </select>
                                            
                                        </div>            
                                    </div>
                                </div>
                                
                                <div class="filters-wrapper__action">
                                    <div class="adm-c-button cml-10">
                                        <a href="<?= \yii\helpers\Url::toRoute(['auth/study-center-wise-report']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table-customized table-bordered table table-striped">
                            <thead>
                                <tr>
                                    <th>SR NO.</th>
                                    <th>STUDY CENTRE</th>
                                    <th>REGIONAL CENTRE</th>
                                    <th>APPROVED</th>
                                    <th>PROVISIONAL APPROVED</th>
                                    <th>TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php 
                                if(!empty($records)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($records as $key => $record): 
                                    $grandTotal['total'] = (isset($grandTotal['total'])) ? $grandTotal['total'] +  $record['total'] : $record['total'];
                                    $grandTotal['approved'] = (isset($grandTotal['approved'])) ? $grandTotal['approved'] +  $record['approved'] : $record['approved'];
                                    $grandTotal['provisionalApproved'] = (isset($grandTotal['provisionalApproved'])) ? $grandTotal['provisionalApproved'] +  $record['provisionalApproved'] : $record['provisionalApproved'];
                                ?>
                                <tr>
                                    <td align="right"><?= $count++; ?></td>
                                    <td><?= $record['study_center']; ?></td>
                                    <td align="right"><?= $record['regional'].'-'.$rcList[$record['regional']]; ?></td>
                                    <td align="right"><?= $record['approved']; ?></td>
                                    <td align="right"><?= $record['provisionalApproved']; ?></td>
                                    <td align="right"><?= $record['total']; ?></td>
                                </tr>
                                <?php 
                                    endforeach; 
                                ?>
                                <?php if(isset($nonAllocated['total'])&& !empty($nonAllocated['total'])): ?>
                                <tr>
                                    <td colspan="3" align="center"><strong>Non-Allocated Study Centre</strong></td>
                                    <td align="right">0</td>
                                    <td align="right">0</td>
                                    <td align="right"><?= $nonAllocated['total'] ?></td>
                                </tr>
                                <?php 
                                    $grandTotal['total'] =  ($grandTotal['total'] + $nonAllocated['total']);
                                    endif; 
                                ?>
                                <tr>
                                    <td colspan="3" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['approved'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['provisionalApproved'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['total'] ?></td>
                                </tr>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script type="text/javascript">
        var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
        var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
    </script>
    
    <script>
        $(document).ready(function(){
            $('select').on('change', '', function(e){
                $('#study-center-wise-report').submit();
            });
        })
    </script>
        
</html>

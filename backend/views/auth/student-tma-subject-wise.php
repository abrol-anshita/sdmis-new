<?php
$queryParam = Yii::$app->request->queryParams;
$queryString = "";
use yii\helpers\Url;

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Subject Wise TMA Uploaded Status';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="adm-c-alert__customized">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <?php
                            $route = ['/auth/student-tma-subject-wise'];
                            if(!empty($queryParam['regionalCode'])) {
                                $route['regionalCode'] = $queryParam['regionalCode'];
                            }
                            if(!empty($queryParam['studyCenterCode'])) {
                                $route['studyCenterCode'] = $queryParam['studyCenterCode'];
                            }
                            if(!empty($queryParam['subjectCode'])) {
                                $route['subjectCode'] = $queryParam['subjectCode'];
                            }
                        ?> 
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/student-tma-subject-wise']) ?>" method="get" id="subject-wise-report">
                            
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                            
                                <input type="hidden" name="regionalCode" value="<?= !empty($queryParam['regionalCode']) ? $queryParam['regionalCode'] : "" ?>" >
                                <input type="hidden" name="studyCenterCode" value="<?= !empty($queryParam['studyCenterCode']) ? $queryParam['studyCenterCode'] : "" ?>" >
                                <input type="hidden" name="subjectCode" value="<?= !empty($queryParam['subjectCode']) ? $queryParam['subjectCode'] : "" ?>" >
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['EnrolNo']) ? $queryParam['EnrolNo']:''?>" name="EnrolNo" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Enrollment No">
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['StuName']) ? $queryParam['StuName']:''?>" name="StuName" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Student Name">
                                    </div>
                                </div>
                            </div>
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">
                                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                     <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="table-responsive scrolling" style="width: 99%;">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>ENROLLMENT NO.</th>
                                <th>NAME</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($records as $key => $record):
                                    // $grandTotal['TotStudents'] = (isset($grandTotal['TotStudents'])) ? $grandTotal['TotStudents'] + $record['TotStudents'] : $record['TotStudents'];

                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['EnrolNo']; ?></td>
                                        <td><?= $record['StuName']; ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>

                                <!-- <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td class="total-highlight"></?= $grandTotal['TotStudents'] ?></td>
                                </tr> -->
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div> 
</div>
</div>
</div>
</div>
</section>
</div>
<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>
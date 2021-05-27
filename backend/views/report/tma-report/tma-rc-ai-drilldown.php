<?php
use yii\helpers\Html;
use common\models\report\TmaReports;
$tmaStatusArr = TmaReports::getTmsStatusDropdown();
$this->title = "Region wise course wise number of student marked as TMA Received at AI but TMA marks not uploaded";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                   <ul class="nav nav-tabs" style="background: #ddd;">
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/tma']) ?>"><?= $this->title; ?></a></li>
                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                        <?php if(!Yii::$app->user->hasRegionalCenterRole()) : ?>
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <diva class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', [
                                    'model' => $model, 
                                    'target' => 'tma-report/tma-recieved-ai',
                                ]) ?>
                                <?php endif; ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                        <th></th>
                                        <th></th>
                                            <th colspan = 2 class="text-center">Secondary</th>
                                            <th colspan = 2 class="text-center">Senior Secondary</th>
                                            <th colspan = 2 class="text-center">Total</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center"><?= (!empty($model->regional_code)) ? 'AI' : 'Region' ; ?></th>
                                            <th>Total Students</th>
                                            <th>Total Subjects</th>
                                            <th>Total Students</th>
                                            <th>Total Subjects</th>
                                            <th>Total Students</th>
                                            <th>Total Subjects</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php 
                                        $i = 1; $total = 0; 
                                        $grSectotalStudent = 0;
                                        $grSectotalSubject = 0;
                                        $grSrSectotalStudent = 0;
                                        $grSrSectotalSubject = 0;
                                        $grtotalStudent = 0;
                                        $grtotalSubject = 0;
                                        foreach($reports as $report):
                                            $grSectotalStudent += $report['sec_total_student'];
                                            $grSectotalSubject += $report['sec_total_subject'];
                                            $grSrSectotalStudent += $report['sr_sec_total_student'];
                                            $grSrSectotalSubject += $report['sr_sec_total_subject'];
                                            $grtotalStudent += $report['total_student'];
                                            $grtotalSubject += $report['total_subject'];
                                            
                                        ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= (!empty($model->regional_code)) ? $report['code'] .'-'. $report['AIName'] : '<a style="color: #337ab7" href="?TmaReports[regional_code]=' . $report['regional_code'] . '">'. $report['regional_code'] .'-'. $report['RCName'] .'</a>' ?></td>
                                                    <td><?= $report['sec_total_student'] ?></td>
                                                    <td><?= $report['sec_total_subject'] ?></td>
                                                    <td><?= $report['sr_sec_total_student'] ?></td>
                                                    <td><?= $report['sr_sec_total_subject'] ?></td>
                                                    <td><?= $report['total_student'] ?></td>
                                                    <td><?= $report['total_subject'] ?></td>
                                                    
                                                </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                        <td colspan = 2 class="text-center">Grand Total</td>
                                        <td><?= $grSectotalStudent ?></td>
                                        <td><?= $grSectotalSubject ?></td>
                                        <td><?= $grSrSectotalStudent?></td>
                                        <td><?= $grSrSectotalSubject ?></td>
                                        <td><?= $grtotalStudent ?></td>
                                        <td><?= $grtotalSubject ?></td>
                                        </tr>
                                        <?php else:?>
                                            <tr><td colspan="5"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>
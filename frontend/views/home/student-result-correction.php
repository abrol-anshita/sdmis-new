<?php
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$correctionStatus = common\models\StudentResultCorrection::getStatus(); 
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">

                   <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">My Result Correction</div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper fees__wrapper">
                                        <div class="fees__wrapper__block">
                                             
                                            <div class="table-responsive">
                                                <table class="table table--customize table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Request Id</th>
                                                            <th>Title</th>
                                                            <th>Subject </th>
                                                            <th>Request Date </th>
                                                            <th> Status </th>
                                                            <th>Comments</th>
                                                            <th>Action</th> 
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      <?php $i = 0; foreach($corrections as $correction): $i++; ?>
                                                       <?php //echo "<pre>";print_r($correction);exit; ?>
                                                        <tr>
                                                            <td><?= $i ; ?></td>
                                                            
                                                            <td><?= $correction['request_id'] ?></td>
                                                            <td><?= $correction['title'] ?></td>
                                                            <td><?= $correction['subject_code'].'-'.$correction['name'] ?></td>
                                                           <td><?= date('d M Y H:i A',$correction['created_on']); ?></td>                             
                                                            <td><?= $correctionStatus[$correction['status']]; ?></td>     
                                                            <td><?= $correction['comments']; ?></td>
                                                            <td><?php echo Html::a('<i class="fa fa-file"></i>', yii\helpers\Url::toRoute(['/result-correction/result-correction-payment-receipt',  'receipt' => $correction['guid']]), [
                                                        'title' => Yii::t('yii', 'Print'),
                                                        'target' => '_blank',
                                                        'class' => 'icons__edit'
                                                        ]); ?></td>
                                                        </tr>
                                                        
                                                      <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
<!--                                            <div class="fees__wrapper__block--additional-text">Note : Msg Goes here</div>-->
                                        </div>
                                         
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div> 
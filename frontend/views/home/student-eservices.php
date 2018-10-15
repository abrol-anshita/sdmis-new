<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$eserviceStatus = common\models\StudentEservice::getStatus(); ?>
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">

                   <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">My E-Services</div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper fees__wrapper">
                                        <div class="fees__wrapper__block">
                                             
                                            <div class="table-responsive">
                                                <table class="table table--customize table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Title</th>
                                                            <th>Request Id</th>
                                                            <th>Previous Details </th>
                                                            <th>Updated Details</th>
                                                            <th> Status </th>
                                                            <th>Action</th> 
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      <?php $i = 0; foreach($eservices as $eservice): $i++; ?>
                                                        <tr>
                                                            <td><?= $i ; ?></td>
                                                            <td><?= $eservice['title'] ?></td>
                                                            <td><?= $eservice['request_id'] ?></td>
                                                            <td><?= $eservice['previous_details'] ?></td>
                                                            <td><?= $eservice['updated_details'] ?></td>
                                                            <td><?= $eserviceStatus[$eservice['status']]; ?></td>
                                                            <td><?php echo Html::a('<i class="fa fa-file"></i>', yii\helpers\Url::toRoute(['/eservice/duplicate-document-receipt',  'receipt' => $eservice['guid']]), [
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



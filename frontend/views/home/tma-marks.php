<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('TmaController.createUpdate()');

?>

<div class="container">
    <div class="row">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
            <div class="fullwidth">
                <a class="button blue pull-right small" style="margin-bottom: 15px;" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?> 
        <div class="col-lg-12">
            <div class="table-responsive scrolling ">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="25%"  style="text-align:center; vertical-align:middle; font-weight:bold;">STUDENT NAME</th>
                            <th width="25%" style="text-align:center; vertical-align:middle; font-weight:bold;">ENROLLMENT NO</th>
                            <th width="25%" style="text-align:center; font-weight:bold;"> SUBJECT NAME</th>
                            <th width="25%" style="text-align:center; font-weight:bold;">MEDIUM NAME</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                    <?php 
                        $studentName = $model->student->name;
                        $enrollment_no = $model->student->enrollment_no;
                        $subjectCode = $model->subject_code;
                        $subjectName = $model->subjectCode->name;
                        $mediumName = !empty($model->tmaMediumCode->name) ? $model->tmaMediumCode->name : '-';
                    
                    ?>
                        <td width="25%"  style="text-align:center; "><?= $studentName; ?></td>
                        <td width="25%" style="text-align:center;"><?= $enrollment_no;  ?></td>
                        <td width="25%" style="text-align:center;"><?= $subjectCode.'-'.$subjectName; ?></td>
                        <td width="25%" style="text-align:center;"><?= $mediumName; ?></td>
                    </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <?php 
                $cdnPath = !empty($model->tmaMedia->cdn_path) ? $model->tmaMedia->cdn_path : '';
            
            ?>
            <object data="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>#toolbar=0" type="application/pdf"  width="100%" height="700">
                alt : <a href="<?=Yii::$app->amazons3->getPrivateMediaUrl($cdnPath)?>">tma.pdf</a>
            </object>
        </div>
    </div>
    
    
    
</div>

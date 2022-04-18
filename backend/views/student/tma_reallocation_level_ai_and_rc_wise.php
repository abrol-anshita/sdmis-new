<?php

use common\models\Regional;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;


$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);
   
$this->registerJs('TmaAllocationController.createUpdate();');
?>
<?php

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'BlockDateForm',
            'action' => \yii\helpers\Url::toRoute(['tma-student-re-allocation-subject-list']),
            'method' => 'GET',
        ]);
?>
<section class="widget__wrapper">
    <div class="is__review-container">
           
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Please choose Re-Allocation Level to proceed </span>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field "><input type="radio" checked = true name="TmaReAllocationSearch[rc_level]" value="1" id="RC" > RC Wise </span>
                    
                </li>            
                <li>
                    <span class="is__review-section__list--field "><input type="radio" name="TmaReAllocationSearch[rc_level]" value="0" id="AI" > AI Wise </span>
                    
                </li>                
            </ul>           
        </div>

        <div class="row has-margin-top-20">
            <div class="col-md-12 col-xs-12">
                <div class="form-group">
                    <div class="grouping equal-button grouping__leftAligned">
                    <a href="" class="button grey small">Cancel</a>
                    
                    <?= \yii\helpers\Html::submitButton('Proceed', ['class' => 'button blue small pull-right', 'type' => 'submit']) ?>               
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php \yii\bootstrap\ActiveForm::end(); ?>






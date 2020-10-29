<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\StudentFee;
use common\models\AccountHead;
use common\models\caching\ModelCache;
?>

<?php

$studentFeeModels = StudentFee::findByAccountHeadCode(AccountHead::TYPE_REGISTRATION, [
            'studentId' => $students,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
?>
<?php

$form = ActiveForm::begin([
            'id' => 'ReviewDetailForm',
            'action' => Url::toRoute('payment/payu/bulk-payment'),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?php // if (!empty($studentFeeModels)): ?>
    <section class="widget__wrapper">
        <div class="is__review-container">
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?=Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div>
            <div class="is__review-section has-margin-top-20">
                <div class="is__review-section--title"><span class="text">Student Details</span>
                </div>
            </div>
        </div>
    </section>
<?php // endif; ?>
<?php ActiveForm::end(); ?>





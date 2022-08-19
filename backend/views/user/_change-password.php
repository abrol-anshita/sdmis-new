<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = "Change Password";
?>

<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Summary ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-basicBlock white adm-u-pad20_25">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
       <div class="form-grider design1">
           <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'password')->passwordInput([
                        'autofocus' => true,
                         'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                         'placeholder' => 'Password'
                          ])
                     ?>
                 </div>
            </div>
        </div>
        <div class="form-grider design1">
           <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                       $form->field($model, 'verifypassword')->passwordInput([
                        'autofocus' => true,
                         'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Verify Password'
                          ])->label('Verify Password')
                  ?>
                 </div>
            </div>
        </div>
        <div class="action-button">
            <div class="adm-c-button cml-10">
            <?= Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
              <a href="<?= Yii::$app->request->referrer; ?>" class="btn btn-dark  adm-u-pad15_22 mb-1 ">Cancel</a>
                   
            </div>
        </diV>
    </div>
 </div>


             
                                      
<?php ActiveForm::end(); ?>
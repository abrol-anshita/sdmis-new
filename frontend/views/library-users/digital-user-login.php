<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'User Authentication for Digital Library';
// $this->params['breadcrumbs'][] = $this->title;

?>
<?= $this->render('/layouts/partials/flash-message.php') ?>

<div class="login__main">
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title" style="text-align: center;">Digital Library</h3>
        <?= \yii\bootstrap\Html::a('Already Registered User', '/library-users/login',['class' => 'button blue button--small button--block button--radius','style' =>'text-align: center;']); ?>
        
        <?= \yii\bootstrap\Html::a('New User', '/library-users/register',['class' => 'button button--small button--block button--radius mt-3','style' =>'background:#acbd23 ; box-shadow: 0 4px 0 0 #8e9d1c; color: #fff;text-align: center;']); ?>
    </form>
</div>


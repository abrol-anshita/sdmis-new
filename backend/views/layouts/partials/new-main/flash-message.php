<?php
/**
 * @link http://www.ideoris.com.au
 * @copyright Copyright (c) 2016 Ideoris Pty Ltd.
 * @license http://www.yiiframework.com/license/
 * @version flash-message.php $26-04-2016 12:35:53$
 * 
 * @author Pawan Kumar <info@ideoris.com.au>
 */
?>
<?php foreach (Yii::$app->session->getAllFlashes() as $key => $message): ?>
  <div class="c-alerts  <?=($key === 'success') ? ' c-alerts-success' : 'c-alerts-danger' ?>  " role="alert">
         <p><?= $message ?></p>
         <div class="crossicon dismissNotification"><i class="fa fa-times" aria-hidden="true"></i></div>
  </div>
<?php endforeach; ?>
                        





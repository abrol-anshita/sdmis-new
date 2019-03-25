<div class="page-main-content">
   <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="msg__theme success">
                    <figure>
                        <img alt="icon" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/success.svg">
                    </figure>
                    <div class="error__theme__content">
                        <h2>Payment successfull</h2>
                        <p>Your transaction number is #<?php echo $transactionId ; ?> </p>

                    </div>
                    <div class="error__theme__action">
                        <a href="javascript:;"><i class="fa fa-home"></i> Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
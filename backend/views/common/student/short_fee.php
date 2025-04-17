<?php

echo $this->render('partials/_add-short-fee.php', [
    'model' => $model,
    'saved' => $saved,
    'backUrl' => $backUrl,
    'typeOnlyEservice' => $typeOnlyEservice
    ]);
?>

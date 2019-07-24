<?=
    $this->render('/payment/base-payment/payu-redirect.php', [
        'action' => $action,
        'paramList' => $paramList
    ]);
?>
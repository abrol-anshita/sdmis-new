<?=
    $this->render('/payment/base-payment/icici-redirect.php', [
        'action' => $action,
        'paramList' => $paramList
    ]);
?>
<?=
    $this->render('/payment/base-payment/sab-paisa-redirect.php', [
        'encData' => $encData,
        'clientCode' => $clientCode,
        'action' => $action,
    ]);
?>
<?=
$this->render('@frontend/views/registration/hall-ticket', [
    'studentModel' => $model,
    'examOnDemandModel' => $examOnDemandModel,
    'photo' => $photo,
    'qrAction' => '/student/qrcode'
]);
?>
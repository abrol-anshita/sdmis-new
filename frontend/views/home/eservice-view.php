<?=
$this->render('@backend/views/student-eservice/view.php', ['paymentDetails' => $paymentDetails,
                    'model' => $model,
                    'studentDocuments' => $studentDocuments,
                    'actionUrl' => $actionUrl,
                    'historyUrl' => $historyUrl,]);
?>
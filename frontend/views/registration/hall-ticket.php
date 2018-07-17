<?php	
//use Spipu\Html2Pdf\Html2Pdf;

echo $this->render('partials/_hall-ticket.php', ['student' => Yii::$app->student->identity, 'examOnDemandModel' => $examOnDemandModel]);
/*$content = ob_get_clean();

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
$html2pdf->pdf->SetTitle("Hall Ticket");
$html2pdf->output('hall-ticket.pdf');
ob_flush();
die;*/
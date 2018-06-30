<?php 
ob_start();
require __DIR__.'/html2pdf/vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;
$html2pdf = new Html2Pdf();
$html2pdf->writeHTML(file_get_contents("nios-id-card.php"));
$html2pdf->output();
ob_flush();
die;
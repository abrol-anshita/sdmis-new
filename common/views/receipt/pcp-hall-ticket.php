<?php

use common\models\Course;
use components\Security;


if (!empty($photo)) {
  $params['Photo'] = $photo;
}


$params = serialize($params);
$encrypt = Security::encrypt(Yii::$app->params['hashKey'], $params);
$params = $encrypt->getData();
?>
<link rel="stylesheet" type="text/css" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/hallticketprint.css" />

<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  /* CSS styling for before/after/avoid. */
  .before {
    page-break-before: always;
  }

  .after {
    page-break-after: always;
  }

  .avoid {
    page-break-inside: avoid;
  }

  /* .header-space,  .footer-space {
	height: 0px;
} */
  .header {
    position: relative;
    top: 0;
    width: 100%;
    background: #fff;
  }

  .footer {
    position: relative;
    bottom: 0;
    background: #fff;
    width: 100%;
    height: 42px;
    margin-top: 30px;
  }

  .content {
    padding-bottom: 100px;
    /* DIN A4 standard, Europe */
  }

  table {
    page-break-after: auto
  }

  tr {
    page-break-inside: avoid;
    page-break-after: auto
  }

  td {
    page-break-inside: avoid;
    page-break-after: auto
  }

  thead {
    display: table-header-group
  }

  tfoot {
    display: table-footer-group
  }

  img.icone {
    width: 122px;
    height: 157px;
    overflow: hidden;
  }

  img.sign {
    width: 50px;
    height: 43px;
    overflow: hidden;
  }

  .blueColor {
    background: #333280;
  }

  .orangeColor {
    background: #dd2a02;
  }

  .signature--img {
    height: 35px;
    max-width: 120px;
    overflow: hidden;
  }

  @media print {
    @page {
      size: A4;
      /* DIN A4 standard, Europe */
      margin: 2mm;
      padding-bottom: 100px;
    }

    table.dataview th.dataview-head span.edit-bt {
      display: none;
    }

    .header {
      position: fixed;
      top: 0;
      width: 100%;
      background: #fff;
    }

    .footer {
      position: fixed;
      bottom: 0;
      background: #fff;
      width: 100%;
    }

    .header-space {
      height: 170px;
    }

    .footer-space {
      height: 270px;
    }
  }
</style>
<page orientation="portrait" format="A4" margin="0" padding="0">
  <div class="header">
    <div style="width:710px; margin:auto;">
      <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
        <tr>
          <td width="100%" valign="top" align="left">
            <table style="width:100%;" cellspacing="0" cellpadding="0">
              <tr>
                <td style="width:20%;" valign="middle" align="left"></td>
                <td style="width:50%;" valign="middle" align="left"><img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" style="margin-left:10mm;" /></td>
                <td style="width:30%;" valign="middle" align="left"><img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/ajadi_hall_ticket.jpg" style="margin-left:10mm; height: 100px;" /></td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td width="100%" valign="top" align="left" style="padding-top:15px; padding-bottom:22px;">
            <table style="width:100%;" cellspacing="0" cellpadding="0">
              <tr>
                <td style="width:62%; text-align:right; color:#fff; font-size:11pt; padding: 10px 0px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"> Hall Ticket (PCP Batch)</td>
                <td style="width:38%; text-align:right; color:#fff; font-size:11pt; padding: 10px 15px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><?= date('d-F-Y h:m:s') ?></td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </div>
  </div>
  <table cellpadding="0" cellspacing="0" class="maintable marginauto maintable__v2">
    <thead>
      <tr>
        <td>
          <div class="header-space">&nbsp;</div>
        </td>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          <div class="content">
            <div style="width:710px; padding:10px;  margin:auto; margin-top:5mm; border:1px #000 solid;">
              <table style="width:100%;" cellspacing="0" cellpadding="0">
                <tr>
                  <td style="width:55%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Enrolment No</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;"><?= $modal->enrollment_no; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Candidate Name</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Father's Name</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->father_name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Mother's Name</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->mother_name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Course</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->courseCode->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Stream</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->streamCode->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Block</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->blockCode->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Academic Year</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->academicYearCode->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Study Centre</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->studyCenter->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Study Centre Address</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= ($modal->studyCenter->address1) . '' . ($modal->studyCenter->address2 ? $modal->studyCenter->address2 : '') . '' . ($modal->studyCenter->address3 ? $modal->studyCenter->address3 : '') . '' . ($modal->studyCenter->districtCode->name) . '' . ($modal->studyCenter->stateCode->name); ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">PCP Centre</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $modal->pcpCentre->name; ?></td>
                      </tr>
                      <tr>
                        <td valign="top" colspan="3">
                          <div style="height:3mm"></div>
                        </td>
                      </tr>
                      <tr>
                        <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">PCP Address</td>
                        <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                        <td valign="top" style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= ($modal->pcpCentre->address1) . '' . ($modal->pcpCentre->address2 ? $modal->pcpCentre->address2 : '') . '' . ($modal->pcpCentre->address3 ? $modal->pcpCentre->address3 : '') . '' . ($modal->pcpCentre->districtCode->name) . '' . ($modal->pcpCentre->stateCode->name); ?></td>
                      </tr>

                    </table>
                  </td>
                  <td style="width: 18%; background:#fff; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left"><img style="margin-bottom: 4px;" align="center" src="<?= yii\helpers\Url::toRoute([$qrAction, 'params' => $params]); ?>" /> <span style="font-size: 12px; font-weight: bold; padding-left:4px;">Do not fold or temper</span></td>
                  <td style="width:18%;  padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; color:#000;" align="center" valign="top">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td align="center" style="text-align:center; border:1mm #e3e3e3 solid;" width="100%"><img src="<?= $photo ?>" class="icone"></td>
                      </tr>
                      <?php if (empty($modal->existing_learner)): ?>
                        <tr>
                          <td align="center" style="text-align:center; border-left:1mm #e3e3e3 solid; padding-top:1mm; padding-bottom:1mm; border-right:1mm #e3e3e3 solid; border-bottom:1mm #e3e3e3 solid" width="100%"><img class="signature--img" src="<?= \common\models\StudentDocument::getStudentPhotoForAttendance($modal->id, ['type' => \common\models\StudentDocument::SIGNATURE]) ?>"></td>
                        </tr>
                      <?php endif; ?>
                    </table>
                  </td>
                </tr>
              </table>
              <?php if (!empty($list)): ?>
                <table>
                  <tr>
                    <td style="height:5mm">&nbsp;</td>
                  </tr>
                </table>
                <table cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                  <tr>
                    <td align="center" style="width:20%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Code & Name</td>
                    <td align="center" style="width:25%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold;">Tutor Name</td>
                    <td align="center" style="width:55%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:center;">PCP Dates</td>
                  </tr>
                  <?php
                  function date_sort($a, $b)
                  {
                    return strtotime($a) - strtotime($b);
                  }
                  ?>
                  <?php foreach ($list as $key => $item): ?>
                    <tr>
                      <?php
                      $arr = explode(',', $item->batchDates);

                      usort($arr, "date_sort");
                      $dates = implode(',', $arr);
                      ?>
                      <td align="center" style="font-size:11pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $item->pcpBatch->subjectCode->code . " - " . $item->pcpBatch->subjectCode->name; ?></td>
                      <td align="center" style="font-size:11pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;border-left: solid 0.264583333mm #000000;"><?= $item->tutor_name; ?></td>
                      <td align="center" style="font-size:11pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center; border-left: solid 0.264583333mm #000000;"><?= $dates ?></td>
                    </tr>
                  <?php endforeach; ?>
                </table>
              <?php else: ?>
                <table>
                  <tr>
                    <td>&nbsp;</td>
                  </tr>
                  <tr>
                    <td style="height:5mm">Please contact your PCP Centre for further details</td>
                  </tr>
                </table>
              <?php endif; ?>
              <table>
                <tr>
                  <td style="height:5mm">&nbsp;</td>
                </tr>
              </table>
              <table cellspacing="0" style="width:100%;">
                <tr>
                  <td valign="top" align="left" style="width:5%; font-size:8pt; padding:0mm; font-weight:bold;  text-align:center;">1. </td>
                  <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">For getting entry into the study centre, candidate must bring the original Identity Card issued by NIOS along with the PCP Hall Ticket and a valid photo identity proof like Aadhaar Card, Passport or PAN card etc. </td>
                </tr>
                <tr>
                  <td colspan="2" style="height: 6px;"></td>
                </tr>
                <tr>
                  <td valign="top" align="left" style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">2. </td>
                  <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The learners shall report at the study centre as per the PCP schedule (date and time) specified by the study centre.</td>
                </tr>
                <tr>
                  <td colspan="2" style="height: 6px;"></td>
                </tr>
                <tr>
                  <td valign="top" align="left" style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">3. </td>
                  <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The study centre and the learners should follow the COVID protocols as laid down by the States/UTs/Centre.</td>
                </tr>
                <tr>
                  <td colspan="2" style="height: 6px;"></td>
                </tr>
                <!-- <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">4. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold; line-height:150%;">At the time of entry into the exam centre, separate queue shall be formed for boys and girls and shall maintain social distance.</td>
              </tr>
              <tr>
                <td colspan="2" style="height: 6px;"></td>
              </tr>
              <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">5. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold;line-height:150%;">Learners must wear face mask and/or hand gloves. There is no restriction on carrying of hand sanitizer.</td>
              </tr>
              <tr>
                <td colspan="2" style="height: 6px;"></td>
              </tr>
              <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">6. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The learners are advised in their own interest to reach the exam centre sufficiently in advance so that they can be permitted inside the exam hall well in time. NIOS shall not be liable and not shall disregard its procedure for the candidates arriving late. Nor shall any extra time be afforded to such learners.</td>
              </tr>
              <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">7. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">At the entry of exam centre, the temperature of each learners shall be checked and in case of learner not meeting this requirement, he/she shall not be permitted to take examination on that day.</td>
              </tr>
              <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">8. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The learners must cooperate the invigilation staff while doing identity verification.</td>
              </tr> -->
                <!-- <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">9. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">On completion of exam, the candidates shall be permitted to move out in an orderly manner – One candidate at a time.</td>
              </tr>
              <tr>
                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">10. </td>
                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Examination shall commence at 2:00 PM. The candidates will not be allowed to appear in the exam if he/she reports after 2:30 PM.</td>
              </tr> -->
              </table>
              <table>
                <tr>
                  <td style="height:5mm">&nbsp;</td>
                </tr>
              </table>
              <table>
                <tr>
                  <td align="center" style="padding-bottom:2mm; text-align:center; font-size:13pt; font-weight:bold; color:#000"> Disclaimer </td>
                </tr>
                <tr>
                  <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">National Institute of Open Schooling (NIOS) is not responsible for any inadvertent error that may have crept in the PCP Hall Ticket. </td>
                </tr>
              </table>
            </div>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

</page>
<div class="buttonSection" style="width:100%; text-align:center;">
  <a href="javascript:;" class="print">Print</a>
</div>
<table>
  <tr>
    <td style="height:5mm">&nbsp;</td>
  </tr>
</table>
<div class="footer" style="width:100%; color:#fff; margin-top:5mm; font-size:11pt; padding: 10px 0px; background:#3e3e3e none repeat scroll 0 0 !important;">
  <div style=" margin:auto;">
    <table cellpadding="0" cellspacing="0" class="maintable marginauto maintable__v2">
      <tbody>
        <tr>
          <td style="color:#fff; text-align:center;" valign="middle">© 2021 The National Institute of Open Schooling. All Rights Reserved. </td>
        </tr>
      </tbody>
      <tfoot>
        <tr>
          <td>
            <div class="footer-space">&nbsp;</div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<?php if (!isset($excludeJS)):
  echo $this->render('/layouts/partials/_javascript.php');
endif;
?>
<script type="text/javascript">
  $('.print').on('click', function() {
    window.print();
  });
</script>
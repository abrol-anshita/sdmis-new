<?php
use common\models\StudentDocument;
$docParams = [
  'selectCols' => ['media.cdn_path', 'media.id AS mediaId', 'media.created_on'],
  'type' => StudentDocument::PHOTO,
  'joinMedia' => TRUE,
  'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = StudentDocument::findByStudentId($model->id, $docParams);
// print_r($data['CertificateData']['Performance']['Subjects']['Subject'][0]);die;
?>
<style>
#data-comparison-table td, #data-comparison-table th {
  border: 1px solid #ccc !important;  
}
</style>
<div class="modal-dialog" role="document" style="max-width: 75%;">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      <h4 class="modal-title"><i class="fa fa-check"></i> Student Result Data from DigiLocker</h4>
    </div>
    <div class="modal-body">
      <div class="table-responsive">
        <div class="u-generic__box design2">
          <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
              <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                  <div class="adm-c-sectionHeader__label__title fs16__medium">Personal Details</div>
                </div>
              </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
              <?php if(isset($data['IssuedTo']['Person']['Photo']) && is_string($data['IssuedTo']['Person']['Photo'])): ?>
              <li class="adm-c-readOnly__screen__container__list">
                  <!-- <div class="field-label">Board</div> -->
                  <div class="field-value">
                    <img width="225px" src="data:image/gif;base64,<?=($data['IssuedTo']['Person']['Photo'])?>" width="250px">
                  </div>
                </li>
                <?php endif;?>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Board</div>
                  <div class="field-value"><?=$data['IssuedBy']['Organization']['@attributes']['name']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Examination</div>
                  <div class="field-value"><?=$data['CertificateData']['Examination']['@attributes']['name']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">School</div>
                  <div class="field-value"><?=$data['CertificateData']['School']['@attributes']['name']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Roll Number</div>
                  <div class="field-value"><?=$data['@attributes']['number']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Name</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['name']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Father name</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['swd']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Mother name</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['motherName']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Date of Birth</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['dob']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Gender</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['gender']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Religion</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['religion']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Gender</div>
                  <div class="field-value"><?=$data['IssuedTo']['Person']['@attributes']['gender']?></div>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="u-generic__box design2">
          <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
              <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                  <div class="adm-c-sectionHeader__label__title fs16__medium">Result Details</div>
                </div>
              </div>
            </div>
            <table id="data-comparison-table" class="table table-striped">
              <thead>
                <tr>
                  <th>Subject Code</th>
                  <th>Subject Name</th>
                  <th>Theory</th>
                  <th>Internal Assessment/Practical</th>
                  <th>Total</th>
                  <th>Grade</th>
                </tr>
              </thead>
              <tbody>
                  <?php foreach($data['CertificateData']['Performance']['Subjects']['Subject'] as $subject): ?>
                    <tr>
                      <td><?=$subject['@attributes']['code']?></td>
                      <td><?=$subject['@attributes']['name']?></td>
                      <td><?=$subject['@attributes']['marksTheory']?></td>
                      <td><?=$subject['@attributes']['marksPractical']?></td>
                      <td><?=$subject['@attributes']['marksTotal']?></td>
                      <td><?=$subject['@attributes']['grade']?></td>
                    </tr>
                  <?php endforeach; ?>
              </tbody>
            </table>
            <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Total Marks</div>
                  <div class="field-value"><?=$data['CertificateData']['Performance']['@attributes']['marksTotal']?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Result</div>
                  <div class="field-value"><?=$data['CertificateData']['Performance']['@attributes']['result']?></div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="button blue" data-dismiss="modal" aria-label="Close">
      OK
      </button>
    </div>
  </div>
</div>
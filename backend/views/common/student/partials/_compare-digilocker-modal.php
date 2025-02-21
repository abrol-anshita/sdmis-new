<?php
use common\models\StudentDocument;
$docParams = [
  'selectCols' => ['media.cdn_path', 'media.id AS mediaId', 'media.created_on'],
  'type' => StudentDocument::PHOTO,
  'joinMedia' => TRUE,
  'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = StudentDocument::findByStudentId($model->id, $docParams);
// print_r($data);die;
?>
<style>
#data-comparison-table td, #data-comparison-table th {
  border: 1px solid #ccc !important;  
}
</style>
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      <h4 class="modal-title"><i class="fa fa-check"></i> Student data comparison with  DigiLocker</h4>
    </div>
    <div class="modal-body">
      <div class="table-responsive">
        <table id="data-comparison-table" class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Form Data</th>
              <th>Digi Locker Data</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Photo</td>
              <td style="text-align: center;">
                <?php foreach($studentDocuments as $studentDocument): ?>
                <img width="200px" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocument['cdn_path']) ?>">
                <?php endforeach; ?>
              </td>
              <td style="text-align: center;">
                <?php if(isset($data['IssuedTo']['Person']['Photo']) && is_string($data['IssuedTo']['Person']['Photo'])): ?>
                <img width="225px" src="data:image/gif;base64,<?=($data['IssuedTo']['Person']['Photo'])?>" width="250px">
                <?php endif;?>
              </td>
            </tr>
            <tr>
              <td>Name</td>
              <td><?=$model->name?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['name']?></td>
            </tr>
            <tr>
              <td>Father Name</td>
              <td><?=$model->father_name?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['swd']?></td>
            </tr>
            <tr>
              <td>Mother Name</td>
              <td><?=$model->mother_name?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['motherName']?></td>
            </tr>
            <tr>
              <td>Date of Birth</td>
              <td><?=date('d-m-Y', strtotime($model->date_of_birth))?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['dob']?></td>
            </tr>
            <tr>
              <td>Gender</td>
              <td><?=ucfirst($model->gender)?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['gender']?></td>
            </tr>
            <tr>
              <td>Religion</td>
              <td><?=\common\models\ListType::getListTypeName($model->religion_id)?></td>
              <td><?=$data['IssuedTo']['Person']['@attributes']['religion']?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="button blue" data-dismiss="modal" aria-label="Close">
      OK
      </button>
    </div>
  </div>
</div>
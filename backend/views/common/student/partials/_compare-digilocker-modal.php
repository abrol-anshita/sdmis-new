<?php
use common\models\StudentDocument;
$docParams = [
  'selectCols' => ['media.cdn_path', 'media.id AS mediaId', 'media.created_on'],
  'type' => StudentDocument::PHOTO,
  'joinMedia' => TRUE,
  'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = StudentDocument::findByStudentId($model->id, $docParams);
// print_r($data);
?>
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
        <table class="table table-striped">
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
              <td>
                <?php foreach($studentDocuments as $studentDocument): ?>
                <img src="data:image/gif;base64,<?=($studentDocument['cdn_path'])?>">
                <?php endforeach; ?>
              </td>
              <td>
                <?php if(isset($data['Photo']) && !empty($data['Photo'])): ?>
                <img src="data:image/gif;base64,<?=($data['Photo'])?>">
                <?php endif;?>
              </td>
            </tr>
            <tr>
              <td>Name</td>
              <td><?=$model->name?></td>
              <td><?=$data['name']?></td>
            </tr>
            <tr>
              <td>Father Name</td>
              <td><?=$model->father_name?></td>
              <td><?=$data['swd']?></td>
            </tr>
            <tr>
              <td>Mother Name</td>
              <td><?=$model->mother_name?></td>
              <td><?=$data['motherName']?></td>
            </tr>
            <tr>
              <td>Date of Birth</td>
              <td><?=$model->date_of_birth?></td>
              <td><?=$data['dob']?></td>
            </tr>
            <tr>
              <td>Gender</td>
              <td><?=$model->gender?></td>
              <td><?=$data['gender']?></td>
            </tr>
            <tr>
              <td>Religion</td>
              <td><?=\common\models\ListType::getListTypeName($model->religion_id)?></td>
              <td><?=$data['religion']?></td>
            </tr>
            <tr>
              <td>Phone</td>
              <td><?=$model->mobile_no?></td>
              <td><?=$data['phone']?></td>
            </tr>
            <tr>
              <td>Email</td>
              <td><?=$model->email?></td>
              <td><?=$data['email']?></td>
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
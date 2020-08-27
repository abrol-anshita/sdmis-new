<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Course;
use common\models\AcademicYear;
use common\models\Stream;
use common\models\Block;
use common\models\Subject;
use common\models\OndemandAwardMedia;
use components\exceptions\AppException;
use yii\web\UploadedFile;
use common\models\Media;

/**
 * Description of UploadAwardForm
 *
 * @author Nitish
 */
class UploadAwardForm extends Model
{
    /**
     * @var UploadedFile|Null file attribute
     */
    public $file;
    public $block_code;
    public $academic_year_code;
    
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['block_code', 'academic_year_code'], 'required'],
            [['file'], 'file', 'extensions' => ['dbf', 'DBF'], 'maxSize' => 10* 1024 * 1024, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
        ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $blockCode = $this->block_code;
            $this->file = UploadedFile::getInstance($this, 'file');
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            
            // checking content type
            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
            if (!$fileValidator->validate($this->file, $error)) {
                throw new \components\exceptions\AppException("Invalid file type.");
            }
            
            if ($this->file->saveAs($filePath)) {
                
                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($filePath)) {
                    @unlink($filePath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
                $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                
                if (empty($result['media'])) {
                    throw new AppException('Something went wrong while uploading file');
                } 
                $data = [
                    'academic_year_code' => $this->academic_year_code,
                    'block_code' => $this->block_code,
                    'media_id' => $result['media']['orig'],
                    'filename' => $result['fileName'],
                    'created_by' => Yii::$app->user->identity->id,
                    'modified_by' => Yii::$app->user->identity->id,
                ];
                $ondemandAwardMedia = new OndemandAwardMedia;
                $awardMediaId = $ondemandAwardMedia->saveRecord($data);
                $transaction->commit();
            }
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
    
    private function saveOnS3($fileName, $extension)
    {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }
    
    private function importRecords($mediaModel, $awardMediaId, $blockCode)
    {
        $uploadDir = Yii::getAlias('@backend') . "/web/uploads/temp";
        $imgAbsoluteLocalPath = $uploadDir . "/" . $mediaModel['filename'];
        \components\Helper::DownloadRemoteFile(Yii::$app->amazons3->getPrivateMediaUrl($mediaModel['cdn_path']), $imgAbsoluteLocalPath);
        $path = $imgAbsoluteLocalPath;
        
        $table = new \common\components\xbase\Table($path);
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        $successCount = 0;
        $failCount = 0;
        $col_count = count($columns);
        while ($record = $table->nextRecord()) {
            
            $rec['regional_code'] = str_replace('R', '1',$record->region );
            $rec['sub'] =  substr($record->sub, -3);
            $rec['exam_date'] =  $record->date;
            $rec['serial'] =  $record->serial;
            $rec['academic_year'] = $this->academic_year_code;    
            $rec['block_code'] = $blockCode;
            
            $subject_record = Subject::findByCode($rec['sub']);
            $courseCode = $subject_record['course_code'];
            if($courseCode == Course::SECONDARY && !in_array($blockCode, [Block::STREAM_3BLOCK_1_CODE, Block::STREAM_3BLOCK_2_CODE])){
                throw new \components\exceptions\AppException('subject doesn\'t match stream/block code');
            }
            if($courseCode == Course::SENIOR_SECONDARY && !in_array($blockCode, [Block::STREAM_4BLOCK_1_CODE, Block::STREAM_4BLOCK_2_CODE])){
                throw new \components\exceptions\AppException('subject doesn\'t match stream/block code');
            }      
            for($i = 4; $i <$col_count; $i++)
            {
                $rec['roll'] = $record->{$columns[$i]} ;

                $response  = \common\models\OndemandAward::saveRecord($rec);
                if($response == 1){
                    $successCount++;
                }else{
                    $failCount++;
                }
            }                                                   
        }
        
        $totalCount = $successCount + $failCount;
        
        $awardMediaModel = \common\models\OndemandAwardMedia::findById($awardMediaId);
        if(empty($awardMediaModel))
        {
            throw new \components\exceptions\AppException('something went wrong while importing');
        }
        
        $awardMediaModel->total_rows = $totalCount;
        $awardMediaModel->processed_rows = $totalCount;
        $awardMediaModel->success_rows = $successCount;
        $awardMediaModel->failed_rows = $failCount;
        
        if($awardMediaModel->save()){
            return true;
        }
    }
}

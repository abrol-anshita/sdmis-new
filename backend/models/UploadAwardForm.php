<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Course;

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
    
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['block_code'], 'integer'],
            [['file'], 'file', 'extensions' => ['dbf', 'DBF'], 'maxSize' => 10* 1024 * 1024, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
        ];
    }
    
    public function save()
    {
        $blockCode = $this->block_code;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $this->file = \yii\web\UploadedFile::getInstance($this, 'file');
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            if ($this->file->saveAs($filePath)) {
                $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                
                if (empty($result['media'])) {
                    throw new \components\exceptions\AppException('Something went wrong while uploading file');
                }
                $data = [
                    'media_id' => $result['media']['orig'],
                    'filename' => $result['fileName'],
//                    'created_by' => Yii::$app->user->identity->id,
//                    'modified_by' => Yii::$app->user->identity->id,
                ];
                $ondemandAwardMedia = new \common\models\OndemandAwardMedia;
                $awardMediaId = $ondemandAwardMedia->saveRecord($data);
                $mediaModel = \common\models\Media::findById($data['media_id']);
                $importRecords = $this->importRecords($mediaModel, $awardMediaId, $blockCode);
            }
            $transaction->commit();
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

        $model = new \common\models\Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }
    
    public function importRecords($mediaModel, $awardMediaId, $blockCode){
        
        $uploadDir = @Yii::getAlias('@result') . "/web/uploads/temp";
        $imgAbsoluteLocalPath = $uploadDir . "/" . $mediaModel['filename'];

        \components\Helper::DownloadRemoteFile($mediaModel['cdn_path'], $imgAbsoluteLocalPath);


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
            $rec['academic_year'] = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);    
            //$blockCode = 41; // post block_code here
            
            $subject_record = \common\models\Subject::findByCode($rec['sub']);
            $courseCode = $subject_record['course_code'];
            if($courseCode == Course::SECONDARY)
            {
                if ($blockCode != 31 or $blockCode != 32){
                    throw new \components\exceptions\AppException('subject doesn\'t match block ');
                }
            }
            if($courseCode == Course::SENIOR_SECONDARY)
            {
                if ($blockCode != 41 or $blockCode != 42){
                    throw new \components\exceptions\AppException('subject doesn\'t match block ');
                }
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
    
    
    
    
    
    
    public function actionCheckFile(){
        //phpinfo(); 
        
//        $file = fopen("http://backend.nios.com/uploads/temp/1587642851_AWD10.DBF","r");
//        echo fgets($file);
//        fclose($file);
//        
//        die;
        $path = \Yii::getAlias('@backend') . '/web/uploads/temp/1587642851_AWD10.DBF';
        //die($path);
        $table = new \common\components\xbase\Table($path);

        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);

        print_r($columns); 
//        $type = HallTicketCenter::TYPE_PRACTICAL;
//        $findColumn = 'cent_nox';
//        if (\yii\helpers\ArrayHelper::isIn($findColumn, $columns)) {
//            $type = HallTicketCenter::TYPE_THEORY;
//        }
        $i = 0;
        while ($record = $table->nextRecord()) {

          
            $i++;
           
//            $model = new HallTicketCenter;
//            $model->isNewRecord = TRUE;
//            if ($type == HallTicketCenter::TYPE_THEORY) {
//                $model->TYPE = HallTicketCenter::TYPE_THEORY;
                foreach ($columns as $column) {
                    echo $record->{$column}.'-';
                }
                break;
//            }
//            else {
//                $center = (string) $record->cent;
//                Yii::$app->db->createCommand("DELETE FROM hall_ticket_center WHERE CENT='$center'")->execute();
//
//                $model->TYPE = HallTicketCenter::TYPE_PRACTICAL;
//                foreach ($columns as $column) {
//                    $model->{strtoupper($column)} = (string) $record->{$column};
//                }
//            }                                                               
        }
        echo $i;

    }
}

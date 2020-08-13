<?php

namespace common\models;

use Yii;
use common\models\base\MediaProcess as BaseMediaProcess;
use Exception;

/**
 * Description of MediaProcess
 *
 * @author Nitish
 */
class MediaProcess extends BaseMediaProcess
{

    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const TYPE_PHOTO = 'Photo';
    const TYPE_SIGNATURE = 'Signature';
    
    public $schedulerJobError;
    
    const LIMIT = 500;

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['enrollmentNo'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no =:enrollmentNo', [':enrollmentNo' => $params['enrollmentNo']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        
         if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByEnrollmentNo($enrollmentNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNo' => $enrollmentNo], $params));
    }

    public static function findByStreamCode($streamCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['streamCode' => $streamCode], $params));
    }

    public static function findByBlockCode($blockCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['blockCode' => $blockCode], $params));
    }
    
    public function createSchedulerJob()
    {
        try {
            $params = [
                'selectCols' => 'media_process.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'limit' => self::LIMIT,
                'resultCount' => caching\ModelCache::RETURN_ALL
            ];

            $mediaProcessModel = self::findByParams($params);
            if ($mediaProcessModel == NULL) {
                return FALSE;
            }


            $mediaData = \yii\helpers\ArrayHelper::getColumn($mediaProcessModel, 'id');
            $beanstalkJobId = \common\models\BeanstalkJob::createMediaProcessSchedulerJob(['mediaResults' => $mediaData]);

            foreach ($mediaData as $mediaId) {

                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                        ], 'id=:id', [':id' => $mediaId]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Media Process Scheduler Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public function processImages($mediaResults)
    {
        if (empty($mediaResults)) {
            return false;
        }

        $s3Client = new \Aws\S3\S3Client(array(
            'credentials' => array(
                'key' => Yii::$app->params['amazons3.copymedia.key'],
                'secret' => Yii::$app->params['amazons3.copymedia.secret'],
            ),
            'region' =>Yii::$app->params['amazons3.copymedia.region'],
            'version' => 'latest'
        ));

        $destinationBucket = Yii::$app->params['amazons3.copymedia.bucket'];
        foreach ($mediaResults as $mediaId) {
            
            $mediaProcessModel = MediaProcess::findById($mediaId, ['resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT]);
            if (empty($mediaProcessModel)) {
                continue;
            }
            
            try {

                if (empty($mediaProcessModel->media_path) && $mediaProcessModel->type == self::TYPE_PHOTO) {
                    $cdnPath = $this->getExistingStudentPhoto($mediaProcessModel->student_id, $mediaProcessModel->type);
                    if (empty($cdnPath)) {
                        throw new Exception("We are looking photo doesn't exist on existing student bucket.");
                    }
                    $mediaProcessModel->media_path = $cdnPath;
                }

                if (empty($mediaProcessModel->media_path) && $mediaProcessModel->type == self::TYPE_SIGNATURE) {
                    $cdnPath = $this->getExistingStudentPhoto($mediaProcessModel->student_id, $mediaProcessModel->type);
                    if (empty($cdnPath)) {
                        throw new Exception("We are looking signature doesn't exist on existing student bucket.");
                    }
                    $mediaProcessModel->media_path = $cdnPath;
                }

                if (empty($mediaProcessModel->media_path)) {
                    throw new Exception("We are looking media path doesn't exist in our database.");
                }

                $enrollment = $mediaProcessModel->enrollment_no;
                $academicYear = $mediaProcessModel->academic_year_code;
                $stream = preg_replace('/\s+/', '', $mediaProcessModel->blockCode->streamCode->name);
                $block = preg_replace('/\s+/', '', $mediaProcessModel->blockCode->name);
                $course = preg_replace('/\s+/', '', $mediaProcessModel->courseCode->name);
                $type = $mediaProcessModel->type;
                $lot = $mediaProcessModel->lot;
                
                $destinationPath = 'sdmis/';
                if(!empty($lot)) {
                    $destinationPath .= $lot.'/';
                }
                
                $destinationPath .= $academicYear . "/" . $course . "/" . $stream . "/" . $block . "/" . $type . "/" . $enrollment . '.jpg';


                print_r($mediaProcessModel->media_path); die;

                $s3Results = $s3Client->copyObject([
                    'Bucket' => $destinationBucket,
                    'Key' => $destinationPath,
                    'CopySource' => $mediaProcessModel->media_path,
                ]);

                $mediaProcessModel->is_processed = self::IS_PROCESSED;
                if ($s3Results === false) {
                    $mediaProcessModel->is_processed = self::IS_PROCESSED_FAILED;
                }

                $mediaProcessModel->save(TRUE, ['is_processed', 'media_path']);
            }
            catch (\Exception $ex) {
                $mediaProcessModel->response_error = $ex->getMessage();
                $mediaProcessModel->is_processed = self::IS_PROCESSED_FAILED;
                $mediaProcessModel->save(TRUE, ['is_processed', 'response_error']);
            }
        }
        return true;
    }
    
    private function getExistingStudentPhoto($studentId, $type)
    {
        
        $studentPhoto = StudentDocument::getStudentPhotoForAttendance($studentId, [
               'type' => ($type == MediaProcess::TYPE_PHOTO) ? StudentDocument::PHOTO : StudentDocument::SIGNATURE,
               'returnPrivateUrl' => true
        ]);

        if(!$studentPhoto){
            return false;
        }
  
        \Yii::$app->set('amazons3', [
            'class' => 'components\AmazonS3',
        ]);

        $filePathInfo = pathinfo($studentPhoto);
        $localAbsFilePath = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'] . DIRECTORY_SEPARATOR . $filePathInfo['basename'];
        $s3object = Yii::$app->amazons3->getS3DocumentObject($studentPhoto, true);
      

        file_put_contents($localAbsFilePath, $s3object['Body']->getContents());
        
        Yii::$app->amazons3->bucket = Yii::$app->params['amazons3.bucket'];

        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => false,
            'studentId' => $studentId,
            'folder' => strtolower($type),
        ];
        $model = new \common\models\Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($localAbsFilePath, $options);
        if (!empty($awsResponse)) {
            $docType =  ($type == MediaProcess::TYPE_PHOTO) ? StudentDocument::PHOTO : StudentDocument::SIGNATURE;
            \common\models\StudentDocument::SaveDocument($studentId, $docType, $awsResponse['orig']);
            return $awsResponse['cdnPath'];
        }
        
        return false;
    }

}

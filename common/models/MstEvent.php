<?php

namespace common\models;

use Yii;
use common\models\base\MstEvent as BaseMstEvent;
use common\models\Media;

/**
 * Description of MstEvent
 */
class MstEvent extends BaseMstEvent
{
    public $file;

    const STUDENT_NOTIFICATION = 1;
    const CMS_NOTIFICATION = 2;
    const MARQUEE_NOTIFICATION = 3;
    const RESULT_NOTIFICATION = 4;

    public $cdnPath;
    public $mediaFileName;
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif','pdf'], 'maxSize' => 1024 * 1024],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on']
                ]
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','type','external_link','start_date','end_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'external_link' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'external_link' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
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

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.is_active =:status', [':status' => $params['status']]);
        }
        
        if(isset($params['joinMedia'])){

            if($params['joinMedia']=== true){
                $modelAQ->innerJoin('media', 'media.id = mst_event.media_id');
            }
            else{
                $modelAQ->{$params['joinMedia']}('media', 'media.id = mst_event.media_id');
            }
        }

        if (isset($params['startDate'])) {
            $modelAQ->andWhere('mst_event.created_on >= :startDate', [':startDate' => strtotime(date('Y-m-d H:i:s', strtotime($params['startDate'])))]);
        }

        if (isset($params['endDate'])) {
            $modelAQ->andWhere('mst_event.created_on <= :endDate', [':endDate' => strtotime(date('Y-m-d 23:59:59', strtotime($params['endDate'])))]);
        }

        if (isset($params['dateRange'])) {
            $modelAQ->andWhere('mst_event.start_date <= :currentDate', [':currentDate' => date('Y-m-d')]);
            $modelAQ->andWhere('mst_event.end_date >= :currentDate', [':currentDate' => date('Y-m-d')]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere('mst_event.type =:type', [':type' => $params['type']]);
        }

        // echo $modelAQ->createCommand()->rawSql; die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    public static function findByName($name, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['name' => $name], $params));
    }
    public static function findByMediaId($mediaId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediaId' => $mediaId], $params));
    }
    public static function findByStartDate($startDate, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['startDate' => $startDate], $params));
    }
    public static function findByEndDate($endDate, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['endDate' => $endDate], $params));
    }
    public static function findCurrentNews($type, $params=[])
    {

        $queryparams = [
            'selectCols' => 'mst_event.*, media.cdn_path',
            'joinMedia' => 'leftJoin',
            'dateRange'=> true, 'resultCount'=> 'all',
            'type' => $type,
            'orderBy'=>['created_on' => SORT_DESC]
        ];
        return self::findByParams(\yii\helpers\ArrayHelper::merge( $queryparams, $params));
        // return self::findByParams($params);
    }

    public static function getNotificationType()
    {
        return [
            self::STUDENT_NOTIFICATION => 'Student Notification',
            self::CMS_NOTIFICATION => 'CMS Notification',
            self::MARQUEE_NOTIFICATION => 'Marquee Notification',
            self::RESULT_NOTIFICATION => 'Result Notification',
            
        ];
    }
    
    public function saveMedia()
    {
        try {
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
                    throw new \components\exceptions\AppException('Something went wrong while uploading file');
                }
                return $result['media']['orig'];
            }
            return TRUE;
        }
        catch (\Exception $ex) {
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
    
    public static function getEventDropdown($mediaId = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => ['mst_event.external_link','media.cdn_path'],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'joinMedia' => true,
            'status' => caching\ModelCache::IS_ACTIVE_YES
        ];
        if(!empty($mediaId)){
            $queryParams['mediaId'] = $mediaId;
        }
        return self::findByParams($queryParams);
    }
}

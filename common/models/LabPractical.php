<?php

namespace common\models;

use Yii;
use common\models\base\LabPractical as BaseLabPractical;

/**
 * Description of VideoGallery
 *
 * @author Gaurvi
 */
class LabPractical extends BaseLabPractical
{
    const TYPE_VIDEO = 1;
    const TYPE_AUDIO = 2;
    const TYPE_PDF = 3;
    
    public $file;
    public $cdnPath;
    public $mediaFileName;
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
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
                'attributes' => ['title', 'url','course_code','medium_code','subject_code','type','is_chapter','is_active']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'url' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_chapter' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'url' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_chapter' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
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
            $modelAQ->innerJoin('media', 'media.id = lab_practical.media_id');
        }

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
    public static function findByMediaId($mediaId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediaId' => $mediaId], $params));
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
                    throw new AppException('Something went wrong while uploading file');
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
    
    public static function getLabPracticalDropdown($mediaId = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => ['media.cdn_path'],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'joinMedia' => true,
            'status' => caching\ModelCache::IS_ACTIVE_YES
        ];
        if(!empty($mediaId)){
            $queryParams['mediaId'] = $mediaId;
        }
        return self::findByParams($queryParams);
    }
    
    public static function getType()
    {
        return [
            self::TYPE_VIDEO => 'Video',
            self::TYPE_AUDIO => 'Audio',
            self::TYPE_PDF => 'PDF'
        ];
    }
}

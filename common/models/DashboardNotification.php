<?php

namespace common\models;

use Yii;
use common\models\base\DashboardNotification as BaseDashboardNotification;


/**
 * Description of DashboardNotification
 *
 * @author Jasbeer Singh
 */
class DashboardNotification extends BaseDashboardNotification
{
    /**
     * @inheritdoc
     */
    public $file;

    public function rules()
    {
        $baseRules = parent::rules();
        $fileRules = [
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif','pdf'], 'maxSize' => 1024 * 1024],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $fileRules);
    }

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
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
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['categoryId'])) {
            $modelAQ->andWhere($tableName . '.category_id =:categoryId', [':categoryId' => $params['categoryId']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();die;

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

    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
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

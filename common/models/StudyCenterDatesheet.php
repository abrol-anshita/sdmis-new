<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterDatesheet as BaseStudyCenterDatesheet;
use common\models\caching\ModelCache;

/**
 * Description of StudyCenterDatesheet
 *
 * @author Jasbeer Singh
 */
class StudyCenterDatesheet extends BaseStudyCenterDatesheet 
{

    public $datesheet_media; 

    public function rules()
    {
        return [
            // [['datesheet_media'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf']]
        ];
    }
    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['academic_year_code', 'study_center_id', 'stream_code', 'block_code', 'media_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'study_center_id' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'study_center_id' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    private static function findByParams($params = []) {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere(self::tableName() . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere(self::tableName() . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere(self::tableName() . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere(self::tableName() . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['regionalCenterCode'])) {
            $modelAQ->innerJoin('study_center', 'study_center.id = study_center_datesheet.study_center_id');
            $modelAQ->andWhere('study_center.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
        }
        if (isset($params['joinMedia'])) {
            $modelAQ->{$params['joinMedia']}('media', 'media.id = study_center_datesheet.media_id');
        }
        
        
        //var_dump($modelAQ->createCommand()->getRawSql());die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByStudyCenterId($studyCenterId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }

    public function uploadFile($file)
    {
        $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
        $fileName = time() . '_' . $file->name;
        $filePath = $uploadDir . '/' . $fileName;
        //saving the file to temporary folder
        if ($file->saveAs($filePath)) {

            $options = [
                'studyCenterDatesheetFile' => true,
                'folder' =>  \Yii::$app->params['amazons3.bucket.datesheet.dir']. '/' . date('Y/') . $this->block_code,
                'ProcessLocalFile' => true,
                'RenameFile' => true,
                'RenamePrefix' => StudyCenter::getCode($this->study_center_id)
            ];
            $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

            $model = new \common\models\Media;
            return $model->processLocalFileAndCreateNewMedia($filePath, $options);
        }

        return false;
    }

    public function uploadDocuments($subjectExpertId)
    {
        if (!empty($this->media)) {
            $this->media_id = $this->uploadFile($this->media)['orig'];
        }

        if (!empty($this->profile_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_PHOTO, $subjectExpertId, $this->profile_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_PHOTO])) {
                $this->addError('photo_media', 'Please upload principal photo.');
                return false;
            }
        }

        if (!empty($this->aadhaar_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_AADHAAR, $subjectExpertId, $this->aadhaar_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_AADHAAR])) {
                $this->addError('aadhaar_media', 'Please upload aadhaar.');
                return false;
            }
        }

        if (!empty($this->document_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_DOCUMENT, $subjectExpertId, $this->document_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_DOCUMENT])) {
                $this->addError('document_media', 'Please upload Highest Qualification Certificate.');
                return false;
            }
        }

        if (!empty($this->employment_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_EMPLOYMENT, $subjectExpertId, $this->employment_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT])) {
                $this->addError('employment_media', 'Please upload Last Employment media.');
                return false;
            }
        }

        return true;

    }
    
}

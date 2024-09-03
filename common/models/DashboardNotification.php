<?php

namespace common\models;

use Yii;
use common\models\base\DashboardNotification as BaseDashboardNotification;
use common\models\base\DashboardNotificationDetail;
use common\models\caching\ModelCache;
use Exception;
use yii\console\ExitCode;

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
    const TYPE_REGIONAL = 1;
    const TYPE_AI = 2;
    const TYPE_AVI = 3;
    const TYPE_AA = 4;
    const TYPE_STUDENT = 5;

    public $file;
    public $regional;
    public $ai;
    public $avi;
    public $aa;
    public $academicYearCode;
    public $streamCode;
    public $blockCode;
    public $courseCode;
    public $applicationStatus;
    public $payStatus;

    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif','pdf'], 'maxSize' => 1024 * 1024],
            ['regional', 'required', 'when' => function($model) {
                return $model->type == self::TYPE_REGIONAL;
            }, 'whenClient' => "function (attribute, value) {
                return $('#dashboardnotification-type').val() == 1;
            }"],
            ['ai', 'required', 'when' => function($model) {
                return $model->type == self::TYPE_AI;
            }, 'whenClient' => "function (attribute, value) {
                return $('#dashboardnotification-type').val() == 2;
            }"],
            ['avi', 'required', 'when' => function($model) {
                return $model->type == self::TYPE_AVI;
            }, 'whenClient' => "function (attribute, value) {
                return $('#dashboardnotification-type').val() == 3;
            }"],
            ['aa', 'required', 'when' => function($model) {
                return $model->type == self::TYPE_AA;
            }, 'whenClient' => "function (attribute, value) {
                return $('#dashboardnotification-type').val() == 4;
            }"],
            [['academicYearCode', 'streamCode', 'blockCode', 'courseCode', 'applicationStatus', 'payStatus'], 'required', 'when' => function($model) {
                return $model->type == self::TYPE_STUDENT;
            }, 'whenClient' => "function (attribute, value) {
                return $('#dashboardnotification-type').val() == 5;
            }"]
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['category_id','type','title','media_id','external_link','start_date','end_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'category_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'title' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'external_link' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'category_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'title' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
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

    public static function getNotificationTypeDropDown() {
        if (Yii::$app->user->hasAdminRole()) {
            return [
                self::TYPE_REGIONAL => 'Regional',
                self::TYPE_AI => 'AI',
                self::TYPE_AVI => 'AVI',
                self::TYPE_AA => 'AA',
                self::TYPE_STUDENT => 'Student',
            ];
        } elseif (Yii::$app->user->hasRegionalCenterRole()) {
            return [
                self::TYPE_AI => 'AI',
                self::TYPE_AVI => 'AVI',
                self::TYPE_AA => 'AA',
                self::TYPE_STUDENT => 'Student',
            ];
        } elseif (Yii::$app->user->hasStudyCenterRole()) {
            return [
                self::TYPE_STUDENT => 'Student',
            ];
        }        
    }

    public function saveNotificationDetails() {
        DashboardNotificationDetail::deleteAll(['notification_id' => $this->id]);  
        if ($this->type == self::TYPE_REGIONAL) {
            foreach($this->regional as $regionalCode) {
                $dashboardNotificationDetailModel = new DashboardNotificationDetail();
                $dashboardNotificationDetailModel->notification_id = $this->id;
                $dashboardNotificationDetailModel->reference_type = self::TYPE_REGIONAL;
                $dashboardNotificationDetailModel->reference_id = $regionalCode;
                $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
                if(!$dashboardNotificationDetailModel->save()) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::TYPE_AI) {
            foreach($this->ai as $aiCode) {
                $dashboardNotificationDetailModel = new DashboardNotificationDetail();
                $dashboardNotificationDetailModel->notification_id = $this->id;
                $dashboardNotificationDetailModel->reference_type = self::TYPE_AI;
                $dashboardNotificationDetailModel->reference_id = $aiCode;
                $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
                if(!$dashboardNotificationDetailModel->save()) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::TYPE_AA) {
            foreach($this->aa as $aaCode) {
                $dashboardNotificationDetailModel = new DashboardNotificationDetail();
                $dashboardNotificationDetailModel->notification_id = $this->id;
                $dashboardNotificationDetailModel->reference_type = self::TYPE_AA;
                $dashboardNotificationDetailModel->reference_id = $aaCode;
                $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
                if(!$dashboardNotificationDetailModel->save()) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::TYPE_AVI) {
            foreach($this->avi as $aviCode) {
                $dashboardNotificationDetailModel = new DashboardNotificationDetail();
                $dashboardNotificationDetailModel->notification_id = $this->id;
                $dashboardNotificationDetailModel->reference_type = self::TYPE_AVI;
                $dashboardNotificationDetailModel->reference_id = $aviCode;
                $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
                if(!$dashboardNotificationDetailModel->save()) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::TYPE_STUDENT) {
            $dashboardNotificationDetailModel = new DashboardNotificationDetail();
            $dashboardNotificationDetailModel->notification_id = $this->id;
            $dashboardNotificationDetailModel->reference_type = self::TYPE_STUDENT;
            $dashboardNotificationDetailModel->reference_id = 0;
            $dashboardNotificationDetailModel->academic_year_code = $this->academicYearCode;
            $dashboardNotificationDetailModel->stream_code = $this->streamCode;
            $dashboardNotificationDetailModel->block_code = $this->blockCode;
            $dashboardNotificationDetailModel->course_code = $this->courseCode;
            $dashboardNotificationDetailModel->application_status = $this->applicationStatus;
            $dashboardNotificationDetailModel->pay_status = $this->payStatus;
            $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
            if(!$dashboardNotificationDetailModel->save()) {
                return false;
            }
            return true;
        }
    }

    public function loadDetails() {        
        foreach($this->dashboardNotificationDetails as $dashboardNotificationDetail) {
            if ($this->type == self::TYPE_REGIONAL) {
                $this->regional[] = $dashboardNotificationDetail->reference_id;
            } elseif ($this->type == self::TYPE_AI) {
                $this->ai[] = $dashboardNotificationDetail->reference_id;
            } elseif ($this->type == self::TYPE_AA) {
                $this->aa[] = $dashboardNotificationDetail->reference_id;
            } elseif ($this->type == self::TYPE_AVI) {
                $this->avi[] = $dashboardNotificationDetail->reference_id;
            } elseif ($this->type == self::TYPE_STUDENT) {
                $this->streamCode = $dashboardNotificationDetail->stream_code;
                $this->blockCode = $dashboardNotificationDetail->block_code;
                $this->courseCode = $dashboardNotificationDetail->course_code;
                $this->applicationStatus = $dashboardNotificationDetail->application_status;
                $this->payStatus = $dashboardNotificationDetail->pay_status;
            }
        }
    }

    public static function saveStudyCenterMonthlyRenewalReminder($studyCenter) 
    {
        try {
            $listType = ListType::findByListType(ListType::DASH_NOTIFICATION, ['resultCount' => ModelCache::RETURN_ONE]);
        
            $dashboardNotification = new DashboardNotification();
            $dashboardNotification->category_id = $listType['id'];

            if ($studyCenter['category'] == StudyCenter::CATEGORY_ACADEMIC) {
                $dashboardNotification->type = self::TYPE_AI;
                $dashboardNotification->ai = [$studyCenter['id']];
            } elseif ($studyCenter['category'] == StudyCenter::CATEGORY_VOCATIONAL) {
                $dashboardNotification->type = self::TYPE_AVI;
            } elseif ($studyCenter['category'] == StudyCenter::CATEGORY_OBE) {
                $dashboardNotification->type = self::TYPE_AA;
            }
            $dashboardNotification->title = 'Dear Study Centre, Your renewal fee is pending on ' . date('d-M-Y') . '. You are requested to pay the renewal fee on or before date ' . date('d-M-Y') . ' from your dashboard on the NIOS portal. Late fee will be charged as per norms after the due date.';
            $dashboardNotification->start_date = date('Y-m-d');
            $dashboardNotification->end_date = date('Y-m-d', strtotime('+30 days'));
            $dashboardNotification->external_link = Yii::$app->params['adminDomain'].'/modules/study-center/renewal';
            // print_r($dashboardNotification); die;
            if ($dashboardNotification->save()) {
                $dashboardNotificationDetailModel = new DashboardNotificationDetail();
                $dashboardNotificationDetailModel->notification_id = $dashboardNotification->id;
                $dashboardNotificationDetailModel->reference_type = $dashboardNotification->type;
                $dashboardNotificationDetailModel->reference_id = $studyCenter['id'];
                $dashboardNotificationDetailModel->created_by = Yii::$app->user->id;
                if(!$dashboardNotificationDetailModel->save()) {
                    return false;
                }
                return true;
            }
            return false;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        
    }
}

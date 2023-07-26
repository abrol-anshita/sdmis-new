<?php

namespace common\models;

use Yii;
use common\models\base\LogStudentResultCorrection as BaseLogStudentResultCorrection;

/**
 * @author Gaurvi Jain
 */
class LogStudentResultCorrection extends BaseLogStudentResultCorrection
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
    
    public static function primaryKey()
    {
        return [
            'student_result_correction_id', 'application_status'
        ];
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['application_type', 'device_type', 'comments', 'ip_address', 'useragent']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'application_type' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'application_type' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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

        if (isset($params['studentResultCorrectionId'])) {
            $modelAQ->andWhere($tableName . '.student_result_correction_id =:studentResultCorrectionId', [':studentResultCorrectionId' => $params['studentResultCorrectionId']]);
        }
        
        if (isset($params['studentResultCorrectionDocumentId'])) {
            $modelAQ->andWhere($tableName . '.student_result_correction_document_id =:studentResultCorrectionDocumentId', [':studentResultCorrectionDocumentId' => $params['studentResultCorrectionDocumentId']]);
        }
        
        if (isset($params['joinStudentResultCorrectionDocument'])) {
            $modelAQ->innerJoin('student_result_correction_document', 'student_result_correction_document.id = student_result_correction_document.student_result_correction_document_id');
        }

        if (isset($params['applicationStatus'])) {
            $modelAQ->andWhere($tableName . '.application_status =:applicationStatus', [':applicationStatus' => $params['applicationStatus']]);
        }
        
        if (isset($params['applicationType'])) {
            $modelAQ->andWhere($tableName . '.application_type =:applicationType', [':applicationType' => $params['applicationType']]);
        }
        if (isset($params['userBy'])) {
            $modelAQ->andWhere($tableName . '.user_by =:userBy', [':userBy' => $params['userBy']]);
        }
        if (isset($params['deviceType'])) {
            $modelAQ->andWhere($tableName . '.device_type =:deviceType', [':deviceType' => $params['deviceType']]);
        }
        
        if (isset($params['joinStudentResultCorrection'])) {
            $modelAQ->innerJoin('student_result_correction', 'log_student_result_correction.student_result_correction_id = student_result_correction.id');
            if (array_key_exists('existingLearner', $params)) {
                $modelAQ->andWhere('student' . '.existing_learner =:existingLearner', [':existingLearner' => $params['existingLearner']]);
            }
            if (isset($params['academicYearCode'])) {
                $modelAQ->andWhere('student' . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
            }else{
                $modelAQ->andWhere('student' . '.academic_year_code >=:academicYearCode', [':academicYearCode' => \common\models\AcademicYear::ACADEMIC_YEAR_2018]);
            }
            if (isset($params['regionalCenterCode'])) {
                $modelAQ->andWhere('student' . '.regional_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
            }
            if (isset($params['referenceNo'])) {
                $modelAQ->andWhere('student' . '.reference_no =:referenceNo', [':referenceNo' => $params['referenceNo']]);
            }
            if (isset($params['enrollmentNo'])) {
                $modelAQ->andWhere('student' . '.enrollment_no =:enrollmentNo', [':enrollmentNo' => $params['enrollmentNo']]);
            }
            if (isset($params['streamCode'])) {
                $modelAQ->andWhere('student' . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
            }
            if (isset($params['blockCode'])) {
                $modelAQ->andWhere('student' . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
            }
        }
        
        if (isset($params['joinUser'])) {
            $modelAQ->innerJoin('user', 'user.id = log_student_result_correction.user_by');
        }
        
        if (isset($params['joinRole'])) {
            $modelAQ->innerJoin('role', 'role.id = user.role_id');
            if (isset($params['roleId'])) {
                $modelAQ->andWhere('role' . '.id =:roleId', [':roleId' => $params['roleId']]);
            }
        }
        
        if(isset($params['fromDate'])){
            $fromDate = strtotime($params['fromDate']);
            $modelAQ->andWhere('log_student_result_correction.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }
        
        if(isset($params['toDate'])){
            $toDate = strtotime($params['toDate']);
            $modelAQ->andWhere('log_student_result_correction.created_on <= :toDate', [':toDate' => $toDate]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `log_student_result_correction`.* FROM `log_student_result_correction`'){
            throw new \components\exceptions\AppException('LogStudentResultCorrection Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    
    public static function findByStudentResultCorrectionId($studentResultCorrectionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentResultCorrectionId' => $studentResultCorrectionId],$params));
    }
    
    public static function findByApplicationStatus($applicationStatus, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['applicationStatus' => $applicationStatus], $params));
    }
    /**
     * Save Action Log 
     * @param type $data
     * @return boolean
     * @throws \common\models\Exception
     */
    public function saveLog($data)
    {
        try {
            $params = \yii\helpers\ArrayHelper::merge($data, [
                        'ip_address' => \components\Helper::GetUserIp(),
                        'device_type' => self::getDeviceType(),
                        'useragent' => Yii::$app->mobileDetect->getUserAgent()
            ]);

            $model = new LogStudentResultCorrection;
            $model->isNewRecord = TRUE;
            $model->setAttributes($params);
            if ($model->save()) {
                return $model->student_result_correction_id;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return false;
    }

    /**
     * Get the device type via mobileDetect component.
     * @return type
     */
    public static function getDeviceType()
    {
        if (Yii::$app->mobileDetect->isMobile()) {
            return self::MOBILE_DEVICE;
        }
        else if (Yii::$app->mobileDetect->isTablet()) {
            return self::TAB_DEVICE;
        }
        else {
            return self::DESKTOP_DEVICE;
        }
    }
    
    /**
     * Get the device type via mobileDetect component.
     * @return type
     */
    public static function getDeviceTypeDropDown()
    {
        return [
            self::MOBILE_DEVICE => 'Mobile',
            self::TAB_DEVICE => 'Tab',
            self::DESKTOP_DEVICE => 'Desktop',
        ];
    }
    
    public static function getUserActivityData($params)
    {
        $queryParams = [
            'selectCols' => [
                'student.`academic_year_code`',
                'student.`regional_code`', 
                'student.`stream_code`',
                'student.`block_code`', 
                'user.username user_name',
                'role.`name` role_name',
                new \yii\db\Expression('COUNT(CASE WHEN log_student_result_correction.`application_status` = 2 THEN log_student_result_correction.`student_result_correction_id` END) assigned'),
                new \yii\db\Expression('COUNT(CASE WHEN log_student_result_correction.`application_status` = 1 THEN log_student_result_correction.`student_result_correction_id` END) verified'),
                new \yii\db\Expression('COUNT(CASE WHEN log_student_result_correction.`application_status` = 0 THEN log_student_result_correction.`student_result_correction_id` END) pending'),
            ],
            'joinStudent' => true,
            'joinUser' => true,
            'joinRole' => true,
            'groupBy' => [
                'student.`academic_year_code`',
                'student.`regional_code`', 
                'student.`stream_code`',
                'student.`block_code`', 
                'user.username',
                'role.`name`'
            ],
            'orderBy' => [
                'student.regional_code' => SORT_ASC,
                'student.academic_year_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'student.block_code' => SORT_ASC,
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        
        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    public static function getDocumentComments($studentresultcorrectionId = NULL, $params = [])
    {
        $data = [];
        if(empty($studentresultcorrectionId)){
            return $data;
        }
        
        $postParams = [
            'studentresultcorrectionId' => $studentresultcorrectionId,
            'orderBy' => ['student_result_correction_id' => SORT_DESC]
        ];
        
        if(!empty($params['studentResultCorrectionDocumentId'])){
            $postParams['studentResultCorrectionDocumentId'] = $params['studentResultCorrectionDocumentId'];
        }
        $modelData = self::findByParams($postParams);
        if(empty($modelData)){
            return $data;
        }
        $data[$modelData['student_result_correction_document_id']] = $modelData['comments'];
        
        return $data;
    }
}


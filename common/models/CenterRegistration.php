<?php

namespace common\models;
use components\Security;

use Yii;
use common\models\base\CenterRegistration as BaseCenterRegistration;

/**
 * Description of CenterRegistration
 *
 * @author Amit Handa
 */
class CenterRegistration extends BaseCenterRegistration
{
    const CENTER_TYPE_STUDY = 'Study_center';
    const CENTER_TYPE_EXAM = 'Exam_center';
    
    const CATEGORY_ACADEMIC = 1;
    const CATEGORY_VOCATIONAL = 2;
    const CATEGORY_OBC = 3;
    
    const TYPE_IS_JAIL = 1;
    const TYPE_IS_NEPIA = 2;
    const TYPE_IS_SPQEM = 3;
    const TYPE_IS_MINORITY = 4;
    const TYPE_IS_SAIED = 5;
    const TYPE_IS_GENERAL = 6;
    
    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const GENDER_BOTH = 3;
    
    const COMMAND_ID_KOLKATA = 1;
    const COMMAND_ID_CHANDIGARH = 2;
    const COMMAND_ID_ALLAHABAD = 3;
    const COMMAND_ID_PUNE = 4;
    const COMMAND_ID_CHD = 5;
    const COMMAND_ID_JAIPUR = 6;
    
    const SCHOOL_LEVEL_SECONDARY = 1;
    const SCHOOL_LEVEL_SENIOR_SECONDARY = 2;
    const SCHOOL_LEVEL_BOTH = 3;
    
    const AFFILIATION_LEVEL_SECONDARY = 1;
    const AFFILIATION_LEVEL_SENIOR_SECONDARY = 2;
    
    const AFFILIATION_TYPE_Permanent = 1;
    const AFFILIATION_TYPE_SENIOR_Temporary = 2;

    /**
     * @inheritdoc
     */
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
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['emailId'])) {
            $modelAQ->andWhere($tableName . '.email =:emailId', [':emailId' => $params['emailId']]);
        }
        
        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName . '.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByUsername($username, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['emailId' => $username], $params));
    }
    
    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }
    
    public static function getStudyCenterRegistrationDropdown($courseCode = NULL, $params =[])
    {
        $queryParams = [
            'selectCols' => [
                'medium.code', 'medium.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all'
        ];
        if(!empty($courseCode)) {
          $queryParams['courseCode'] = $courseCode;
        }
        $mediumModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($mediumModel !== NULL) {
            foreach ($mediumModel as $value) {
                $list[$value['code']] = $value['name'];
            }
        }
       
        return $list;
    }
    
    public static function getName($code, $params = [])
    {
        $data = self::findByCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }
}

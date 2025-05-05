<?php

namespace common\models;

use Yii;
use common\models\base\AcademicYear as BaseAcademicYear;

/**
 * Description of AcademicYear
 *
 * @author Azam
 */
class AcademicYear extends BaseAcademicYear
{
    const ACADEMIC_YEAR_2001 = 2001;
    const ACADEMIC_YEAR_2017 = 2017;
    const ACADEMIC_YEAR_2018 = 2018;
    const ACADEMIC_YEAR_2019 = 2019;
    const ACADEMIC_YEAR_2020 = 2020;
    const ACADEMIC_YEAR_2021 = 2021;
    const ACADEMIC_YEAR_2022 = 2022;
    const ACADEMIC_YEAR_2023 = 2023;
    const ACADEMIC_YEAR_2024 = 2024;
    const ACADEMIC_YEAR_2025 = 2025;

    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            ['from_date', 'validateDates'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    public function validateDates()
    {
        $fromData = new \DateTime($this->from_date);
        $toData = new \DateTime($this->to_date);
        if ($fromData > $toData) {
            $this->addError('from_date', 'Please give correct From and To dates');
            $this->addError('to_date', 'Please give correct From and To dates');
        }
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','code','from_date','to_date','is_allow_filter','is_active']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'from_date' => 'cleanEncodeUTF8',
                        'to_date' => 'cleanEncodeUTF8',
                        'is_allow_filter' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'from_date' => 'cleanEncodeUTF8',
                        'to_date' => 'cleanEncodeUTF8',
                        'is_allow_filter' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    public function beforeSave($insert)
    {
        $fromData = new \DateTime($this->from_date);
        $toData = new \DateTime($this->to_date);
        if ($fromData > $toData) {
            throw new \components\exceptions\AppException('from date can not be greater than to date');
        }

        return parent::beforeSave($insert);
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['isAllowFilter'])) {
            $modelAQ->andWhere($tableName . '.is_allow_filter =:isAllowFilter', [':isAllowFilter' => $params['isAllowFilter']]);
        }
        
        if (isset($params['currentCode'])) {
            $modelAQ->andWhere($tableName . '.code <=:currentCode', [':currentCode' => $params['currentCode']]);
        }
        
        if (isset($params['isActive'])) {
            $modelAQ->andWhere($tableName . '.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
        if (isset($params['startCode'])) {
            $modelAQ->andWhere($tableName . '.code >=:startCode', [':startCode' => $params['startCode']]);
        }
        // echo $modelAQ->createCommand()->getRawSql(); die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getAcademicYearDropdown($params = [])
    {
        
        if(!isset($params['disallowStatus'])) {
            $params['status'] = caching\ModelCache::IS_ACTIVE_YES;
        }
        
        $params['forceCache'] = true;
        $academicYearModel = self::findByParams(\yii\helpers\ArrayHelper::merge([
                            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                            'resultCount' => caching\ModelCache::RETURN_ALL
                                ], $params));

        $academicYearArr = [];
        foreach ($academicYearModel as $academicYear) {
            $academicYearArr[$academicYear['code']] = $academicYear['name'];
            if($academicYear['is_active'] == caching\ModelCache::IS_ACTIVE_YES){
                break;
            }
        }
      
        return $academicYearArr;
        
    }

    public static function getActiveAcademicYearCode($streamCode)
    {
        $blockDate = Block::getActiveBlockDate($streamCode);
        return !empty($blockDate) ? $blockDate['academic_year_code'] : date('Y');
    }
    
    public static function findOngoingAcademicYear()
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['status' => caching\ModelCache::IS_ACTIVE_YES], ['orderBy' => ['code' => SORT_DESC]]));
    }
    
   
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
    public static function getAllAcademicYears($params = [], $currentCode = null)
    {
        if($currentCode){
            $params['currentCode'] = $currentCode;
        } else {
            $params['currentCode'] = AcademicYear::getActiveAcademicYearCode($params['streamCode']);
        
            if(isset($params['currentActive']) && $params['currentActive'] == true){
            $params['currentCode'] = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE); 
            }
        }
        $academicYearModel = self::findByParams(\yii\helpers\ArrayHelper::merge([
                            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                            'resultCount' => caching\ModelCache::RETURN_ALL
                                ], $params));

        $academicYearArr = [];
        foreach ($academicYearModel as $academicYear) {
            $academicYearArr[$academicYear['code']] = $academicYear['name'];
        }

        return $academicYearArr;
    }
    
    public static function getAcademicYearsForFilter($params = [])
    {
        $params['isAllowFilter'] = caching\ModelCache::IS_ACTIVE_YES;
        $params['forceCache'] = true;
        $academicYearModel = self::findByParams(\yii\helpers\ArrayHelper::merge([
                            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                            'resultCount' => caching\ModelCache::RETURN_ALL,
                            'orderBy' => ['name' => SORT_DESC]
                        ], $params));

        $academicYearArr = [];
        foreach ($academicYearModel as $academicYear) {
            $academicYearArr[$academicYear['code']] = $academicYear['name'];
        }

        return $academicYearArr;
    } 
    
    public static function getAcademicYears($params = [])
    {
        $params['isAllowFilter'] = caching\ModelCache::IS_ACTIVE_YES;
        $params['forceCache'] = true;
        $academicYearModel = self::findByParams(\yii\helpers\ArrayHelper::merge([
                            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                            'resultCount' => caching\ModelCache::RETURN_ALL,
                        ], $params));

        $academicYearArr = [];
        foreach ($academicYearModel as $academicYear) {
            $academicYearArr[$academicYear['code']] = $academicYear['code'];
        }
        return $academicYearArr;
    }   

    public static function getYear($descOrder = false)
    {
        $year = [];
        for ($i = 1970; $i<= date('Y'); $i++)
        {
            $year[$i] = $i;
        }

        if ($descOrder) {
            krsort($year);
        }

        return $year;
    }
}

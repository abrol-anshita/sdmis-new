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
    const ACADEMIC_YEAR_2018 = 2018;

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

        if (isset($params['isAllowFilter'])) {
            $modelAQ->andWhere($tableName . '.is_allow_filter =:isAllowFilter', [':isAllowFilter' => $params['isAllowFilter']]);
        }
        
        if (isset($params['currentCode'])) {
            $modelAQ->andWhere($tableName . '.code <=:currentCode', [':currentCode' => $params['currentCode']]);
        }
        
        if (isset($params['isAllowFilter'])) {
            $modelAQ->andWhere($tableName . '.is_allow_filter =:isAllowFilter', [':isAllowFilter' => $params['isAllowFilter']]);
        }
        
        if (isset($params['startCode'])) {
            $modelAQ->andWhere($tableName . '.code >=:startCode', [':startCode' => $params['startCode']]);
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

    public static function getAcademicYearDropdown($params = [])
    {
        
        if(!isset($params['disallowStatus'])) {
            $params['status'] = caching\ModelCache::IS_ACTIVE_YES;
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
    
    public static function getAllAcademicYears($params = [])
    {
        $params['currentCode'] = self::ACADEMIC_YEAR_2018; //AcademicYear::getActiveAcademicYearCode();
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
    
    /**
     * Assign passed attributes & save user record
     * @param array $attributes
     * @return boolean
     */
    public function saveAcademicYear($attributes)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if(empty($attributes)) {
                return FALSE;
            }

            //new user
            if(!isset($attributes['id']) || (int)$attributes['id'] <= 0) {
                $this->loadDefaultValues(TRUE);
                $this->attributes = $attributes;
            }
            //existing user
            else if((int)$attributes['id'] > 0){

                $this->attributes = $attributes;
            }

            if(!$this->save()) {
                throw new \components\exceptions\AppException('Academic Year not save.');
            }
            $transaction->commit();
            return true;
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            return false;
        }
    }
    
}

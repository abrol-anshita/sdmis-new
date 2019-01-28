<?php

namespace common\models;

use Yii;
use common\models\base\BlockDate as BaseBlockDate;

/**
 * This is the model class for table "block_date".
 *
 * @property int $stream_code
 * @property int $block_code
 * @property int $academic_year_code
 * @property string $start_date
 * @property string $end_date
 * @property string $extension_date
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Stream $streamCode
 */
class BlockDate extends BaseBlockDate
{
    const ON_DEMAND_END_MONTH = 15;
    const MAX_MONTH = 12;
    const ON_DEMAND_CALENDAR_START_MONTH = 12;
    const ON_DEMAND_CALENDAR_START_YEAR = 2018;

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

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName.'.stream_code =:stream_code', [':stream_code' => $params['streamCode']]);
        }
        
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName.'.block_code =:block_code', [':block_code' => $params['blockCode']]);
        }
        
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName.'.academic_year_code =:academic_year_code', [':academic_year_code' => $params['academicYearCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStreamCode($streamCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['streamCode' => $streamCode], $params));
    }

    public static function findByBlockCode($blockCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['blockCode' => $blockCode], $params));
    }
    
    public static function findByAcademicYearCode($academicYearCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['academicYearCode' => $academicYearCode], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function checkConfirmDate($params = [])
    {
        if(empty($params)){
            return false;
        }
        if(empty($params['streamCode']) || empty($params['blockCode'])){
            return false;
        }
        $blockDateModel = self::findByStreamCode($params['streamCode'], [
            'blockCode' => $params['blockCode']
        ]);
        
        if(empty($blockDateModel) || empty($blockDateModel['last_confirm_date'])){
            return false;
        }
        
        $currentDateTime = date('Y-m-d H:i:s');
        $confirmDateTime = date('Y-m-d 24:00:00', strtotime($blockDateModel['last_confirm_date']));
        if($currentDateTime > $confirmDateTime){
            return true;
        }
        
        return false;
    }
    
    public static function checkExamDate($params = [])
    {
        if(empty($params)){
            return false;
        }
        
        $currentAcademicYear = AcademicYear::getActiveAcademicYearCode();
        if(empty($params['streamCode']) || empty($params['blockCode'])){
            return false;
        }
        
        $blockDateModel = self::findByStreamCode($params['streamCode'], [
            'blockCode' => $params['blockCode'],
            'academicYearCode' => $currentAcademicYear
        ]);
        
        if(empty($blockDateModel) || empty($blockDateModel['exam_end_date'])){
            return false;
        }
        
        $examLastDate = empty($blockDateModel['exam_extended_date'])?  $blockDateModel['exam_end_date'] : $blockDateModel['exam_extended_date'];
        $currentDateTime = date('Y-m-d H:i:s');
        $confirmDateTime = date('Y-m-d 24:00:00', strtotime($examLastDate));
        if($currentDateTime > $confirmDateTime){
            return true;
        }
        
        return false;
    }
    
}

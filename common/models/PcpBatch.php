<?php

namespace common\models;

use Yii;
use common\models\base\PcpBatch as BasePcpBatch;
use common\models\Block;

/**
 * Description of PcpBatch
 *
 * @author Amit Handa
 */
class PcpBatch extends BasePcpBatch
{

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

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName.'.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName.'.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName.'.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName.'.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }        

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByStudyCenterId($stdudyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $stdudyCenterId], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
}

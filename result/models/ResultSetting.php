<?php

namespace result\models;

use Yii;
use common\models\base\ResultSetting as BaseResultSetting;

/**
 * Description of ResultSetting
 *
 * @author Pawan
 */
class ResultSetting extends BaseResultSetting
{

    const SETTINGS_ID = 1;
    const TYPE_INDEX_HEADER = 4;
    const TYPE_PUBLIC_EXAM = 1;
    const TYPE_ODE = 2;
    const TYPE_OBE = 3;
    const TYPE_PREVIOUS_EXAM_RESULT = 4;
    const TYPE_BLP = 5;
    const TYPE_ULLAS = 6;
    const TYPE_VOCATIONAL = 7;
    const TYPE_UFM = 8;
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['updated_at', 'created_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['type'])) {
            $modelAQ->andWhere(self::tableName() . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['inTypes'])) {
            $modelAQ->andWhere(['IN', self::tableName().'.type', $params['inTypes']]);
        }

        if (isset($params['searchResultHeading'])) {
            $modelAQ->andWhere(self::tableName() . '.search_result_heading =:searchResultHeading', [':searchResultHeading' => $params['searchResultHeading']]);
        }

        if (isset($params['resultDetailHeading'])) {
            $modelAQ->andWhere(self::tableName() . '.result_detail_heading1 =:resultDetailHeading', [':resultDetailHeading' => $params['resultDetailHeading']]);
        }

        // echo $modelAQ->createCommand()->getRawSql(); die;

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function getSettings($id)
    {
        return self::find()->where('id =:id', [':id' => $id])->one();
    }

    public static function getAllSettings($params = [])
    {
        return self::findByParams($params);
    }

    public static function findById($id, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByType($type, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }

    public static function findByTypes($inTypes, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['inTypes' => $inTypes], $params));
    }

    public static function getAllTypes()
    {
        return [
            self::TYPE_PUBLIC_EXAM => 'Public Examination Result',
            self::TYPE_ODE => 'On Demand Examination Result',
            self::TYPE_OBE => 'OBE Result',
            self::TYPE_PREVIOUS_EXAM_RESULT => 'Previous Examination Result',
            self::TYPE_BLP => 'Basic Literacy Program (Padhna Likhna Abhiyan)',
            self::TYPE_ULLAS => 'ULLAS - Nav Bharat Saksharta Karyakram',
            self::TYPE_VOCATIONAL => 'Vocational Courses Result',
            self::TYPE_UFM => 'UFM Letter'
        ];
    }

}

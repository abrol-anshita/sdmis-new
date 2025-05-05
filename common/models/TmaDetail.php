<?php

namespace common\models;

use Yii;
use common\models\base\TmaDetail as BaseTmaDetail;

/**
 * Description of TmaDetail
 *
 * @author Jaspreet
 */
class TmaDetail extends BaseTmaDetail
{

    public $subjectName;
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['academic_year_code','subject_code','question_no','max_marks','status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'question_no' => 'cleanEncodeUTF8',
                        'max_marks' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'question_no' => 'cleanEncodeUTF8',
                        'max_marks' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            
        ];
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['statusColumn'])) {
            $modelAQ->andWhere($tableName . '.status = :statusColumn', [':statusColumn' => $params['statusColumn']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        
        if (isset($params['selfTableJoin']) && in_array($params['selfTableJoin'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['selfTableJoin']}('tma_detail selfTmaDetail', 'selfTmaDetail.subject_code = tma_detail.subject_code AND selfTmaDetail.academic_year_code = tma_detail.academic_year_code');
        }

        //echo $modelAQ->createCommand()->getRawSql();exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }

    public static function getQuestionsMarks($subjectCode)
    {
        $activeTmaBlock = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        if(isset($activeTmaBlock) && !empty($activeTmaBlock)){
            $tmaDetailModel = TmaDetail::findBySubjectCode($subjectCode, [
                'statusColumn' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                'academicYearCode' => $activeTmaBlock['academicYearCode'],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
        }
        
        $returnData = [];
        if(!empty($tmaDetailModel)){
           $returnData = \yii\helpers\ArrayHelper::map($tmaDetailModel,'question_no', 'max_marks');
        }

        return $returnData;
    }
        
}

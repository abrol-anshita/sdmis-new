<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamCentreChange as BasePublicExamCentreChange;

/**
 * Description of PublicExamCentreChange
 *
 * @author Nitish
 */
class PublicExamCentreChange extends BasePublicExamCentreChange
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => [ 'exam_sub_centre_code','exam_year','exam_block_code','regional_center_code','exam_centre_id','course_code','medium_code','subject_code','updated_no_of_students','requested_no_student']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'exam_sub_centre_code' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_block_code' => 'cleanEncodeUTF8',
                        'regional_center_code' => 'cleanEncodeUTF8',
                        'exam_centre_id' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'updated_no_of_students' => 'cleanEncodeUTF8',
                        'requested_no_student' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'exam_sub_centre_code' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_block_code' => 'cleanEncodeUTF8',
                        'regional_center_code' => 'cleanEncodeUTF8',
                        'exam_centre_id' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'updated_no_of_students' => 'cleanEncodeUTF8',
                        'requested_no_student' => 'cleanEncodeUTF8',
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
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['examCenterId'])) {
            $modelAQ->andWhere($tableName . '.exam_centre_id =:examCenterId', [':examCenterId' => $params['examCenterId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName . '.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }

        if (isset($params['regionalCenterCode'])) {
            $modelAQ->andWhere($tableName . '.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
        }

        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByExamCenterId($examCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterId' => $examCenterId], $params));
    }

    public function saveOrUpdate($data)
    {
        foreach ($data as $key => $value) {
            $model = PublicExamCentreChange::find()->where([
                'exam_year' => $value['exam_year'],
                'exam_block_code' => $value['exam_block'],
                'regional_center_code' => $value['regional_centre_code'],
                'exam_centre_id' => $value['exam_centre_id'],
                'exam_sub_centre_code' => $value['exam_sub_centre_code'],
                'course_code' => $value['course_code'],
                'medium_code' => $value['medium_code'],
                'subject_code' => $value['subject_code'],
            ])->one();
            if(empty($model)){
                $model = new PublicExamCentreChange();
            }
            $model->setAttributes($value);
            $model->exam_block_code = $value['exam_block'];
            $model->regional_center_code = $value['regional_centre_code'];
            $model->updated_no_of_students = $value['no_of_students'];
            if(!$model->save()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->getErrors()));
            }
        }
    }

}

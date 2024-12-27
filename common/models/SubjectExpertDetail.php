<?php

namespace common\models;

use common\models\base\SubjectExpertDetail as BaseSubjectExpertDetail;

class SubjectExpertDetail extends BaseSubjectExpertDetail
{
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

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
                'attributes' => [
                    'subject_code',
                    'medium_code',
                ],
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'subject_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'subject_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                    ],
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
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['subjectExpertId'])) {
            $modelAQ->andWhere($tableName . '.subject_expert_id =:subjectExpertId', [':subjectExpertId' => $params['subjectExpertId']]);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['isActive'])) {
            $modelAQ->andWhere($tableName . '.status =:isActive', [':isActive' => self::STATUS_ACTIVE]);
        }
        
        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName . '.medium_code=:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code=:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['joinWithSubjectExpert']) && in_array($params['joinWithSubjectExpert'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubjectExpert']}('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id');
            $modelAQ->andWhere('subject_expert' . '.is_deleted =:isDeletedNo', [':isDeletedNo' => caching\ModelCache::IS_DELETED_NO]);
            $modelAQ->andWhere('subject_expert' . '.status=:isActive', [':isActive' => caching\ModelCache::IS_ACTIVE_YES]);
            if (isset($params['studyCentreId'])) {
                if (is_array($params['studyCentreId'])) {
                    $modelAQ->andWhere(['IN', 'study_center_id', $params['studyCentreId']]);
                }
                else {
                    $modelAQ->andWhere('subject_expert' . '.study_center_id=:studyCentreId', [':studyCentreId' => $params['studyCentreId']]);
                }
            }
            if (isset($params['regionalCode'])) {
                if (is_array($params['regionalCode'])) {
                    $modelAQ->andWhere(['IN', 'subject_expert.regional_code', $params['regionalCode']]);
                }
                else {
                    $modelAQ->andWhere('subject_expert' . '.regional_code=:regionalCode', [':regionalCode' => $params['regionalCode']]); 
                }
            }
        }

        if (isset($params['joinSubject'])) {
            $modelAQ->innerJoin('subject', 'subject.code = ' . $tableName . '.subject_code ');
            if (isset($params['joinCourse'])) {
                $modelAQ->innerJoin('course', 'course.code = subject.course_code ');
            }
        }
        if (isset($params['joinMedium'])) {
            $modelAQ->innerJoin('medium', 'medium.code = ' . $tableName . '.medium_code ');
        }
       //echo $modelAQ->createCommand()->getRawSql();exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectExpertId($subjectExpertId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectExpertId' => $subjectExpertId], $params));
    }

    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
}


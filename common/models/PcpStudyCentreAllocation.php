<?php

namespace common\models;

use Yii;
use common\models\base\PcpStudyCentreAllocation as BasePcpStudyCentreAllocation;

class PcpStudyCentreAllocation extends BasePcpStudyCentreAllocation
{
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studyCentreId'])) {
            if (is_array($params['studyCentreId'])) {
                $modelAQ->andWhere(['IN', $tableName . '.study_centre_id', $params['studyCentreId']]);
            }
            else {
                $modelAQ->andWhere($tableName . '.study_centre_id =:studyCentreId', [':studyCentreId' => $params['studyCentreId']]);
            }
        }

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['pcpCentreId'])) {
            if (is_array($params['pcpCentreId'])) {
                $modelAQ->andWhere(['IN', $tableName . '.pcp_centre_id', $params['pcpCentreId']]);
            }
            else {
                $modelAQ->andWhere($tableName . '.pcp_centre_id =:pcpCentreId', [':pcpCentreId' => $params['pcpCentreId']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['joinStudyCentre'])) {
            $modelAQ->{$params['joinStudyCentre']}('study_center', 'study_center.id = pcp_study_centre_allocation.study_centre_id');
        }

        if (isset($params['joinPracticalCentre'])) {
            $modelAQ->{$params['joinPracticalCentre']}('study_center', 'study_center.id = pcp_study_centre_allocation.pcp_centre_id');
        }
    
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByPcpCentreId($pcpCentreId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpCentreId' => $pcpCentreId], $params));
    }

    public static function findByStudyCentreId($studyCentreId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCentreId' => $studyCentreId], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public function saveRecord($params)
    {
        $model = self::findByStudyCentreId($params['study_centre_id'], [
                    'academicYearCode' => $params['academic_year_code'],
                    'blockCode' => $params['block_code'],
                    'courseCode' => $params['course_code'],
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($model)) {
            $model = new PcpStudyCentreAllocation;
        }
        $model->attributes = $params;
        if (!$model->save()) {
            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return true;
    }
    
    public static function getPcpStudyCentre($studyCentre, $params = [])
    {
        $queryParams = [
            'selectCols' => 'pcp_study_centre_allocation.pcp_centre_id,study_centre.name,study_centre.code',
            'joinPcpCentre' => 'innerJoin',
            'examYear' => \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            'examBlock' => \common\models\Block::getActiveBlock(Stream::STREAM_1CODE),
            'distinct' => 'distinct',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['study_centre.code' => SORT_ASC]
        ];

        $assessmentCentre = self::findByPcpCentreId($studyCentre, \yii\helpers\ArrayHelper::merge($queryParams, $params));

        return $assessmentCentre;
    }



}
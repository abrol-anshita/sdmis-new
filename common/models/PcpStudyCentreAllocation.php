<?php

namespace common\models;

use Yii;
use common\models\base\PcpStudyCentreAllocation as BasePcpStudyCentreAllocation;
use yii\helpers\ArrayHelper;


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

            if (isset($params['joinStudyCenterRegional'])) {
                $modelAQ->{$params['joinStudyCenterRegional']}('regional', 'regional.code = study_center.regional_center_code');

                if (isset($params['regionalCode'])) {
                    $modelAQ->andWhere('study_center.regional_center_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
                }
            }
        }

        if (isset($params['joinCourse'])) {
            $modelAQ->{$params['joinCourse']}('course', 'course.code = pcp_study_centre_allocation.course_code');
        }

        if (isset($params['joinPcpCentre'])) {
            $modelAQ->{$params['joinPcpCentre']}('study_center', 'study_center.id = pcp_study_centre_allocation.pcp_centre_id');

            if (isset($params['studyCenterCode'])) {
                $modelAQ->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
            }

            if (isset($params['joinRegional'])) {
                $modelAQ->{$params['joinRegional']}('regional', 'regional.code = study_center.regional_center_code');

                if (isset($params['regionalCode'])) {
                    $modelAQ->andWhere('study_center.regional_center_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
                }
            }
        }

        if (isset($params['joinPcpStudyCenter'])) {
            $modelAQ->{$params['joinPcpStudyCenter']}('study_center pcpStudyCenter', 'pcpStudyCenter.id = pcp_study_centre_allocation.pcp_centre_id');

            if (isset($params['pcpStudyCenterCode'])) {
                $modelAQ->andWhere('pcpStudyCenter.code =:pcpStudyCenterCode', [':pcpStudyCenterCode' => $params['pcpStudyCenterCode']]);
            }

        }
        
        if (isset($params['notStudyCentreId'])) {
                $modelAQ->andWhere($tableName.'.study_centre_id !=:notStudyCentreId', [':notStudyCentreId' => $params['notStudyCentreId']]);
        }
            
        // echo $modelAQ->createCommand()->getRawSql();exit;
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
        $academicYearModel = \common\models\AcademicYear::findOngoingAcademicYear();
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        if($activeBlock == Block::BLOCK_1CODE){
            $academicYearCode = $academicYearModel['code'] - 1;
            $blockCode = Block::BLOCK_2CODE;
        }else{
            $academicYearCode = $academicYearModel['code'];
            $blockCode = Block::BLOCK_1CODE;
        }
        $queryParams = [
            'selectCols' => 'pcp_study_centre_allocation.pcp_centre_id,study_center.name,study_center.code',
            'joinPcpCentre' => 'innerJoin',
            'academicYear' => $academicYearCode,
            'blockCode' => $blockCode,
            'distinct' => 'distinct',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['study_center.code' => SORT_ASC]
        ];

        $pcpCentre = self::findByPcpCentreId($studyCentre, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $pcpCentre;
    }


     public static function getStudyCentreByPcp($pcpCentreId, $params = [])
    {
        $academicYearModel = \common\models\AcademicYear::findOngoingAcademicYear();
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        if($activeBlock == Block::BLOCK_1CODE){
            $academicYearCode = $academicYearModel['code'] - 1;
            $blockCode = Block::BLOCK_2CODE;
        }else{
            $academicYearCode = $academicYearModel['code'];
            $blockCode = Block::BLOCK_1CODE;
        }
        $queryParams = [
            'selectCols' => 'pcp_study_centre_allocation.study_centre_id',
           // 'joinPcpCentre' => 'innerJoin',
            'academicYear' => $academicYearCode,
            'blockCode' => $blockCode,
            'distinct' => 'distinct',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'groupBy' => "pcp_study_centre_allocation.study_centre_id",
            'notStudyCentreId' => $pcpCentreId
        ];

        $pcpCentre = self::findByPcpCentreId($pcpCentreId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        $nonFunctionCentres = ArrayHelper::getColumn($pcpCentre, 'study_centre_id');
        return $nonFunctionCentres;
    }
    
    public static function getActiveStudyCentres($academicYear, $blockCode,$regionalCode){
        
        $regionalQuery = '';
        $regionalHaving = '';
        if( !empty($regionalCode)){
             $regionalQuery = ' , study_center.regional_center_code';
             $regionalHaving = ' and study_center.regional_center_code = ' . $regionalCode;
        }
       
        $category = \common\models\StudyCenter::CATEGORY_ACADEMIC;
        $streamCode = Stream::STREAM_1CODE;
        $query = "SELECT academic_year_code, block_code, study_center.code study_center_code, study_center.id, COUNT(*)
                        FROM student
                        JOIN study_center ON study_center.id = study_center_id
                        GROUP BY academic_year_code, block_code, study_center.code, study_center.is_active, study_center.study_center_type, study_center.category, student.stream_code $regionalQuery
                        HAVING COUNT(*) >50 and academic_year_code = $academicYear and block_code = $blockCode and study_center.is_active = 1 and study_center.category = $category  and student.stream_code = $streamCode and study_center.study_center_type not in (1,5) $regionalHaving";
        
        //echo $query;exit;
         $records = Yii::$app->db->createCommand($query)->queryAll();
         return $records;
    }

    public static function getMergedPcpCentre($regionalCenterCode = null, $params){

        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT( regional_center_code, ' - ', regional.name ) RCName"),
                new \yii\db\Expression("CONCAT( study_center.code, ' - ', study_center.name ) AIName"),
                'course.code CCode',
                'course.name CourseName',
                'study_center.code AICode',
                new \yii\db\Expression("COUNT( pcp_study_centre_allocation.pcp_centre_id ) MergedMappedCenter")
                
            ],
            'joinRegional' => 'innerjoin',
            'joinPcpCentre' => 'innerjoin',
            'joinCourse' => 'innerjoin',
            
            // 'printQ' => 1,
            'groupBy' => [
                'pcp_study_centre_allocation.course_code', 
                'pcp_study_centre_allocation.pcp_centre_id'
                
            ],
            'orderBy'=>[
                new \yii\db\Expression('RCName'),
                new \yii\db\Expression('AIName')
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($regionalCenterCode)){
            $queryParams['regionalCode'] = $regionalCenterCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getMergedPcpCentreName($pcpStudyCenterCode, $courseCode, $params){

        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT( study_center.regional_center_code, ' - ', regional.name ) RCName"),
                new \yii\db\Expression("CONCAT( study_center.code, ' - ', study_center.name ) AIName"),
                new \yii\db\Expression("CONCAT( study_center.address1, '', study_center.address2, '', study_center.address3) Address"),
                'course.name CourseName'
            ],
            'pcpStudyCenterCode' => $pcpStudyCenterCode,
            'courseCode'=> $courseCode,
            'joinStudyCentre' => 'innerjoin',
            'joinStudyCenterRegional' => 'innerjoin',
            'joinPcpStudyCenter' => 'innerjoin',
            'joinCourse' => 'innerjoin',
            
            // 'printQ' => 1,
            
            'orderBy'=>[
               new \yii\db\Expression('AIName')
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

}
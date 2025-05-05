<?php

namespace common\models;

use Yii;
use common\models\base\Tma as BaseTma;

/**
 * Description of Tma
 *
 * @author Hp
 */
class Tma extends BaseTma
{
    const IS_VERIFIED_NO = 0;
    const IS_VERIFIED_YES = 1;
    
    const IS_DELETED_NO = 0;
    const IS_DELETED_YES = 1;

    const IS_ACTIVE_YES = 1;
    const IS_ACTIVE_NO = 0;
    

    // for tma search
    public $academicYearName;
    public $subjectCodeAndName;
    public $mediumCodeAndName;
    public $mediaFilename;
    public $mediaCdnPath;
    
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
                'attributes' => ['academic_year_code','subject_code','medium_code','weightage_marks','max_marks','is_verified']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'weightage_marks' => 'cleanEncodeUTF8',
                        'max_marks' => 'cleanEncodeUTF8',
                        'is_verified' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'weightage_marks' => 'cleanEncodeUTF8',
                        'max_marks' => 'cleanEncodeUTF8',
                        'is_verified' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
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

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName.'.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName.'.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['isVerified'])) {
            $modelAQ->andWhere($tableName.'.is_verified =:isVerified', [':isVerified' => $params['isVerified']]);
        }

        if (isset($params['isActive'])) {
            $modelAQ->andWhere($tableName.'.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere($tableName.'.is_deleted =:isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        
        if (isset($params['joinStudentSubject'])) {
            $modelAQ->innerJoin('student_subject', 'student_subject.subject_code = tma.subject_code ');
            
            if (isset($params['studentId'])) {
                $modelAQ->andWhere('student_subject.student_id =:studentId', [':studentId' => $params['studentId']]);
            }
        }
        
         if (isset($params['joinWithStudentSubject']) && in_array($params['joinWithStudentSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudentSubject']}('student_subject', 'tma.subject_code = student_subject.subject_code');
            
            $modelAQ ->andWhere('student_subject.is_transfer_of_credit = :toc', [':toc' => \common\models\StudentSubject::IS_TOC_NO]);
            if (isset($params['inTmaReceived'])) {
                $modelAQ->andWhere(['IN', 'student_subject'. '.tma_received', $params['inTmaReceived']]);
            }
            if (isset($params['studentId'])) {
                $modelAQ->andWhere('student_subject.student_id =:studentId', [':studentId' => $params['studentId']]);
            }

            if(isset($params['tmaReUploadDate']) && !empty($params['tmaReUploadDate'])){
                $modelAQ->andWhere('student_subject.tma_reupload_date =:tmaReUploadDate', [':tmaReUploadDate' => $params['tmaReUploadDate']]);
            }
    
            if(isset($params['isTmaReUploadDateNull'])){
                $modelAQ->andWhere('student_subject.tma_reupload_date IS NULL');
            }

            // Check For TMA Uploaded or Re-uploaded with Days check condition 
            if (isset($params['tmaReuploadCheckCondition']) && !empty($params['tmaReuploadCheckCondition'])) {
                $subParams = $params['tmaReuploadCheckCondition'];
                if(!empty($subParams['inTmaReceived']) && !empty($subParams['tmaUploadDateDaysCheck']) && !empty($subParams['inTmaReceivedForDateCheck'])){
                    $modelAQ->andWhere(['OR', 
                        ['OR',
                            ['IN', 'student_subject.tma_received', $subParams['inTmaReceived']],
                            ['IS','student_subject.tma_received', NULL]
                        ],
                        ['AND',
                            ['IN','student_subject.tma_received', $subParams['inTmaReceivedForDateCheck']],
                            ['>=', 'student_subject.tma_upload_date', new \yii\db\Expression("DATE(NOW() - INTERVAL ".$subParams['tmaUploadDateDaysCheck']." DAY)") ]
                        ] 
                    ]);
                }

            }
        }
        //echo $modelAQ->createCommand()->getRawSql();exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }

    public static function getStatusDropdown()
    {
        return [
            
            self::IS_VERIFIED_NO => 'PENDING',
            self::IS_VERIFIED_YES => 'VERIFIED',
            
        ];
    }

    public static function getActiveStatusDropdown()
    {
        return [
            
            self::IS_ACTIVE_YES => 'Active',
            self::IS_ACTIVE_NO => 'In Active',
            
        ];
    }

    public static function getAllTmaPapers( $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge([
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ], $params));
    }

    public static function getTmaMarks($subjectCode)
    {
        $activeTmaBlock = \common\models\BlockDate::getActiveTmaBlock();
        // Check if there is no active TMA block
        if (empty($activeTmaBlock)) {
            $activeTmaBlock = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        }
        if (empty($activeTmaBlock)) {
            throw new \yii\base\UserException('No Active TMA Block found');
        }
        $tmaModel = self::findBySubjectCode($subjectCode, [
            'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'academicYearCode' => $activeTmaBlock['academicYearCode'],
            'isVerified' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
        ]);
        if(!empty($tmaModel)){
           $returnData = [
            'weightageMarks' => $tmaModel['weightage_marks'],
            'tmaMaxMarks' => $tmaModel['max_marks'],
            ];
        }
        if(empty($returnData)){
            return;
        }

        return $returnData;
    }

    public static function calculateWeightageMarks($tmaTotalMarks, $maxMarks, $weightageMarks)
    {
        $returnData = ($tmaTotalMarks/$maxMarks)*$weightageMarks;

        return $returnData;
    }
    
}

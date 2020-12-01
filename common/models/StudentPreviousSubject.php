<?php

namespace common\models;

use Yii;
use common\models\base\StudentPreviousSubject As BaseStudentPreviousSubject;

/**
 * Description of StudentPreviousSubject
 *
 * @author Pawan Kumar
 */
class StudentPreviousSubject extends BaseStudentPreviousSubject
{

    const IS_TOC_YES = 1;
    const IS_TOC_NO = 0;
    const TOC_STATUS_APPLIED = 0;
    const TOC_STATUS_APPROVED = 1;
    const TOC_STATUS_REJECTED = 2;
    
    public $cdn_path;
    public $reference_no;
    public $enrollment_no;
    public $marksheet_received;
    public $total_marks;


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
                'attributes' => ['subject_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'subject_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'subject_name' => 'cleanEncodeUTF8',
                    ]
                ]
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if (isset($params['isToc'])) {
            $modelAQ->andWhere($tableName . '.is_transfer_of_credit =:isToc', [':isToc' => $params['isToc']]);
        }
        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = student_previous_subject.student_id');
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_previous_subject`.* FROM `student_previous_subject`'){
            throw new \components\exceptions\AppException('Student Previous Subject Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByKeys($studentId, $params = [])
    {
        $data = self::findByStudentId($studentId, $params);
        $list = [];
        foreach ($data as $key => $value) {
            $list[$value['subject_code']] = $value['subject_name'];
        }
        return $list;
    }

    public static function checkTocSubject()
    {
        $previousSubjects = self::findByStudentId(Yii::$app->student->identity->id, [
                    'resultCount' => 'all',
                    'isToc' => 1
        ]);
        if (empty($previousSubjects)) {
            return 0;
        }
        if (count($previousSubjects) > 0) {
            return 1;
        }
        return 0;
    }

    public static function findStudentPreviousSubjects($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId, 'isToc' => StudentPreviousSubject::IS_TOC_YES], [
                            'resultCount' => 'all',
        ]));
    }

    public static function getTocStatusDropdown()
    {
        return [
            self::TOC_STATUS_APPLIED => 'Applied',
            self::TOC_STATUS_APPROVED => 'Approved',
            self::TOC_STATUS_REJECTED => 'Rejected',
        ];
    }

    public static function primaryKey()
    {
        return [
            'student_id', 'subject_code'
        ];
    }

    public static function saveData($studentId, $params = [])
    {
        $queryParams = [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        $previousSubjectModels = StudentPreviousSubject::findByStudentId($studentId, $queryParams);
        foreach ($previousSubjectModels as $previousSubjectModel) {
            $previousSubjectModel->delete();
        }
        $previousSubjects = $params['previousSubjects'];
        if(empty($previousSubjects)){
            return;
        }
        foreach ($previousSubjects as $subjectCode => $previousSubject) {
            $previousSubjectModel = new StudentPreviousSubject();
            $previousSubjectModel->student_id = $studentId;
            $previousSubjectModel->subject_code = $subjectCode;
            $previousSubjectModel->subject_name = Subject::getName($subjectCode);
            $previousSubjectModel->is_transfer_of_credit = !empty($previousSubject['is_toc']) ? self::IS_TOC_YES : self::IS_TOC_NO;
            $previousSubjectModel->transfer_of_credit_thory_mark = !empty($previousSubject['theory']) ? $previousSubject['theory'] : NULL;
            $previousSubjectModel->transfer_of_credit_practical_mark = !empty($previousSubject['practical']) ? $previousSubject['practical'] : NULL;
            $previousSubjectModel->transfer_of_credit_status = self::TOC_STATUS_APPLIED;
            $previousSubjectModel->transfer_of_credit_status = self::TOC_STATUS_APPLIED;
            $previousSubjectModel->modified_by = $studentId;
            $previousSubjectModel->created_by = $studentId;
            if(!$previousSubjectModel->validate()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($previousSubjectModel->getErrors()));
            }
            $previousSubjectModel->save();
        }
    }
}

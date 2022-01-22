<?php

namespace common\models\search;

use Yii;
use common\models\Student;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentResultSearch
 *
 * @author  Anshita
 */
class TmaAllocationSearch extends \common\models\StudentSubject
{
    public $regional_code;
    public $study_center_id;
    public $course_code;
    public $total_students;
    public $total_teachers;
    public $subject_name;
    public $medium_name;
    public $medium_code;
    public $subject_code;
    public $allocation_status;
  

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subject_name', 'medium_name'], 'string'],
            [['course_code', 'medium_code',
            'regional_code', 'study_center_id',
            'subject_code',
            'allocation_status'], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $dataArr = null)
    {
        $academicCode = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        
         $query = StudentSubject::find()
                ->select('student_subject.student_id,'
                        . ' student_subject.subject_code, student_subject.medium_code,student_subject.tma_allocation_status,student_subject.tma_media_id, student_subject.is_tma_checked,'
                        . '  student_subject.tma_status, student.guid as studentGuid')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE])
                ->andWhere('student_subject.is_transfer_of_credit = :toc', [':toc' => \common\models\StudentSubject::IS_TOC_NO])
                ->innerJoin('student', 'student.id = student_subject.student_id');
         
        

        $query->innerJoin('student_result', 'student_result.student_id = student.id');
       

        if (isset($params['selectCols'])) {
            $query->select($params['selectCols']);
        }

        if ($dataArr) {
            $query = \common\models\StudentResult::find();
            $selectParams = [
               'study_center.code','study_center.name as ai_name','study_center.address1','student.enrollment_no', 'student.name',  'student.reference_no',
                new \yii\db\Expression("MAX(case when num = 1 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end) as subject1"),
                new \yii\db\Expression("MAX(case when num = 1 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end) as grade1"),
                new \yii\db\Expression("MAX(case when num = 2 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end) as subject2"),
                new \yii\db\Expression("MAX(case when num = 2 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end) as grade2"),
                new \yii\db\Expression("MAX(case when num = 3 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end )as subject3"),
                new \yii\db\Expression("MAX(case when num = 3 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end )as grade3"),
                new \yii\db\Expression("MAX(case when num = 4 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end) as subject4"),
                new \yii\db\Expression("MAX(case when num = 4 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end) as grade4"),
                new \yii\db\Expression("MAX(case when num = 5 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end )as subject5"),
                new \yii\db\Expression("MAX(case when num = 5 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end )as grade5"),
                new \yii\db\Expression("MAX(case when num = 6 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end) as subject6"),
                new \yii\db\Expression("MAX(case when num = 6 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end) as grade6"),
                new \yii\db\Expression("MAX(case when num = 7 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.subject_code else '' end )as subject7"),
                new \yii\db\Expression(" MAX(case when num = 7 and t.subject_code not in (3144, 3145,3146,3147,3148)then t.grade else '' end )as grade7"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3144   then t.grade else '' end) as talent1"),
               new \yii\db\Expression("MAX(case when t.subject_code  = 3144 and t.other_name <> ''  then t.other_name else '' end) as talent1_other"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3148 then t.grade else '' end) as talent2"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3148 and t.other_name <> '' then t.other_name else '' end) as talent2_other"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3146 then t.grade else '' end) as virtue1"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3147 then t.grade else '' end) as virtue2"),
                new \yii\db\Expression("MAX(case when t.subject_code  = 3145 then t.grade else '' end) as virtue3"),
               // 'student.is_result',
            ];
            $varsQuery = (new \yii\db\Query())
                    ->select([new \yii\db\Expression(' @student_no:=0,@row_number:=0')]);
            
            $query2 = (new \yii\db\Query());
            $selectParams2 = ['student_id', 'subject_code', 'grade','other_name',
                new \yii\db\Expression("@row_number:=CASE
                            WHEN @student_no = student_id 
                              THEN 
                                  @row_number + 1
                              ELSE 
                                   1
                            END AS num"),
                new \yii\db\Expression("@student_no:=student_id studentId")];
            
            $query2->select($selectParams2);
            $query2->from(['student_result', 'vars' => $varsQuery]);
           

            $query->innerJoin(['t' => $query2], 't.studentId = student_result.student_id');
            $query->innerJoin('student', 'student_result.student_id = student.id');
            $query->innerJoin('study_center', 'study_center.id = student.study_center_id');
            $query->select($selectParams);
            $query->groupBy('t.student_id');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query
                ->andFilterWhere(['student.enrollment_no' => $this->enrollment_no])
                ->andFilterWhere(['student.reference_no' => $this->reference_no])
                ->andFilterWhere(['student.course_code' => $this->course_code])
                ->andFilterWhere(['like', 'student.name', $this->name])
                ->andFilterWhere(['student_result.academic_year_code' => $this->academic_year_code]);


        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
        }

        // Verifier Data Restrictions
        if (Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }

        if (Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        if ($dataArr) {
            //echo $query->createCommand()->rawSql;exit;
            return $query->asArray()->all();
        }
        //  echo "hi";exit;
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

}

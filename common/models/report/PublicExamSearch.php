<?php

namespace common\models\report;

use Yii;
/**
 * Description of PublicExamSearch
 *
 * @author Nitish Mallick
 */
class PublicExamSearch extends \yii\base\Model
{

    public $regional_code;
    public $state_code;
    public $district_code;
    public $study_center_id;
    public $course_code;
    public $sort;
    public $sort_type;
    
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['state_code', 'district_code', 'course_code', 'regional_code', 'study_center_id'], 'integer'],
            [['sort', 'sort_type'], 'string']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchExamFee($params)
    {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'state.name stateName', 'district.name districtName',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            new \yii\db\Expression("COUNT(DISTINCT student.`enrollment_no`) totalCount"),
        ];

        $query = \common\models\Student::find()
            ->select($selectParams)
            ->leftJoin('regional', 'regional.code = student.regional_code')
            ->leftJoin('study_center', 'study_center.id = student.study_center_id')
            ->leftJoin('state', 'state.code = study_center.state_code')
            ->leftJoin('district', 'district.code = study_center.district_code')
            ->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id')
            ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                WHERE `component_type` = 29 AND module = 'EXAM_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
            )
            ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
            ->andWhere(['IN', 'application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
            ->groupBy([
                new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
                new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END"),
                'state.name', 'district.name', 'study_center.name'
            ]);
        $this->load($params);
        if(empty($this->sort)){
            $query->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
        }else{
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }
        if (!empty($this->study_center_id)) {
            $query->andWhere('student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        return $query->asArray()->all();
    }
    
    public static function getSortDropDown()
    {
        return [
            'student.regional_code' => 'Regional Center',
            'study_center.state_code' => 'State',
            'study_center.district_code' => 'District',
            'student.study_center_id' => 'Study Center',
            'student.course_code' => 'Course',
            'totalCount' => 'Total Count',
        ];
    }
    
    public static function getExamFeeHeader()
    {
        return [
            0 => 'Regional Center',
            1 => 'State',
            2 => 'District',
            3 => 'Study Center',
            4 => 'Course Name',
            5 => 'Total Count',
        ];
    }

}

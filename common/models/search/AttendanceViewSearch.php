<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\AttendanceView;
/**
 * Description of AttendanceViewSearch
 *
 * @author Nitish
 */
class AttendanceViewSearch extends AttendanceView
{
    public $regional_code;
    public $public_exam_center_id;
    public $public_sub_exam_center_id;
    public $total_students;
    public $total_present;
    public $total_absent;
    public $total_unfair;
    public $is_freezed;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_code', 'public_exam_center_id', 'public_sub_exam_center_id', 'total_students', 'total_present', 
                'total_absent', 'total_unfair', 'is_freezed'], 'integer']
        ];
    }    
    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = AttendanceView::find();
        $query->select([
            'public_exam_center_attendance_summary.*',
            new \yii\db\Expression('CONCAT(public_exam_center.code, " - " ,public_exam_center.name) as publicExamCenterName'),
            'public_exam_center.regional_code as publicExamCenterRegionalCode',
            'public_sub_exam_center.code as publicSubExamCenterCode',
            'public_exam_datesheet.theory_exam_date as theoryExamDate',
            'public_exam_datesheet.subject_code as subjectCode',
        ]);
        $query->leftJoin('public_sub_exam_center','public_exam_center_attendance_summary.public_sub_exam_center_id=public_sub_exam_center.id');

        $this->load($params);
        
        $query->andFilterWhere([
            'public_exam_center_attendance_summary.public_exam_center_id' => $this->public_exam_center_id,
            'public_exam_center_attendance_summary.public_sub_exam_center_id' => $this->public_sub_exam_center_id,
            'total_students' => $this->total_students,
            'total_present' => $this->total_present,
            'total_absent' => $this->total_absent,
            'total_unfair' => $this->total_unfair,
            'attendance_flag' => $this->is_freezed
        ]);

        if(isset($this->regional_code) && !empty($this->regional_code)) {
            $query->innerJoin('public_exam_center', 'public_exam_center.id = public_exam_center_attendance_summary.public_exam_center_id');
            $query->andWhere('public_exam_center.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        } else {
            $query->leftJoin('public_exam_center','public_exam_center_attendance_summary.public_exam_center_id=public_exam_center.id');
        }
        
        $query->innerJoin('public_exam_datesheet', 'public_exam_datesheet.id = public_exam_center_attendance_summary.public_exam_datesheet_id');
        $query->orderBy([
            'public_exam_center_attendance_summary.public_exam_center_id'=>SORT_ASC, 
            'public_exam_center_attendance_summary.public_sub_exam_center_id' => SORT_ASC, 
            'public_exam_datesheet.theory_exam_date' => SORT_DESC
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        
        return $dataProvider;
    }
}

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
    public $public_exam_center;
    public $public_sub_exam_center;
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
            [['regional_code', 'public_exam_center', 'public_sub_exam_center', 'total_students', 'total_present', 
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

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'public_exam_center_code' => $this->public_exam_center,
            'public_sub_exam_center_code' => $this->public_sub_exam_center,
            'total_students' => $this->total_students,
            'total_present' => $this->total_present,
            'total_absent' => $this->total_absent,
            'total_unfair' => $this->total_unfair,
            'attendance_flag' => $this->is_freezed
        ]);

        if(isset($this->regional_code) && !empty($this->regional_code)) {
            $query->innerJoin('public_exam_center', 'public_exam_center.code = public_exam_datesheet_detail.public_exam_center_code');
            $query->andWhere('public_exam_center.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        $query->innerJoin('public_exam_datesheet', 'public_exam_datesheet.id = public_exam_datesheet_detail.public_exam_datesheet_id');
        $query->orderBy([
            'public_exam_datesheet_detail.public_exam_center_code'=>SORT_ASC, 
            'public_exam_datesheet_detail.public_sub_exam_center_code' => SORT_ASC, 
            'public_exam_datesheet.date1' => SORT_DESC
        ]);
        
        return $dataProvider;
    }
}

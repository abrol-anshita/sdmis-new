<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentActivitySearch
 *
 * @author Nitish Mallick
 */
class StudentActivitySearch extends \common\models\StudentActivity
{
    public $device_type;
    public $ip_address;
    public $useragent;
    public $created_on;
    public $from_date;
    public $to_date;
    public $student_id;
    public $application_status;
    public $user_by;
    public $reference_no;
    public $enrollment_no;
    public $application_type;
    public $student_eservice_id;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['device_type', 'ip_address', 'useragent', 'created_on', 'reference_no', 'enrollment_no', 'from_date', 'to_date', 'application_type'], 'string'],
            [['student_id', 'application_status', 'user_by'], 'integer'],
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
        $query = \common\models\StudentActivity::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'student_id' => $this->student_id,
            'application_status' => $this->application_status,
            'application_type' => $this->application_type,
            'user_by' => $this->user_by,
            'device_type' => $this->device_type,
            'useragent' => $this->useragent
        ]);
        $query->andFilterWhere(['like', 'ip_address', $this->ip_address]);
        
        if(!empty($this->reference_no)){
            $query->innerJoin('student', 'student_activity.student_id = student.id');
            $query->andWhere('student.reference_no = :referenceNo', [':referenceNo' => $this->reference_no]);
        }
        
        if(!empty($this->student_eservice_id)){
            $query->andWhere('student_activity.student_eservice_id = :studentEserviceId', [':studentEserviceId' => $this->student_eservice_id]);
        }
        
        if(!empty($this->enrollment_no)){
            $query->innerJoin('student', 'student_activity.student_id = student.id');
            $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        
        if(!empty($this->from_date)){
            $fromDate = strtotime($this->from_date);
            $query->andWhere('student_activity.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }
        
        if(!empty($this->to_date)){
            $toDate = strtotime($this->to_date);
            $query->andWhere('student_activity.created_on <= :toDate', [':toDate' => $toDate]);
        }
        return $dataProvider;
    }
}

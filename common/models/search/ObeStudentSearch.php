<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\ObeStudent;
use common\models\Student;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentSearch
 *
 * @author Nitish Mallick
 */
class ObeStudentSearch extends ObeStudent
{
    public $guid;
    public $academic_year_code;
    public $level;
    public $regional_code;
    public $study_center_id;
    public $enrollment_no;
    public $name;
    public $father_name;
    public $mother_name;
    public $guardian_name;
    public $date_of_birth;
    public $gender;
    public $aadhaar_number;
    public $social_class_id;
    public $religion_id;
    public $previous_qualification;
    public $is_active;
    public $is_deleted;
    public $modified_by;
    public $created_by;
    public $modified_on;
    public $created_on;
    public $from_date;
    public $to_date;
    public $nodal_center;
    public $approved;
    public $pay_status;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'level', 'enrollment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'from_date', 'to_date'], 'safe'],
            [['academic_year_code', 'regional_code', 'study_center_id', 'aadhaar_number', 'social_class_id', 'religion_id', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on', 'nodal_center'], 'integer'],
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
    public function search($params, $isArray = false)
    {
       
        $query = ObeStudent::find()
                ->where('obe_student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        
        if(isset($params['selectCols'])) {
           $query->select($params['selectCols']);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'application_status', 'created_on', 'name', 'father_name', 'mother_name',
                ],
                'defaultOrder' => [ 'created_on' => SORT_DESC ],
            ]
        ]);
        
        $this->load($params);
        $query->andFilterWhere([
            'obe_student.academic_year_code' => $this->academic_year_code,
            'obe_student.pay_status' => $this->pay_status,
            'obe_student.application_status' => $this->application_status,
        ]);
        
        if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasNodalCenterRole()) {
            if(!empty($this->pay_status)){
                $query->andFilterWhere(['obe_student.pay_status' => $this->pay_status]);
            }
            
            $query->andFilterWhere(['obe_student.study_center_id' => $this->study_center_id]);

            if ($this->approved) {
                $query->andFilterWhere(['obe_student.application_status' => Student::APPLICATION_STATUS_APPROVED]);
            }
        }

        if(isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('obe_student.created_on >= :fromDate', [':fromDate' => strtotime(date('Y-m-d H:i:s', strtotime($this->from_date)))]); 
        }

        if(isset($this->to_date) && !empty($this->to_date)) {
           $query->andWhere('obe_student.created_on <= :toDate', [':toDate' => strtotime(date('Y-m-d 23:59:59', strtotime($this->to_date)))]);
        }
                
        $query->andFilterWhere(['or',
            ['like', 'obe_student.name', $this->name],
        ]);
        
        $query->andFilterWhere(['or',
            ['like', 'obe_student.enrollment_no', $this->enrollment_no],
            ['like', 'obe_student.aadhaar_number', $this->aadhaar_number],
            ['like', 'obe_student.father_name', $this->father_name],
            ['like', 'obe_student.mother_name', $this->mother_name]
        ]);

        if(isset($isArray) && !empty($isArray)) {
            return $query->asArray()->all();
        }
        
        return $dataProvider;
    }
}

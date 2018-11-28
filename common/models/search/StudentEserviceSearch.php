<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentEservice;
use common\models\Student;

/**
 * Description of StudentEserviceSearch
 *
 * @author Anshita
 */
class StudentEserviceSearch extends StudentEservice {

    public $status;
    public $delivery_mode;
    public $from_date;
    public $to_date;
    public $regional_code;
    public $reference_no;
    public $enrollment_no;
    
    public $approved = FALSE;
    /**
     * * @inheritdoc
     */
    public function rules() {
        return [
            [['eservice_id', 'status', 'delivery_mode'], 'integer'],
            [['created_on', 'request_id','from_date', 'to_date'], 'safe'],
            [['reference_no', 'enrollment_no'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios() {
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
    public function search($params) {
        $query = StudentEservice::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'eservice_id' => $this->eservice_id
        ]);
        $query->andFilterWhere(['like', 'student_eservice.request_id', $this->request_id]);
        $query->andFilterWhere(['status' => $this->status]);
        $query->andFilterWhere(['delivery_mode' => $this->delivery_mode]);
        if(!empty($this->from_date)){
            $fromDate = strtotime($this->from_date);
            $query->andWhere('student_eservice.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }
        
        if(!empty($this->to_date)){
            $toDate = strtotime($this->to_date);
            $query->andWhere('student_eservice.created_on <= :toDate', [':toDate' => $toDate]);
        }
        
        if(!empty($this->reference_no)){
            $query->innerJoin('student', 'student_eservice.student_id = student.id');
            $query->andWhere('student.reference_no = :referenceNo', [':referenceNo' => $this->reference_no]);
        }
        
        if(!empty($this->enrollment_no)){
            $query->innerJoin('student', 'student_eservice.student_id = student.id');
            $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $query->innerJoin('student', 'student.id = student_eservice.student_id');
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);

            $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andWhere('student.is_nepia IS NULL OR student.is_nepia = :isNepia', [':isNepia' => Student::IS_NEPIA_NO]);
            
        }
        
        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
             $query->innerJoin('student', 'student.id = student_eservice.student_id');
            $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE]]);
            $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
        }
        //print_r($query->createCommand()->getRawSql());exit;
        return $dataProvider;
    }

}

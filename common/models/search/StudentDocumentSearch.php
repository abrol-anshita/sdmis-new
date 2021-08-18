<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\Student;
use yii\data\ActiveDataProvider;
use common\models\DeletedPaidStudent;
use common\models\StudentStudyCenter;

class StudentDocumentSearch extends \common\models\StudentDocument
{

    public $name;
    
    public $reference_no;
    
    public $enrollment_no;
    
    public $from_date;
    public $to_date;
    public $type;
    public $created_on;
    
    
    
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'reference_no', 'enrollment_no', 'from_date', 'to_date', ], 'string'],
            
        ];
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
       
        $query = \common\models\StudentDocument::find();
        if(isset($params['selectCols'])) {
            $query->select($params['selectCols']);
         }
         
        if(isset($this->type)) {
            $query->where('student_document.type = :type', [':type' => $this->type]);
        }
        $query->innerJoin('media', 'student_document.media_id = media.id');

        
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'created_on','reference_no', 'name',  'enrollment_no',
                    
                ],
                // 'defaultOrder' => [ 'name' => SORT_DESC ],
            ]
        ]);
        
        $this->load($params);
        //print_r($params);
        
        if((!empty($this->name)) || (!empty($this->reference_no)) || (!empty($this->enrollment_no))){
            $query->innerJoin('student', 'student_document.student_id = student.id');
            if(!empty($this->name)){
                
                $query->andWhere(['like', 'student.name', $this->name]);
            }
            if(!empty($this->reference_no)){
                
                $query->andWhere('student.reference_no = :reference_no', [':reference_no' => $this->reference_no]); 
            }

            if(!empty($this->enrollment_no)){
                
                $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]); 
            }   
        }
        if(isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('media.created_on >= :fromDate', [':fromDate' => strtotime(date('Y-m-d H:i:s', strtotime($this->from_date)))]); 
        }

        if(isset($this->to_date) && !empty($this->to_date)) {
        $query->andWhere('media.created_on <= :toDate', [':toDate' => strtotime(date('Y-m-d 23:59:59', strtotime($this->to_date)))]);
        }
        
        

        if(isset($isArray) && !empty($isArray)) {
            return $query->asArray()->all();
        }
//print_r($query->createCommand()->rawSql);die;
        return $dataProvider;
    }
    
    
    
    

}

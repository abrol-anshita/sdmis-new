<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Student;
/**
 * Description of StudyCenterSearch
 *
 * @author Amit Handa
 */
class StudyCenterShiftSearch extends Student
{   
    public $study_center_id;
    public $academic_year_code;
    public $stream_code;
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id','stream_code', 'academic_year_code'], 'integer'],
            [['study_center_id'], 'required']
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
        $query = Student::find()
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
                

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andWhere([
            'application_status' => Student::APPLICATION_STATUS_APPROVED,
            'stream_code' => array(\common\models\Stream::STREAM_1CODE,\common\models\Stream::STREAM_2CODE ),
            'study_center_id' => $this->study_center_id,
        ]);
        
        if(empty($this->academic_year_code)){
            $activeAcademicYear = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
            $this->academic_year_code = $activeAcademicYear;
        }
        
        $query->andFilterWhere([
                'student.academic_year_code' =>  $this->academic_year_code,
        ]);
        if (!empty($this->stream_code)) {
            if (strlen($this->stream_code) > 1) {
                $arr = str_split($this->stream_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream_code
                ]);
            }
            else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }
        
        if(empty($this->stream_code)){
            // To Do
        }
        //echo $query->createCommand()->rawSql; die;
        return $dataProvider;
    }
}

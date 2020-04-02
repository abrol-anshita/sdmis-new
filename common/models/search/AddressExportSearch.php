<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Student;
use common\models\Stream;
use common\models\Block;

class AddressExportSearch extends Student
{
    public $type;
    public $academic_year_code;
    public $block_code;
    
    const TYPE_REGISTRATION = 1;
    const TYPE_PUBLIC_EXAM = 2;
    const TYPE_ON_DEMAND = 3;
    const TYPE_RESULT = 4;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type','academic_year_code'],'required'],
            [['block_code'],'integer'],   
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
        $query = Student::find()->joinWith('studentAddresses')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $this->load($params);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        
        if($this->type == self::TYPE_REGISTRATION){
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE]]); 
            $query->andWhere(['student.block_code' => $this->block_code]);
        }
        
        if($this->type == self::TYPE_PUBLIC_EXAM){
            $query->innerJoin('student_exam_subject','student.id = student_exam_subject.student_id');
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_1CODE, Stream::STREAM_2CODE]]);
            $query->andWhere(['student_exam_subject.block_code' => $this->block_code]); 
        }
        
        if($this->type == self::TYPE_ON_DEMAND){
            $blockCode = ($this->block_code == Block::STREAM_3BLOCK_1_CODE) ? [Block::STREAM_3BLOCK_1_CODE,Block::STREAM_4BLOCK_1_CODE] : [Block::STREAM_3BLOCK_2_CODE,Block::STREAM_4BLOCK_2_CODE];
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_3CODE, Stream::STREAM_4CODE]]); 
            $query->andWhere(['IN','student.block_code',$blockCode]); 
            
        }
        
        $query->andFilterWhere([
            'student.academic_year_code' => $this->academic_year_code,
        ]);

        if (isset($isArray)&& !empty($isArray)) {
            return $query->asArray()->all();
        }
        
        return $dataProvider;
    }
    
    public static function getTypeArr()
    {
        return [
            self::TYPE_REGISTRATION => 'Registration',
            self::TYPE_PUBLIC_EXAM => 'Public Exam',
            self::TYPE_ON_DEMAND => 'On Demand',
            self::TYPE_RESULT => 'Result'
        ];
    }
}

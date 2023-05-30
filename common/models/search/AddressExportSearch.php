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
    public $address_type;
    public $identity_type;
    public $csv_file;
    public $identityArr;
    
    const TYPE_REGISTRATION = 1;
    const TYPE_PUBLIC_EXAM = 2;
    const TYPE_ON_DEMAND = 3;
    const TYPE_RESULT = 4;

    const ADDRESS_TYPE_PERMANENT = 'permanent';
    const ADDRESS_TYPE_CORR = 'corr';
    
    const IDENTITY_TYPE_REFERENCE_NO = 'ReferenceNo';
    const IDENTITY_TYPE_ENROLLMENT_NO = 'EnrollmentNo';

    const SCENARIO_FORM = 'form';
    const SCENARIO_UPLOAD_CSV = 'uploadCSV';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type','academic_year_code'],'required', 'on' => self::SCENARIO_FORM],
            [['address_type','identity_type'],'required', 'on' => self::SCENARIO_UPLOAD_CSV],
            [['csv_file'], 'file', 'extensions' => ['csv'], 'maxSize' => 1024 * 1024],
            [
                'csv_file', 'required', 'whenClient' => "function (attribute, value) {
                    $('#AddressExportForm').submit(function(){
                       
                        if(this.submitted == 'export') {

                        }
                    });                    
                }", 'on' => self::SCENARIO_UPLOAD_CSV
            ],
            [['block_code'],'integer'],
            [['address_type','identity_type'],'string'],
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
        
        if($this->type == self::TYPE_REGISTRATION) {
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE]]); 
            $query->andWhere(['student.block_code' => $this->block_code]);
        }
        
        if($this->type == self::TYPE_PUBLIC_EXAM) {
            $query->innerJoin('student_exam_subject','student.id = student_exam_subject.student_id');
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_1CODE, Stream::STREAM_2CODE]]);
            $query->andWhere(['student_exam_subject.block_code' => $this->block_code]); 
        }
        
        if($this->type == self::TYPE_ON_DEMAND){
            $blockCode = ($this->block_code == Block::STREAM_3BLOCK_1_CODE) ? [Block::STREAM_3BLOCK_1_CODE,Block::STREAM_4BLOCK_1_CODE] : [Block::STREAM_3BLOCK_2_CODE,Block::STREAM_4BLOCK_2_CODE];
            $query->andWhere(['IN', 'student.stream_code',[Stream::STREAM_3CODE, Stream::STREAM_4CODE]]); 
            $query->andWhere(['IN','student.block_code',$blockCode]);             
        }

        if ($this->scenario == self::SCENARIO_UPLOAD_CSV) {
            // print_r($params['identityArr']);die('sdfs');
            if ($this->identity_type == self::IDENTITY_TYPE_ENROLLMENT_NO) {
                $query->andWhere(['IN', 'student.enrollment_no', $params['identityArr']]); 
            } elseif ($this->identity_type == self::IDENTITY_TYPE_REFERENCE_NO) {
                $query->andWhere(['IN', 'student.reference_no', $params['identityArr']]); 
            }
            // if ($this->address_type == self::ADDRESS_TYPE_PERMANENT) {
            //     $query->andWhere(['student_address.address_type' => 0]);
            // } else {
            //     $query->andWhere(['student_address.address_type' => 1]);
            // }
        }
        // die('444');
        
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

    public static function getAddressTypeArr()
    {
        return [
            self::ADDRESS_TYPE_PERMANENT => 'Permanent Address',
            self::ADDRESS_TYPE_CORR => 'Correspondance Address',
        ];
    }

    public static function getIdentityTypeArr()
    {
        return [
            self::IDENTITY_TYPE_REFERENCE_NO => 'Reference No',
            self::IDENTITY_TYPE_ENROLLMENT_NO => 'Enrollment No',
        ];
    }
}

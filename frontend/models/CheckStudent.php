<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Check Student form
 */
class CheckStudent extends Model
{
    public $name;
    public $father_name;
    public $mother_name;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'father_name', 'mother_name'], 'trim'],
            [['name', 'father_name', 'mother_name'], 'string']
        ];
    }

    public function formName()
    {
        return '';
    }
    
    public function validateForm()
    {
        if(empty($this->name) && empty($this->father_name) && empty($this->mother_name)){
            throw new \components\exceptions\AppException('Please fill atleast on of Name, Father Name or Mother Name');
        }
        
        return true;
    }

    public function searchStudent($params = [])
    {
        
        $queryStudent = \common\models\Student::find()
            ->select([
                'name', 'father_name as fatherName', 'mother_name as motherName', 
                'enrollment_no as enrollmentNumber',
                'reference_no as referenceNumber','date_of_birth as dob',
                new \yii\db\Expression('"false" fromExisting')
            ])
            ->andFilterWhere(['OR',
                ['like', 'student.name', $this->name],
                ['like', 'student.father_name', $this->father_name],
                ['like', 'student.mother_name', $this->mother_name],
            ]);

        if (isset($params['isDeleted'])) {
            $queryStudent->andWhere( 'student.is_deleted =:isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        
        $queryExistingStudent = \common\models\ExistingStudent::find()
            ->select([
                'NAME as name', 
                'FNAME as fatherName','MNAME as motherName',
                'ENROL_N as enrollmentNumber','ENROL as referenceNumber','BDATE as dob',
                new \yii\db\Expression('"true" fromExistingStudent')
                ])
            ->andFilterWhere(['OR',
                ['like', 'existing_student.NAME', $this->name],
                ['like', 'existing_student.FNAME', $this->father_name],
                ['like', 'existing_student.MNAME', $this->mother_name],
            ]);
        
        // $query = $queryStudent->union($queryExistingStudent);
        $query = (new yii\db\Query(''))
                ->select('*')
                ->from([ 'unionQuery' => $queryStudent->union($queryExistingStudent)])
                ->groupBy([
                    'name', 'fatherName', 'motherName', 'dob'
                ]);

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        $returnAllOrOne = (isset($params['resultCount']) && $params['resultCount'] == \common\models\caching\ModelCache::RETURN_ALL) ? \common\models\caching\ModelCache::RETURN_ALL : \common\models\caching\ModelCache::RETURN_ONE;

        if (isset($params['existOnly']) && $params['existOnly']) {
            $returnAllOrOne = 'exists';
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            $returnAllOrOne = 'count';
        }
        // $query->className = 'studentUnionClass';    
        // $params['printQ'] = 1;
        // echo $query->createCommand()->getRawSql();
        // die;

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSet($query, $returnAllOrOne);
    }
}

<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Check CreateAbcAparIdForm form
 */
class CreateAbcAparIdForm extends Model
{
    public $aadhaar_name;
    public $aadhaar_number;
    public $dob;
    public $gender;
    public $mobile;
    public $google_recapcha_response;

    /**
     * {@inheritdoc}
     */
    public function beforeValidate()
    {
        //Verify Re-Captcha only for Production Environments
        if (!\components\Helper::isDevlopmentApplication()) {
            $googleValidation = $this->validateGoogleReCaptcha($this->google_recapcha_response);
            if(!$googleValidation){
                return false;
            }
        }

        return parent::beforeValidate();
    }
    public function rules()
    {
        return [
            [['aadhaar_name', 'aadhaar_number', 'dob', 'gender', 'mobile'], 'required'],
            [['aadhaar_name', 'aadhaar_number', 'dob', 'gender', 'mobile'], 'trim'],
            [['aadhaar_name', 'gender'], 'string'],
            [['dob'], 'date', 'format' => 'php:d-m-Y'],
            [['mobile'], 'string', 'max' => 10],
            [['aadhaar_number'], 'string', 'max' => 12, 'min' => 12],
            [['google_recapcha_response'], 'string']
        ];
    }

    public function formName()
    {
        return '';
    }
    
    public function searchStudent($params = [])
    {
        
        $queryStudent = \common\models\Student::find()
            ->select([
                'name', 'father_name as fatherName', 'mother_name as motherName', 
                'enrollment_no as enrollmentNumber',
                'reference_no as referenceNumber',
                'academic_year_code as academicYear',
                'course_code as course',
                new \yii\db\Expression('"false" fromExisting')
            ]);
        if(!empty($this->name)){
            $queryStudent->andWhere('student.name LIKE :studentName',[':studentName' => '%'.$this->name.'%']);
        }
        if(!empty($this->father_name)){
            $queryStudent->andWhere('student.father_name LIKE :fatherName',[':fatherName' => '%'.$this->father_name.'%']);
        }
        if(!empty($this->mother_name)){
            $queryStudent->andWhere('student.mother_name LIKE :motherName',[':motherName' => '%'.$this->mother_name.'%']);
        }
            // ->andFilterWhere(['OR',
            //     ['like', 'student.name', $this->name],
            //     ['like', 'student.father_name', $this->father_name],
            //     ['like', 'student.mother_name', $this->mother_name],
            // ]);
        if (isset($params['isDeleted'])) {
            $queryStudent->andWhere( 'student.is_deleted =:isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        
        $queryExistingStudent = \common\models\ExistingStudent::find()
            ->select([
                'NAME as name', 
                'FNAME as fatherName','MNAME as motherName',
                'ENROL_N as enrollmentNumber','ENROL as referenceNumber',
                'YEAR as academicYear',
                'COURSE as course',
                new \yii\db\Expression('"true" fromExistingStudent')
            ]);
            // ->andFilterWhere(['OR',
            //     ['like', 'existing_student.NAME', $this->name],
            //     ['like', 'existing_student.FNAME', $this->father_name],
            //     ['like', 'existing_student.MNAME', $this->mother_name],
            // ]);
        if(!empty($this->name)){
            $queryExistingStudent->andWhere('existing_student.NAME LIKE :existingStudentName',[':existingStudentName' => '%'.$this->name.'%']);
        }
        if(!empty($this->father_name)){
            $queryExistingStudent->andWhere('existing_student.FNAME LIKE :existingStudentFatherName',[':existingStudentFatherName' => '%'.$this->father_name.'%']);
        }
        if(!empty($this->mother_name)){
            $queryExistingStudent->andWhere('existing_student.MNAME LIKE :existingStudentMotherName',[':existingStudentMotherName' => '%'.$this->mother_name.'%']);
        }

        // $query = $queryStudent->union($queryExistingStudent);
        $query = (new yii\db\Query(''))
                ->select('*')
                ->from([ 'unionQuery' => $queryStudent->union($queryExistingStudent)])
                ->groupBy([
                    'name', 'fatherName', 'motherName', 'course'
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
    
    public function validateGoogleReCaptcha($token)
    {
        $response =  Yii::$app->googleReCaptcha->verify($token);
        if(!$response){
            $this->addError('googleReCaptcha', 'Google Re-Captcha Verfication Failed.');
        }
        return $response;
    }
}

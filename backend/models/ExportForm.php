<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;
use common\models\Student;
use common\models\StudentDocument;
use yii\data\ActiveDataProvider;
/**
 * Description of ExportForm
 *
 * @author HP
 */
class ExportForm extends Student
{
    
    public $csvFile;
    public $method;
    public $studentArr;
    
    const METHOD_SUBJECT = 'subject';
    const METHOD_PHOTO = 'photo';
    
    public function rules()
    {
        return [
            [['method'], 'required'],
            [['csvFile'], 'file', 'extensions' => ['csv'], 'maxSize' => 1024 * 1024],
            [['method'], 'string']
        ];
    }
    
    public function exportData($studentArr = [])
    {
        $enrollStr = '';
        if(empty($this->method)){
            throw new \components\exceptions\AppException("Please Select On Method.");
        }
        if(!empty($stundentArr)){
            $enrollStr = implode(',', $stundentArr);
        }
         
        if($this->method == ExportForm::METHOD_SUBJECT){
            $query = Student::find();
            $selectCols = [
                'student.name as name',
                'student.enrollment_no',
                new \yii\db\Expression("CONCAT(subject.code, '-' ,subject.name) AS subject"),
            ];
            $query->innerJoin('student_subject', 'student.id = student_subject.student_id');
            $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
            $query->where(['in', 'student.enrollment_no', $studentArr]);
            $query->select($selectCols);
//          echo $query->createCommand()->getRawSql(); die;
            $records = $query->asArray()->all();
            $response = [];
            if(!empty($records)){
                foreach ($records as $value) {
                    $response[$value['enrollment_no']]['name'] = $value['name'];
                    $response[$value['enrollment_no']]['subject'][] = $value['subject'];
                }
            }
            return $response;
        }
        if($this->method == ExportForm::METHOD_PHOTO){
            $selectCols = ['student_document.*', 'media.cdn_path', 'media.id AS mediaId', 'media.created_on', 'student.enrollment_no AS enrollmentNo'];
            $query = StudentDocument::find();
            $query->innerJoin('student', 'student.id = student_document.student_id');
            $query->innerJoin('media', 'media.id = student_document.media_id');
            $query->andwhere(['in', 'student.enrollment_no', $studentArr]);
            $query->andWhere('student_document.type =:type', [':type' => StudentDocument::PHOTO]);
            $query->select($selectCols);
//            echo $query->createCommand()->getRawSql(); die;
            $records = $query->asArray()->all();
            return $records;
        }
    }
}

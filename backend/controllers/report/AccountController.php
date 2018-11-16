<?php

namespace backend\controllers\report;

use Yii;

/**
 * Description of AccountController
 *
 * @author Pawan
 */
class AccountController extends \backend\controllers\AdminController
{

    public function actionIndex()
    {
//        $query = "SELECT  r.`name`, s.stream_code, s.block_code, s.course_code, t.type AS Payee_bank, sf.module account_head, MONTHNAME(FROM_UNIXTIME(t.modified_on)) `month`, SUM(amount) amount
//FROM student s, student_fee sf, `transaction` t, regional r
//WHERE t.status = 'PAID'//
//AND DATE(FROM_UNIXTIME(t.modified_on)) BETWEEN '2018-10-01' AND CURDATE()
//AND s.stream_code = 1//
//AND block_code = 11//
//AND course_code = 2//
//AND t.type LIKE 'UBI%'//
//AND sf.module LIKE 'REG%'//
//GROUP BY  r.`name`, s.stream_code, s.block_code, s.course_code, t.type, sf.module ,  MONTHNAME(FROM_UNIXTIME(t.modified_on))
//ORDER BY SUM(AMOUNT) DESC";
//    
//        
    $resultSet =     \common\models\Student::find()
                ->select([
                    'regional.name', 
                    'student.stream_code', 'student.block_code', 'student.course_code',
                    'transaction.type AS payee_bank',
                    'student_fee.module AS account_head',
                    new \yii\db\Expression("MONTHNAME(FROM_UNIXTIME(transaction.modified_on)) AS month"),
                    new \yii\db\Expression("SUM(transaction.amount) AS amount")
                ])
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('transaction', 'transaction.student_id = student.id')
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->where("transaction.status = 'PAID'")
                ->andWhere('student.stream_code = 1')
                ->andWhere('student.block_code = 11')
                ->andWhere('student.course_code = 2')
                ->andWhere("transaction.type LIKE 'UBI%'")
                ->andWhere("student_fee.module LIKE 'REG%'")
                ->groupBy(['regional.name', 'student.stream_code', 'student.block_code', 'student.course_code', 'transaction.type', 'student_fee.module', new \yii\db\Expression("MONTHNAME(FROM_UNIXTIME(transaction.modified_on))")])
                ->orderBy([
                    new \yii\db\Expression("SUM(transaction.amount)") => SORT_DESC
                ])
                ->asArray()
                ->all();
    
    print "<pre>";
    print_r($resultSet);die;
        
        
        
    }
    
    

}

<?php

namespace common\models;

use Yii;
use common\models\base\UploadExam as BaseUploadExam;

/**
 * Description of UploadExam
 *
 * @author Pawan Kumar
 */
class UploadExam extends BaseUploadExam
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['file_content', 'filename','course_code','subject_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'file_content' => 'cleanEncodeUTF8',
                        'filename' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'file_content' => 'cleanEncodeUTF8',
                        'filename' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public static function uploadFile()
    {
  
//        $secretKey = 'Aisdn1231@#$';
//        $fileData = file_get_contents(\Yii::getAlias('@webroot').'/uploads/temp/exam.pdf');
//        $file = base64_encode(serialize($fileData));
//        
//        $encryptedData = Yii::$app->getSecurity()->encryptByPassword($file, $secretKey);
//        
//        $uploadExam = new UploadExam;
//        $uploadExam->isNewRecord = TRUE;
//        $uploadExam->date = date('Y-m-d');
//        $uploadExam->file_content = $encryptedData;
//        $uploadExam->save();
        
        die;
 
        $uploadModel = UploadExam::findOne(3);
        
   $dd = base64_decode($uploadModel->file_content);
        
        //$encryptedData = Yii::$app->getSecurity()->decryptByPassword($uploadModel->file_content, $secretKey);
          //   echo $encryptedData; die;
        $acutalData = unserialize($dd);
      
        
        echo file_put_contents(\Yii::getAlias('@webroot')."/uploads/test.pdf",$acutalData);
        die;
        
    }

}

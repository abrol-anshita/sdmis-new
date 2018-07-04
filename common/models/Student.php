<?php

namespace common\models;

use Yii;
use yii\web\IdentityInterface;
use common\models\base\Student as BaseStudent;

/**
 * Description of Student
 *
 * @author Pawan Kumar
 */
class Student extends BaseStudent implements IdentityInterface
{

    const TYPE_PAID = 'paid';
    const TYPE_UNPAID = 'unpaid';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    /**
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'is_active' => caching\ModelCache::IS_ACTIVE_YES]);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
    
    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        //throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');

        return static::findOne(['api_auth_token' => $token]);
    }


    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }
    
    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }
    
    /**
     * Finds student by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne(['password_reset_token' => $token, 'status' => caching\ModelCache::IS_ACTIVE_YES]);
    }
    
     /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['emailId'])) {
            $modelAQ->andWhere($tableName . '.email =:emailId', [':emailId' => $params['emailId']]);
        }
        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName . '.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }
        
        if (isset($params['enrollmentNumber'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no =:enrollmentNumber', [':enrollmentNumber' => $params['enrollmentNumber']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByUsername($username, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['emailId' => $username], $params));
    }
    

    public static function findByMobileNo($mobileNo, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }

    
    public function generateEnrollmentNumber($studentId)
    {
        $model = self::findById($studentId);
        if ($model == NULL) {
            return FALSE;
        }
        //$Region_code = str_pad($region_code, 2, "0", STR_PAD_LEFT);
        $regionalCenterDigit = substr($model['academic_year_code'], -2);
        $academicYearDigit = substr($model['academic_year_code'], -2);
        $courseDigit = $model['course_code'];
        
        $streamId = NULL;
        switch ($model['stream_code']) {
            case 2:
                $streamId = Stream::STREAM_2ID;
                break;

            case 3:
                $streamId = Stream::STREAM_3ID;
                break;

            case 4:
                $streamId = Stream::STREAM_4ID;
                break;
            default:
        }
   
        $reference_no = $streamId . $regionalCenterDigit . $academicYearDigit . $courseDigit;
    }
    
    private function _generateEnrollmentNoOtherstreams($id) {
        $this->loadModel('Registration');
        $this->Registration->recursive = -1;
        $all = $this->Registration->find('first', array(
            'conditions' => array('Registration.id' => $id),
            'fields' => array('id', 'course_id', 'stream_id', 'created', 'region_code')));

        $region_code = $all['Registration']['region_code'];
        $Region_code = str_pad($region_code, 2, "0", STR_PAD_LEFT);

        $date = strtotime($all['Registration']['created']);
        $stream_id = $all['Registration']['stream_id'];
        switch ($stream_id) {
            case STREAM_2_ID:
                $stream = '92';
                break;

            case STREAM_3_ID:
                $stream = '93';
                break;

            case STREAM_4_ID:
                $stream = '93';
                break;

            default:
                break;
        }

        if ($Region_code == '00' && $stream == '93') {
            $Region_code = '08';
        }

        $admission_yr = date('y', $date);
        $sixth = $all['Registration']['course_id'] == SECONDARY_COURSE_ID ? SECONDARY_COURSE_ID_REF_NO : SENIOR_SECONDARY_COURSE_ID_REF_NO;

        $reference_no = $stream . $Region_code . $admission_yr . $sixth;

        $course_id = $all['Registration']['course_id'];

        $query = "UPDATE 
                    registrations as u, (SELECT CONCAT('$reference_no', LPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),0)) + 1, 5, 0) ) AS field from registrations where course_id = '{$course_id}' and region_code = '{$region_code}' and stream_id = '{$stream_id}' and is_existing_learner = 0) as mu
                    SET u.enrollment_no = mu.field   
                    where id = '{$id}';";

        $this->RegionalCenter->query($query);
        return true;
    }

}

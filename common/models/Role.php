<?php

namespace common\models;

use Yii;
use common\models\base\Role as BaseRole;

/**
 * Description of Role
 *
 * @author Pawan Kumar 
 */
class Role extends BaseRole
{
    const ROLE_SUPERADMIN = 1;
    const ROLE_ADMIN = 2;
    const ROLE_EXAMCENTER = 3;
    const ROLE_REGIONALCENTER = 4;
    const ROLE_SUBADMIN = 5;
    const ROLE_EXAMINER = 6;
    const ROLE_ACCOUNTANT = 7;
    const ROLE_MPDD = 8;
    const ROLE_VERIFIER = 9;
    const ROLE_MAKER = 10;
    const ROLE_CSCWALLETMIS = 11;
    const ROLE_STUDYCENTER = 12;
    const ROLE_ONDEMAND_MAKER = 13;
    const ROLE_ONDEMAND_CHECKER = 14;
    const ROLE_NEPIA_MAKER = 15;
    const ROLE_NEPIA_CHECKER = 16;
    const ROLE_PUBLIC_EXAM_CENTER = 17;
    const ROLE_STUDY_CENTER_ACCREDIATION = 20;
    
    const ROLE_RC_EXAM_CENTER = 18;
    const ROLE_EDP_VIEW = 19;
    const ROLE_STUDENT_ESERVICE_MAKER = 21;
    const ROLE_STUDENT_ESERVICE_VERIFIER = 22;
    const ROLE_RC_EXAMINATION = 23;
    const ROLE_NODAL_CENTER = 24;
    const ROLE_TOC_MANAGER = 25;
    const ROLE_STUDENT_ESERVICE_VIEWER = 26;
    const ROLE_STUDENT_ESERVICE_APPROVER = 27;
    const ROLE_ALL_RC_EXAMINATION = 28;
    const ROLE_ASST_SSS = 29;
    const ROLE_SO_SSS = 30;
    const ROLE_JD_SSS = 31;
    const ROLE_ESVerifier_Eval = 32;
    const ROLE_ESApprover_Eval = 33;
    const ROLE_ADMISSION_VERIFIER = 34;
    const ROLE_ADMISSION_APPROVER = 35;
    const ROLE_COORDINATOR = 36;
    const ROLE_ACCOUNTS_MAKER = 37;
    const ROLE_PROJECT_MANAGER = 38;
    const ROLE_SUBJECT_EXPERT = 39;
    const ROLE_MEDIA_USER = 40;
    const ROLE_OOSC_PROJECT_MANAGER = 41;
    const ROLE_PROJECT_MANAGER_JEU = 42;
    const ROLE_RESULT_CORRECTION_VE = 43;
    const ROLE_DD_EVALUATION = 44;
    const ROLE_RCELL_STAFF = 45;
    const ROLE_SPOT_EVALUATION_CENTRE = 46;

    const ROLE_DEV = 47;

    const ROLE_RESULT_MANAGER = 48;
    const ROLE_ADMIN_VIEW = 49;
    const ROLE_AGNIVEER_VERIFIER = 50;

    
    
    const RESERVED_ROLE = [
        'SuperAdmin', 'Admin', 'RegionalCenter', 'OnDemand', 'ExamCenter', 'Examiner', 'Accountant', 'MPDD'
    ];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        $baseRules = parent::rules();

        $myRules = [
            ['name', 'required'],
            [['name'], 'unique'],
            ['name', 'match', 'pattern' => '/^[A-Za-z0-9_]+$/u', 'message' => 'Role can contain only alphanumeric characters',]
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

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
                'attributes' => ['name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['inRole'])) {
            $modelAQ->andWhere(['IN', 'role.id', $params['inRole']]);
        }
        
        if (isset($params['superAdmin']) && $params['superAdmin'] == FALSE) { 
            $modelAQ->andWhere(self::tableName() . ".id !=".self::ROLE_SUPERADMIN);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function getRoles($params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['resultCount' => caching\ModelCache::RETURN_ALL], $params)); 
    }
    
    public static function getRole($name, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['name' => $name], $params)); 
    }
    
    public static function findById($id, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params)); 
    }
    public static function findByGuid($guid, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params)); 
    }

    public static function getSuperAdminRole()
    {
        return self::findByParams(['id' => self::ROLE_SUPERADMIN]);
    }
    
    public static function getExamCenterRole()
    {
        return self::findByParams(['id' => self::ROLE_EXAMCENTER]);
    }
    
    public static function getAdminRole()
    {
        return self::findByParams(['inRole' => [self::ROLE_ADMIN, self::ROLE_SUPERADMIN], 'resultCount' => caching\ModelCache::RETURN_ALL]);
    }
    
    public static function rolesArr()
    {
        return [
            self::ROLE_EXAMCENTER => 'Exam Center',
            self::ROLE_REGIONALCENTER =>'Regional Center',
            self::ROLE_SUBADMIN => 'Sub Admin',
            self::ROLE_EXAMINER =>  'Examiner',
            self::ROLE_ACCOUNTANT => 'Accountant',
            self::ROLE_MPDD => 'MPDD',
            self::ROLE_VERIFIER => 'RC Checker',
            self::ROLE_MAKER => 'RC Maker',
            self::ROLE_ONDEMAND_MAKER => 'On Demand Maker',
            self::ROLE_ONDEMAND_CHECKER => 'On Demand Checker',
            self::ROLE_CSCWALLETMIS => 'CSC WALLET MIS',
            self::ROLE_STUDYCENTER => 'Study Center',
            self::ROLE_NEPIA_MAKER => 'Nepia Maker',
            self::ROLE_NEPIA_CHECKER => 'Nepia Checker',
            self::ROLE_PUBLIC_EXAM_CENTER => 'Public Exam Center',
            self::ROLE_RC_EXAM_CENTER => 'RC Exam Center',
            self::ROLE_EDP_VIEW => 'EDP View',
            self::ROLE_STUDY_CENTER_ACCREDIATION => 'Study Center Accrediation',
            self::ROLE_STUDENT_ESERVICE_MAKER => 'Student Eservice Maker',
            self::ROLE_STUDENT_ESERVICE_VERIFIER => 'Student Eservice Verifier',
            self::ROLE_RC_EXAMINATION => 'RC Examination',
            self::ROLE_NODAL_CENTER => 'Nodal Center',
            self::ROLE_TOC_MANAGER => 'TOC Manager',
            self::ROLE_STUDENT_ESERVICE_VIEWER => 'Eservice Viewer',
            self::ROLE_STUDENT_ESERVICE_APPROVER => 'Eservice Approver',
            self::ROLE_ALL_RC_EXAMINATION => 'ALL RC Examination',
            self::ROLE_ASST_SSS => 'Assistant SSS',
            self::ROLE_SO_SSS => 'Section Officer SSS',
            self::ROLE_JD_SSS => "JD SSS",
            self::ROLE_ESVerifier_Eval => "Eval Verifier",
            self::ROLE_ESApprover_Eval => "Eval Approver",
            self::ROLE_ADMISSION_VERIFIER => "Admission Verifier",
            self::ROLE_ADMISSION_APPROVER => "Admission Approver",
            self::ROLE_COORDINATOR => "Co-ordinator",
            self::ROLE_ACCOUNTS_MAKER => "Accounts Maker",
            self::ROLE_PROJECT_MANAGER => "Project Manager",
            self::ROLE_SUBJECT_EXPERT => "Subject Expert",
            self::ROLE_MEDIA_USER => 'Media User',
            self::ROLE_PROJECT_MANAGER_JEU => "Project Manager JEU",
            self::ROLE_RESULT_CORRECTION_VE => "Result Correction Ve",
            self::ROLE_DD_EVALUATION => "DD Evaluation",
            self::ROLE_RCELL_STAFF => "RCell Staff",
            self::ROLE_SPOT_EVALUATION_CENTRE => "Spot Evaluation Centre",

            self::ROLE_DEV => "Dev",

            self::ROLE_RESULT_MANAGER => 'Result Manager'

        ];
    }
    
    public static function getRoleNameByUserId($userId = NULL)
    {
        if($userId == NULL){
            return '';
        }
        
        $userModel = \common\models\User::findById($userId);
        if(empty($userModel)){
           return '';
        }
        
        $role = self::findById($userModel['role_id']);
        
        if(empty($role)){
            return '';
        }
        
        return $role['name'];
    }

}

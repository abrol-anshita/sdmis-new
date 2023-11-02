<?php

namespace common\components;

use common\models\AuthItem;
use Yii;
use common\models\Role;
use yii\helpers\ArrayHelper;

/**
 * Description of User
 *
 * @author Pawan Kumar
 */
class User extends \yii\web\User
{

    private $_userModules;
    private $_examCenter;
    private $_regionalCenter;
    private $_studyCentre;
    private $_userRoles;

    
    public function beforeLogin( $identity, $cookieBased, $duration )
    {
        \common\models\User::beforeUserLogin();
        
        return parent::beforeLogin($identity, $cookieBased, $duration);
    }
    
    public function afterLogin( $identity, $cookieBased, $duration )
    {
        \common\models\User::afterUserLogin($identity);
        
        return parent::afterLogin($identity, $cookieBased, $duration);
    }
    
    public function afterLogout( $identity )
    {
        \common\models\User::afterUserLogout($identity);
        
        return parent::afterLogout($identity);
    }

    public function hasModulePermission($module)
    {
        if ($this->hasSuperAdminRole()) {
            return TRUE;
        }

        return $this->can($module);

        if ($this->_userModules === NULL) {
            $params = [
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];
            $userPermission = \common\models\UserPermission::findByUserId($this->getId(), $params);
            if ($userPermission !== NULL) {
                $this->_userModules = ArrayHelper::getColumn($userPermission, 'permission_name');
            }
        }

        return ArrayHelper::isIn($module, $this->_userModules);
    }

    public function hasAdminRole()
    {
        if ($this->hasSuperAdminRole()) {
            return TRUE;
        }

        return $this->hasRole(AuthItem::ROLE_ADMIN);

        return ($this->getIdentity()->role_id === Role::ROLE_ADMIN) ? TRUE : FALSE;
    }

    public function hasExamCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_EXAMCENTER) ? TRUE : FALSE;
    }

    public function hasSuperAdminRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_SUPERADMIN) ? TRUE : FALSE;
    }

    public function hasExaminerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_EXAMINER) ? TRUE : FALSE;
    }

    public function hasRegionalCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_REGIONALCENTER) ? TRUE : FALSE;
    }

    public function hasMPDDRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_MPDD) ? TRUE : FALSE;
    }

    public function hasAccountantRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ACCOUNTANT) ? TRUE : FALSE;
    }

    public function hasSubAdminRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_SUBADMIN) ? TRUE : FALSE;
    }
    
    public function hasVerifierRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_VERIFIER) ? TRUE : FALSE;
    }
    
    public function hasMakerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_MAKER) ? TRUE : FALSE;
    }
    public function hasStudyCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDYCENTER) ? TRUE : FALSE;
    }
    
    public function hasOnDemandCheckerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ONDEMAND_CHECKER) ? TRUE : FALSE;
    }
    
    public function hasOnDemandMakerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ONDEMAND_MAKER) ? TRUE : FALSE;
    }

    public function hasCSCWalletMisRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_CSCWALLETMIS) ? TRUE : FALSE;
    }
    
    public function hasNepiaCheckerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_NEPIA_CHECKER) ? TRUE : FALSE;
    }
    
    public function hasNepiaMakerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_NEPIA_MAKER) ? TRUE : FALSE;
    }
    
    public function hasPublicExamCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_PUBLIC_EXAM_CENTER) ? TRUE : FALSE;
    }

    public function hasRcExamCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_RC_EXAM_CENTER) ? TRUE : FALSE;
    }

    public function hasEdpViewRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_EDP_VIEW) ? TRUE : FALSE;
    }

    public function hasStudyCenterAccrediationRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDY_CENTER_ACCREDIATION) ? TRUE : FALSE;
    }
    
    public function hasStudentEserviceMakerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDENT_ESERVICE_MAKER) ? TRUE : FALSE;
    }
    
    public function hasStudentEserviceVerifierRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDENT_ESERVICE_VERIFIER) ? TRUE : FALSE;
    }

    public function hasRcExaminationRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_RC_EXAMINATION) ? TRUE : FALSE;
    }
    
    public function hasNodalCenterRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_NODAL_CENTER) ? TRUE : FALSE;

    }

    public function hasTocManagerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_TOC_MANAGER) ? TRUE : FALSE;
    }
    
    public function hasStudentEserviceViewerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDENT_ESERVICE_VIEWER) ? TRUE : FALSE;
    }
    
    public function hasStudentEserviceApproverRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_STUDENT_ESERVICE_APPROVER) ? TRUE : FALSE;
    }
    
    public function hasAllRcExaminationRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ALL_RC_EXAMINATION) ? TRUE : FALSE;
    }
    
    public function hasAsstSSSRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ASST_SSS) ? TRUE : FALSE;
    }
    
    public function hasSOSSSRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_SO_SSS) ? TRUE : FALSE;
    }
    
    public function hasJDSSSRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_JD_SSS) ? TRUE : FALSE;
    }
    
    public function hasEvalVerifierRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ESVerifier_Eval) ? TRUE : FALSE;
    }
    
    public function hasEvalApproverRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_ESApprover_Eval) ? TRUE : FALSE;
    }
    
    public function hasAdmissionVerifierRole()
    {
        return !empty($this->getIdentity()) && ($this->getIdentity()->role_id == Role::ROLE_ADMISSION_VERIFIER) ? TRUE : FALSE;
    }
    
    public function hasAdmissionApproverRole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_ACCOUNTS_MAKER) ? TRUE : FALSE;
    }
    
    public function hasAccountsMakerRole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_ACCOUNTS_MAKER) ? TRUE : FALSE;
    }

    public function hasProjectManagerRole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_PROJECT_MANAGER) ? TRUE : FALSE;
    }

    public function hasProjectManagerJEURole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_PROJECT_MANAGER_JEU) ? TRUE : FALSE;
    }

    public function hasSubjectExpertRole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_SUBJECT_EXPERT) ? TRUE : FALSE;
    }
    
    public function hasMediaUserRole()
    {
        return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_MEDIA_USER) ? TRUE : FALSE;
    }
    
     public function hasRCellStaffRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_RCELL_STAFF) ? TRUE : FALSE;
    }
    
    public function hasDdEvaluationRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_DD_EVALUATION) ? TRUE : FALSE;
    }
    
    public function hasResultCorrectionVeRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_RESULT_CORRECTION_VE) ? TRUE : FALSE;
    }
    
    public function hasSpotEvaluationCentreRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_SPOT_EVALUATION_CENTRE) ? TRUE : FALSE;
    }

    public function hasDevRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_DEV) ? TRUE : FALSE;
    }

    public function hasOoscManagerRole()
    {
        $studyCenterRole = (!empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_STUDYCENTER) ? TRUE : FALSE);

        if ($studyCenterRole) {
            $userConnection = \common\models\UserConnection::findByUserId($this->getId());
            if(empty($userConnection) || empty($userConnection['study_center_id'])){
                return false;
            }
            
            $studyCenterModel = \common\models\StudyCenter::findById($userConnection['study_center_id'], [
                'isOoscCenter' => true
            ]);

            if($studyCenterModel){
                return true;
            }
        }
        
        return false;
    }
    
    public function isForeignStudyCenter()
    {
        $userConnection = \common\models\UserConnection::findByUserId($this->getId());
        if(empty($userConnection) || empty($userConnection['study_center_id'])){
            return false;
        }
        
        $studyCenterModel = \common\models\StudyCenter::findById($userConnection['study_center_id']);

        if($studyCenterModel['regional_center_code'] != \common\models\Regional::REGION_CODE_FOREIGN){
            return false;
        }
        
        return true;
    }

    public function isObeStudyCenter()
    {
        $userConnection = \common\models\UserConnection::findByUserId($this->getId());
        if(empty($userConnection) || empty($userConnection['study_center_id'])){
            return false;
        }
        
        $studyCenterModel = \common\models\StudyCenter::findById($userConnection['study_center_id']);

        if($studyCenterModel['category'] != \common\models\StudyCenter::CATEGORY_OBE){
            return false;
        }
        
        return true;
    }

    public function getExamCenter ()
    {
        if (empty($this->_examCenter)) {
            $connection = \common\models\UserConnection::findByUserId($this->getId(), [
                'notNullExamCenterCode' => true,
            ]);

            if (!empty($connection)) {
                $this->_examCenter = $connection['exam_center_code'];
            }
        }
        return $this->_examCenter;
    }

    public function getRegionalCentres ()
    {
        if (empty($this->_regionalCenter)) {
            $connection = \common\models\UserConnection::findByUserId($this->getId(), [
                'notNullRegionalCode' => true,
            ]);

            if (!empty($connection)) {
                $this->_regionalCenter = $connection['regional_code'];
            }
        }
        return $this->_regionalCenter;
    }

    public function getStudyCenter()
    {
        if (empty($this->_studyCentre)) {
            $connection = \common\models\UserConnection::findByUserId($this->getId(), [
                'notNullstudyCenterId' => true,
            ]);

            if (!empty($connection)) {
                $this->_studyCentre = $connection['study_center_id'];
            }
        }
        
        return $this->_studyCentre;
    }

    public function isStudentRegistrationEnabled() {
        $userConnection = \common\models\UserConnection::findByUserId($this->getId());
        if (empty($userConnection) || empty($userConnection['study_center_id'])) {
            return false;
        }

        $studyCentreModel = \common\models\StudyCenter::findById($userConnection['study_center_id']);

        if ($studyCentreModel['student_registration_enabled'] == 1) {
            return true;
        }

        return false;
    }

    public function hasResultManagerRole()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_RESULT_MANAGER) ? TRUE : FALSE;
    }
    
    public function hasRole($role)
    {
        if ($this->_userRoles === null) {
            $roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
            if ($roles !== null) {
                $this->_userRoles = array_keys($roles);
            }
        }

        // check if superadmin
        if (ArrayHelper::isIn(AuthItem::ROLE_SUPERADMIN, $this->_userRoles)) {
            // return true;
        }

        return ArrayHelper::isIn($role, $this->_userRoles);
    }

    public function can($permissionName, $params = [], $allowCaching = true)
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        $currentUserRole = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
        if (empty($currentUserRole)) {
            return false;
        }
        $role = array_shift($currentUserRole);
        if ($role->is_system && !$role->is_end_user_role) {
            return true;
        }

        return parent::can($permissionName, $params, $allowCaching);
    }
    
   
}

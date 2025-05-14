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

    private $_currentUserRole = null;
    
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
        return $this->hasRole(AuthItem::ROLE_EXAMCENTER);
    }

    public function hasSuperAdminRole()
    {
        return $this->hasRole(AuthItem::ROLE_SUPERADMIN);
    }

    public function hasExaminerRole()
    {
        return $this->hasRole(AuthItem::ROLE_EXAMINER);
    }

    public function hasRegionalCenterRole()
    {
        return $this->hasRole(AuthItem::ROLE_REGIONALCENTER);
    }

    public function hasMPDDRole()
    {
        return $this->hasRole(AuthItem::ROLE_MPDD);
    }

    public function hasAccountantRole()
    {
        return $this->hasRole(AuthItem::ROLE_ACCOUNTANT);
    }

    public function hasSubAdminRole()
    {
        return $this->hasRole(AuthItem::ROLE_SUBADMIN);
    }
    
    public function hasVerifierRole()
    {
        return $this->hasRole(AuthItem::ROLE_VERIFIER);
    }
    
    public function hasMakerRole()
    {
        return $this->hasRole(AuthItem::ROLE_MAKER);
    }
    public function hasStudyCenterRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDYCENTER);
    }
    
    public function hasOnDemandCheckerRole()
    {
        return $this->hasRole(AuthItem::ROLE_ONDEMAND_CHECKER);
    }
    
    public function hasOnDemandMakerRole()
    {
        return $this->hasRole(AuthItem::ROLE_ONDEMAND_MAKER);
    }

    public function hasCSCWalletMisRole()
    {
        return $this->hasRole(AuthItem::ROLE_CSCWALLETMIS);
    }
    
    public function hasNepiaCheckerRole()
    {
        return $this->hasRole(AuthItem::ROLE_NEPIA_CHECKER);
    }
    
    public function hasNepiaMakerRole()
    {
        return $this->hasRole(AuthItem::ROLE_NEPIA_MAKER);
    }
    
    public function hasPublicExamCenterRole()
    {
        return $this->hasRole(AuthItem::ROLE_PUBLIC_EXAM_CENTER);
    }

    public function hasRcExamCenterRole()
    {
        return $this->hasRole(AuthItem::ROLE_RC_EXAM_CENTER);
    }

    public function hasEdpViewRole()
    {
        return $this->hasRole(AuthItem::ROLE_EDP_VIEW);
    }

    public function hasStudyCenterAccrediationRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDY_CENTER_ACCREDIATION);
    }
    
    public function hasStudentEserviceMakerRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDENT_ESERVICE_MAKER);
    }
    
    public function hasStudentEserviceVerifierRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDENT_ESERVICE_VERIFIER);
    }

    public function hasRcExaminationRole()
    {
        return $this->hasRole(AuthItem::ROLE_RC_EXAMINATION);
    }
    
    public function hasNodalCenterRole()
    {
        return $this->hasRole(AuthItem::ROLE_NODAL_CENTER);
    }

    public function hasTocManagerRole()
    {
        return $this->hasRole(AuthItem::ROLE_TOC_MANAGER);
    }
    
    public function hasStudentEserviceViewerRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDENT_ESERVICE_VIEWER);
        // return ($this->getIdentity()->role_id == Role::ROLE_STUDENT_ESERVICE_VIEWER) ? TRUE : FALSE;
    }
    
    public function hasStudentEserviceApproverRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDENT_ESERVICE_APPROVER);
    }
    
    public function hasAllRcExaminationRole()
    {
        return $this->hasRole(AuthItem::ROLE_ALL_RC_EXAMINATION);
    }
    
    public function hasAsstSSSRole()
    {
        return $this->hasRole(AuthItem::ROLE_ASST_SSS);
    }
    
    public function hasSOSSSRole()
    {
        return $this->hasRole(AuthItem::ROLE_SO_SSS);
    }
    
    public function hasJDSSSRole()
    {
        return $this->hasRole(AuthItem::ROLE_JD_SSS);
    }
    
    public function hasEvalVerifierRole()
    {
        return $this->hasRole(AuthItem::ROLE_ESVerifier_Eval);
    }
    
    public function hasEvalApproverRole()
    {
        return $this->hasRole(AuthItem::ROLE_ESApprover_Eval);
    }
    
    public function hasAdmissionVerifierRole()
    {
        return $this->hasRole(AuthItem::ROLE_ADMISSION_VERIFIER);
    }
    
    public function hasAdmissionApproverRole()
    {
        return $this->hasRole(AuthItem::ROLE_ADMISSION_APPROVER);
    }
    
    public function hasAccountsMakerRole()
    {
        return $this->hasRole(AuthItem::ROLE_ACCOUNTS_MAKER);
        // return !empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_ACCOUNTS_MAKER) ? TRUE : FALSE;
    }

    public function hasProjectManagerRole()
    {
        return $this->hasRole(AuthItem::ROLE_PROJECT_MANAGER);
    }

    public function hasProjectManagerJEURole()
    {
        return $this->hasRole(AuthItem::ROLE_PROJECT_MANAGER_JEU);
    }

    public function hasSubjectExpertRole()
    {
        return $this->hasRole(AuthItem::ROLE_SUBJECT_EXPERT);
    }
    
    public function hasMediaUserRole()
    {
        return $this->hasRole(AuthItem::ROLE_MEDIA_USER);
    }
    
    public function hasRCellStaffRole()
    {
        return $this->hasRole(AuthItem::ROLE_RCELL_STAFF);
    }
    
    public function hasDdEvaluationRole()
    {
        return $this->hasRole(AuthItem::ROLE_DD_EVALUATION);
    }
    
    public function hasResultCorrectionVeRole()
    {
        return $this->hasRole(AuthItem::ROLE_RESULT_CORRECTION_VE);
    }
    
    public function hasSpotEvaluationCentreRole()
    {
        return $this->hasRole(AuthItem::ROLE_SPOT_EVALUATION_CENTRE);
        
    }

    public function hasDevRole()
    {
        return $this->hasRole(AuthItem::ROLE_DEV);
    }

    public function hasAdminViewRole()
    {
        return $this->hasRole(AuthItem::ROLE_ADMIN_VIEW);
    }
    
    public function hasStudyCenterProjectRole()
    {
        return $this->hasRole(AuthItem::ROLE_STUDY_CENTER_PROJECT);
    }

    public function hasAgniveerVerifierRole()
    {
        return $this->hasRole(AuthItem::ROLE_AGNIVEER_VERIFIER);
    }

    public function hasResultPlaAdminRole()
    {
        return $this->hasRole(AuthItem::ROLE_RESULT_PLA_ADMIN);
    }

    public function hasOoscManagerRole()
    {
        // $studyCenterRole = (!empty($this->getIdentity()) &&($this->getIdentity()->role_id == Role::ROLE_STUDYCENTER) ? TRUE : FALSE);
        $studyCenterRole = $this->hasRole(AuthItem::ROLE_STUDYCENTER);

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
                $this->_currentUserRole = $roles;
                $this->_userRoles = array_keys($roles);
            }
        }

         // check if superadmin
        if (ArrayHelper::isIn(AuthItem::ROLE_SUPERADMIN, $this->_userRoles)) {
             //return true;
        }
        return ArrayHelper::isIn($role, $this->_userRoles);
    }

    public function can($permissionName, $params = [], $allowCaching = true)
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        if($this->_currentUserRole === null){
            $this->_currentUserRole = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
            $this->_userRoles = array_keys($this->_currentUserRole);
        }
        $currentUserRole = $this->_currentUserRole; 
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

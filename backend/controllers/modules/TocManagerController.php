<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use components\Security;
/**
 * Description of TocManagerController
 *
 * @author Anshita
 */
class TocManagerController extends StudentController
{
    public function beforeAction($action)
    {
        //  if (!Yii::$app->user->hasTocManagerRole() && !Yii::$app->user->hasAdminRole() 
        //     && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasMakerRole() 
        //     && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if(Yii::$app->user->hasTocManagerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() ){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }

        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_TOC_MANAGER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::TOC_MANAGER_APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
    
    public function actionMarkToc(){
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $encstudentGuid = $postData['studentGuid'];
            $studentGuid = Security::cryptoAesDecrypt($encstudentGuid, Yii::$app->params['hashKey']);
            $studentParams['selectCols'] = array('id', 'application_status', 'pay_status');
            $student = \common\models\Student::findByGuid($studentGuid, $studentParams);
            $studentId = $student['id'];
            $subjects = $postData['subjects'];
            if(empty($subjects)){
                 throw new \components\exceptions\AppException(Yii::t('app', 'Invalid Request'));
            }

            $transaction = \Yii::$app->db->beginTransaction();

            try {
                foreach($subjects as $subject){
                    $subjectCode = $subject[0];
                    $tocStatus = $subject[1];
                    $comment = $subject[2];
                    $params = [
                            'resultCount' => ModelCache::RETURN_ONE,
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'subjectCode' => $subjectCode,
                            'isToc' => \common\models\StudentPreviousSubject::IS_TOC_YES
                        ];
                    $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
                  
                    if($tocStatus == \common\models\StudentPreviousSubject::TOC_STATUS_REJECTED && !empty($studentSubject)){
                        $studentSubject->delete();
                    }elseif(!empty($studentSubject)){
                        $studentSubject->transfer_of_credit_status = isset($tocStatus) && !empty($tocStatus)? $tocStatus : $studentPreviousSubject->transfer_of_credit_status;
                        $studentSubject->modified_by = Yii::$app->user->id;
                        $studentSubject->save();
                    }   
                    $studentPreviousSubject = \common\models\StudentPreviousSubject::findByStudentId($studentId, $params);
                    if(!empty($studentPreviousSubject)){
                        $studentPreviousSubject->transfer_of_credit_status = isset($tocStatus) && !empty($tocStatus)? $tocStatus : $studentPreviousSubject->transfer_of_credit_status;
                        $studentPreviousSubject->modified_by = Yii::$app->user->id;
                        $studentPreviousSubject->save();
                    }
                    if(!empty($comment)){
                        $data = [
                                'student_id' => $studentId,
                                'message' => $comment,
                                'type' => \common\models\Notification::TYPE_TOC_UPDATE,
                                'user_created_by' => Yii::$app->user->id
                            ];

                            (new \common\models\Notification)->saveNotification($data);
                    }

                }
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
    }
    
    public function actionMarkTocFee(){
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $encstudentGuid = $postData['studentGuid'];
            $studentGuid = Security::cryptoAesDecrypt($encstudentGuid, Yii::$app->params['hashKey']);
            $studentParams[ 'resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            try {
                $student = \common\models\Student::findByGuid($studentGuid, $studentParams);
                $student->is_toc_fee_due = \common\models\Student::TOC_FEE_DUE;
                $student->modified_by = Yii::$app->user->id;
                $student->save();
            }
            catch (\Exception $ex) {
                throw new \components\exceptions\AppException($ex->getMessage());
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
    }
}

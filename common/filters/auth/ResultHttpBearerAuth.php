<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Jasbeer Singh
 */
class ResultHttpBearerAuth extends HttpBearerAuth
{

    /**
     * @inheritdoc
     */
    public $userModel = [];
    public $studyCenterModel = [];
    public $authenticate = [];
    private $securityComponent = '';
    const SUCCESS_CODE = 'SUC200';

    public function authenticate($user, $request, $response)
    {
        $authToken = $request->getHeaders()->get('authToken');

        if (isset($this->authenticate['basicAuthorization']) && $this->authenticate['basicAuthorization']) {

            // for not login actions
            if (isset($this->authenticate['userAuth']) && !$this->authenticate['userAuth'] && empty($authToken)) {
                return TRUE;
            }

            if (!$authToken) {
                $this->handleFailure('ERR048', 'Not a valid auth token');
            }
            // var_dump($authToken);die;

            $this->userModel = \common\models\User::findByVerificationToken($authToken, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);

            if ($this->userModel === null) {
                $this->handleFailure('ERR049', 'User not found');
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($this->userModel->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                $this->handleFailure('ERR050', 'Not a valid user');
            }

            $this->studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id'], ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            if ($this->studyCenterModel === null) {
                $this->handleFailure('ERR051', 'Not a valid AI/AVI');
            }

        }

        
        return $this->userModel;
    }

    public function handleFailure($code, $message = null)
    {
        header('Content-Type: application/json');
        try {
            throw new \yii\web\UnauthorizedHttpException($code);
        } catch (\yii\web\UnauthorizedHttpException $ex) {
            print_r(json_encode([
                'code' => $ex->getMessage(),
                'message' => $message
            ]));
            exit;
        }
    }
}

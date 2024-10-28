<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Pawan Kumar
 */
class UserHttpBearerAuth extends HttpBearerAuth
{

    /**
     * @inheritdoc
     */
    public $model = [];
    public $publicExamAuthorization = FALSE;
    public $studentAuthorization = FALSE;
    public $sabpaisaAuthorization = FALSE;
    public $dataApiAuthorization = FALSE;

    public $sourceType = null;

    public function authenticate($user, $request, $response)
    {
        $authToken = $request->getHeaders()->get('authToken');
        if ($this->publicExamAuthorization) {
            if ($authToken === null) {
               $this->handleFailure($response);
            }
            
            $publicExamCenterFacultyModel = \common\models\PublicExamCenterFaculty::findByAuthToken($authToken);
            if (empty($publicExamCenterFacultyModel)) {
                $this->handleFailure($response);
            }

            if (!\common\models\PublicExamCenterFaculty::isTokenValid($publicExamCenterFacultyModel['auth_token_expiry_at'])) {
                $this->handleFailure($response);
            }

            $this->model['PublicExamCenterFacultyModel'] = $publicExamCenterFacultyModel;
        }

        if($this->studentAuthorization){
            $authToken = Yii::$app->request->post('authToken');
            if($authToken != Yii::$app->params['apiAuthToken']){
                $this->handleFailure($response);
            }

            return true;
        }

        if($this->sabpaisaAuthorization){
            // $authToken = Yii::$app->request->post('authToken');
            if($authToken != Yii::$app->params['authTokenBoi']){
                $this->handleFailure($response);
            }

            return true;
        }

        if($this->dataApiAuthorization){
            $tokens = Yii::$app->params['authStudentDataApiTokens'];
            if(!array_key_exists($authToken, $tokens)){
                $this->handleFailure($response);
            }
            $this->sourceType = $tokens[ $authToken ];

            return true;
        }

        return $this->model;
    }

    public function handleFailure($response)
    {
        try {
            parent::handleFailure($response);
        }
        catch (\Exception $ex) {
            print_r(json_encode([
                'status' => 0,
                'errors' => ['message' => 'Please provide valid auth key.'],
                'data' => []
            ]));
            Yii::$app->end();
        }
    }
}

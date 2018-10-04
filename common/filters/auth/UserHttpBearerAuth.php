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

    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');
        if ($this->publicExamAuthorization) {
            if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {
                echo 'pawan'; die;
               $this->handleFailure($response);
            }
            
            $publicExamCenterFacultyModel = \common\models\PublicExamCenterFaculty::findByAuthToken($matches[1]);
            if (empty($publicExamCenterFacultyModel)) {
                echo 'pawan11';
                print_r($publicExamCenterFacultyModel);die;
                //$this->handleFailure($response);
            }

//            if (!\common\models\PublicExamCenterFaculty::isTokenValid($publicExamCenterFacultyModel['auth_token_expiry_at'])) {
//                $this->handleFailure($response);
//            }

            $this->model['PublicExamCenterFacultyModel'] = $publicExamCenterFacultyModel;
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

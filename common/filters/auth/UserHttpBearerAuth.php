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
                $this->handleFailure($response);
            }
            
            print_r($matches[1]);

            $publicExamCenterFacultyModel = \common\models\PublicExamCenterFaculty::findByAuthToken($matches[1]);
            print_r($publicExamCenterFacultyModel);
            if ($publicExamCenterFacultyModel === NULL) {
                $this->handleFailure($response);
            }

            var_dump(\common\models\PublicExamCenterFaculty::isTokenValid($publicExamCenterFacultyModel['auth_token'])); die;
            if (!\common\models\PublicExamCenterFaculty::isTokenValid($publicExamCenterFacultyModel['auth_token'])) {
                $this->handleFailure($response);
            }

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
            print_r($ex->getMessage());die;
            print_r(json_encode([
                'status' => 0,
                'errors' => ['message' => 'Please provide valid auth key.'],
                'data' => []
            ]));
            Yii::$app->end();
        }
    }
}

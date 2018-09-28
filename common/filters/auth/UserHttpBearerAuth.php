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
    public $authenticate = [];

    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');
        if (isset($this->authenticate['basicAuthorization']) && $this->authenticate['basicAuthorization']) {
            if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {
                $this->handleFailure($response);
            }
            $userModel = $user->loginByAccessToken($matches[1], get_class($this));
            if ($userModel === null) {
                $this->handleFailure($response);
            }
            
            $this->model['userModel'] = $userModel;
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

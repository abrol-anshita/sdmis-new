<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Pawan Kumar
 */
class PcpHttpBearerAuth extends HttpBearerAuth
{

    /**
     * @inheritdoc
     */
    public $model = [];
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

            $this->_validateToken($authToken);

            // if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {
            //     $this->handleFailure('ERR048');
            // }

            // $studentModel = \common\models\Student::findByVerificationToken($matches[1]);

            // if ($studentModel === null) {
            //     $this->handleFailure('ERR049');
            // }

            // $this->model['studentModel'] = $studentModel;
            // $this->model['verificationToken'] = $studentModel->auth_token;
        }

        //        if (isset($this->authenticate['languageAuthorization']) && $this->authenticate['languageAuthorization']) {
        //
        //            if ($languageHeader == NULL) {
        //                $this->handleFailure('ERR053');
        //            }
        //        }

        return $this->model;
    }

    private function _validateToken($authToken)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => Yii::$app->params['examcentre-api-url'] . "eaccr/study-centre/details",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "authToken: " . $authToken, //Bearer eszuVrS-1d8qPm5_q4bKJJYn-zG376hJ
                "Cache-Control: no-cache",
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        // var_dump($response);die;

        curl_close($curl);

        if ($err) {
            $this->handleFailure('ERR048', 'Auth Token is not valid');
        }
        $respArr = json_decode($response, true);
        if (!is_array($respArr) || !isset($respArr['data'])) {
            $this->handleFailure('ERR049', 'AI data is invalid');
        }
        $code = $respArr['code'] ?? '';
        if ($code !== self::SUCCESS_CODE) {
            $this->handleFailure($code, 'Token not verfied');
        }
        $data = $respArr['data'];
        // var_dump($data);die;                
        Yii::$app->webserviceSecure->setIV(Yii::$app->params['security-iv-ai']);
        Yii::$app->webserviceSecure->setKey(Yii::$app->params['security-key-ai']);
        $decodedDataStr = Yii::$app->webserviceSecure->decrypt($data);

        // echo $response;
        if (!$decodedDataStr) {
            $this->handleFailure('ERR050', 'AI data invalid encryption');
        }
        
        $decodedData = json_decode($decodedDataStr, true);
        if (!is_array($decodedData)) {
            $this->handleFailure('ERR051', 'AI data is incomplete');
        }
        
        $ai_code = $decodedData['ai_code'] ?? '';
        $studyCenterModel = \common\models\StudyCenter::findByCode($ai_code);
        if (!$studyCenterModel) {
            $this->handleFailure('ERR052', 'AI code is invalid');
        }
        Yii::$app->session->set('studyCenterModel', $studyCenterModel);
        return true;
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

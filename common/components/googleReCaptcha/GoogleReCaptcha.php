<?php
namespace common\components\googleReCaptcha;

use Yii;
use yii\base\Action;
use yii\base\Component;


/**
 * Description of GoogleReCaptcha
 *
 * @author Jaspreet Kaur
 */
class GoogleReCaptcha extends Action
{
    private $url =  "https://www.google.com/recaptcha/api/siteverify";
    private $secretKey;
    public $userResponseToken;

    public function init()
    {
        $this->secretKey =  Yii::$app->params['secretKey'];

        return parent::init();
    }

    public function verify()
    {
        $userToken = Yii::$app->request->post('g-recaptcha-response');
        $post_data = "secret=".$this->secretKey."&response=$userToken";
        return $this->verifyUserToken($post_data);
    }


    private function verifyUserToken($post)
    {
        $headers = array();

        $headers = [
            'Content-Type: application/x-www-form-urlencoded; charset=utf-8', 
            'Content-Length: ' . strlen($post)
        ];

        $curl = curl_init($this->url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $post);
        
        $response = curl_exec($curl);
        $responseCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        //print_r($response); die;

        if($responseCode == 200) {
            try {
                $response = json_decode($response,true);
                return isset($response['success']) ? (boolean) $response['success'] : false;
            } catch (\Exception $th) {
            }
        }
        return false;
    } 

} 
  
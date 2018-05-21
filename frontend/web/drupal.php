<?php
//https://www.drupal.org/project/restws/issues/1913358
//https://www.drupal.org/project/restws/issues/2301237
//https://www.drupal.org/project/restws/issues/2301237

Class RestWs
{
    public $response;
    public $error;
    public $info;
    
    public $username = 'restwspawan';
    public $password = 'password';
    public $baseUrl = 'http://dev.durpal.com.au';
    
    public function __construct()
    {
        $this->authentication();  
    }
    public function authentication()
    {
        $endPoint = $this->baseUrl . '/restws/session/token';
        $headers = [
            'Content-Type: application/json'
        ];
        $params = [
            'baseAuth' => "$this->username:$this->password"
        ];
        $this->sendRequest($endPoint, NULL, $headers, $params);
        
        $this->token = substr($this->response, (strlen($this->response) - 43));

        preg_match('/^Set-Cookie:\s*([^;]*)/mi', $this->response, $m);
        $this->cookie = $m[1];
    }

    public function createArticle($postParams)
    {
        $headers = [
            'Content-type: application/json',
            "X-CSRF-Token: $this->token",
            "Cookie: $this->cookie"
        ];
       
        $endPoint = $this->baseUrl . '/node';
        $this->sendRequest($endPoint, json_encode($postParams), $headers, ['postRequest' => TRUE]);
        print "<pre>";
        print_r($this->response);die;
    }
    
    public function encodedImage($image)
    {
        $type = pathinfo($image, PATHINFO_EXTENSION);
        $data = file_get_contents($image);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }

    public function updateArticle($nodeId, $postParams)
    {
        
        $headers = [
            'Content-type: application/json',
            "X-CSRF-Token: $this->token",
            "Cookie: $this->cookie"
        ];
       
        $endPoint = $this->baseUrl . '/node/'.$nodeId;
        $this->sendRequest($endPoint, json_encode($postParams), $headers, ['putRequest' => TRUE]);
        print "<pre>";
        print_r($this->response);die; 
    }
    
    public function getUsers()
    {
        $headers = [
            'Content-type: application/json',
            "X-CSRF-Token: $this->token",
            "Cookie: $this->cookie"
        ];

        $endPoint = $this->baseUrl . '/node.json?type=user';
        $this->sendRequest($endPoint, NULL, $headers);
        print "<pre>";
        print_r($this->response);
        die;
    }
    
    public function createUser($userData)
    {
        $headers = [
            'Content-type: application/json',
            "X-CSRF-Token: $this->token",
            "Cookie: $this->cookie"
        ];

        $endPoint = $this->baseUrl . '/user.json';
        $this->sendRequest($endPoint, json_encode($userData), $headers, ['postRequest' => TRUE]);
        print "<pre>";
        print_r($this->response);
        die;  
    }

    public function sendRequest($endPoint, $postParams = NULL, $headers = NULL, $params = [])
    {
        $curl = curl_init();
        if (isset($params['putRequest']) && $params['putRequest']) {
            curl_setopt($curl, CURLOPT_POST, FALSE);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postParams);
        }
        else if (isset($params['postRequest']) && $params['postRequest']) {
            curl_setopt($curl, CURLOPT_POST, TRUE);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postParams);
        }

        if (isset($params['baseAuth'])) {
            curl_setopt($curl, CURLOPT_USERPWD, $params['baseAuth']);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_HEADER, 1);
        }

        curl_setopt($curl, CURLOPT_URL, $endPoint);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);

        $this->response = curl_exec($curl);
        $this->error = curl_error($curl);
        $this->info = curl_getinfo($curl);

        curl_close($curl);
    }

}


$restws = new RestWs;

// Create a Article
$articleData = [
    'title' => ' Pawan Kumar',
    'author' => 1,
    'type' => 'article',
    'body' => [
        'value' => 'hi there i wana asdasd !',
        'summary' => 'hi there asdas adasd ',
        'format' => 'full_html'
    ],
    //'field_image' => $restws->encodedImage($imagePath),
    // 'field_txtfile' => $restws->encodedImage($filePath),
    'status' => 1,
];
//$restws->createArticle($articleData);

//Update a Article
$updateArticleData = [
    'title' => 'Cricket Posting',
    'body' => [
        'value' => 'hi there i wana asdasd !',
        'summary' => 'hi there asdas adasd ',
        'format' => 'full_html'
    ],
];
//$restws->updateArticle(7, $updateArticleData);

//Get Users
//$restws->getUsers();

//Create User
//$createUser = [
//    'mail' => 'pawan1@local.com',
//    'name' => 'pawankumar',
//    //"roles" => ['value' => 4],
//    'status' => 1
//];
//$restws->createUser($createUser);

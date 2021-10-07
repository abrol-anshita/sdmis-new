<?php

namespace components;

use Yii;
use yii\base\Component;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;

class AmazonS3 extends Component
{
    public $directory;
    public $dirName;
    
    public $key;
    public $secret;
    public $bucket;
    public $region;
    
    public $s3BucketName;
    private $s3Client;
    public $result;
    public $error;
    
    public $existingStudentBucket = FALSE;
        
    public function init()
    {
        $this->key = Yii::$app->params['amazons3.key'];
        $this->secret = Yii::$app->params['amazons3.secret'];
        $this->region = Yii::$app->params['amazons3.region'];
        $this->bucket = Yii::$app->params['amazons3.bucket'];
        
        $bucketName = $this->bucket;
        if ($this->directory && !empty($this->dirName)) {
            $bucketName = $this->bucket . '/' . $this->dirName;
        }

        $this->bucket = $bucketName;
        if ($this->existingStudentBucket) {
            $this->bucket = $this->existingStudentBucket;
        }

        // Instantiate the S3 client with your AWS credentials
        $this->s3Client = new S3Client(array(
            'credentials' => array(
                'key' => $this->key,
                'secret' => $this->secret
            ),
            'region' => $this->region,
            'version' => 'latest'
        ));

        parent::init();
    }
    
    public function getPrivateMediaUrl($mediaPath, $lookupExistingStudent = false)
    {
        $parseUrl = parse_url($mediaPath, PHP_URL_PATH);
        $key = ltrim($parseUrl, "/");
 
        if( $lookupExistingStudent && strpos($mediaPath, Yii::$app->params['existing_learner.bucket'])){
            $this->bucket = Yii::$app->params['existing_learner.bucket'];
        }else{
            $this->bucket = Yii::$app->params['amazons3.bucket'];
        }

        $url_creator = $this->s3Client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key' => $key
        ]);

        $minutes  = Yii::$app->params['aws.url.validity.minutes'];
        $request = $this->s3Client->createPresignedRequest($url_creator, "+$minutes minutes");
        return (string) $request->getUri();
    }

    public function getDownloadMediaUrl($mediaPath, $filename, $lookupExistingStudent = false)
    {
        $parseUrl = parse_url($mediaPath, PHP_URL_PATH);
        $key = ltrim($parseUrl, "/");
 
        if( $lookupExistingStudent && strpos($mediaPath, Yii::$app->params['existing_learner.bucket'])){
            $this->bucket = Yii::$app->params['existing_learner.bucket'];
        }else{
            $this->bucket = Yii::$app->params['amazons3.bucket'];
        }

        $url_creator = $this->s3Client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key' => $key,
            'ResponseContentType' => 'application/octet-stream',
            'ResponseContentDisposition' => 'attachment; filename="'.$filename.'"'
        ]);

        $minutes  = Yii::$app->params['aws.url.validity.minutes'];
        $request = $this->s3Client->createPresignedRequest($url_creator, "+$minutes minutes");
        return (string) $request->getUri();
    }

    public function getS3DocumentObject($mediaPath, $lookupExistingStudent = false)
    {
        $parseUrl = parse_url($mediaPath, PHP_URL_PATH);
        $key = ltrim($parseUrl, "/");

        if( $lookupExistingStudent && strpos($mediaPath, Yii::$app->params['existing_learner.bucket'])){
            $this->bucket = Yii::$app->params['existing_learner.bucket'];
       }

        $s3Object = $this->s3Client->getObject([
            'Bucket' => $this->bucket,
            'Key' => $key
        ]);

          return $s3Object;
    }

    public function uploadFile($bucketKeyPath, $absoluteSourceFilePath, $acl = 'public-read')
    {
        try {
            
            $fileContent = file_get_contents($absoluteSourceFilePath);
            $this->result = $this->s3Client->putObject(array(
                'Bucket' => $this->bucket,
                'Key'    => $bucketKeyPath,
                'Body'   => $fileContent,
//                'ACL'    => $acl,
                'CacheControl'  => 'max-age=172800',
                'ContentType' => mime_content_type($absoluteSourceFilePath)
            ));
            
            return $this->result;
        } 
        catch (S3Exception $e) {
            $this->error = $e->getMessage();
        }
        
        return false;
    }
    
    public function deleteFile($bucketKeyPath)
    {
        try {
            $this->result = $this->s3Client->deleteObject(array(
                'Bucket' => $this->bucket,
                'Key'    => $bucketKeyPath,
            ));
            
            return true;
        } 
        catch (S3Exception $e) {
            $this->error = $e->getMessage();
        }
        
        return false;
    }
    
    /**
     * 
     * @param type $bucketKeyPathArr [['key' => our Object Key1]['key' => our Object Key1]]
     * @return boolean
     */
    public function deleteMultipleFiles($bucketKeyPathArr)
    {
         try {
            $this->result = $this->s3Client->deleteObjects(array(
                'Bucket' => $this->bucket,
                'Delete' => [
                    'Objects' => $bucketKeyPathArr
                ],
            ));
            
            return true;
        } 
        catch (S3Exception $e) {
            $this->error = $e->getMessage();
        }
        
        return false;
    }
}

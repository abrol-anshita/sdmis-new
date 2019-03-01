<?php
namespace common\components;


use Yii;
use yii\base\Component;
use Aws\Rekognition\RekognitionClient;

/**
 * Description of AmazonRekognition
 *
 * @author Pawan
 */
class AmazonRekognition extends Component
{
    private $amazons3Key;
    private $amazons3Secret;
    private $amazonBucketName;
    
    private $rekognitionClient;
    private $s3MediaUrl;
    private $s3FileUniqueName;
    private $s3FileRelativePath;
    private $fileUploadObj;
    public $result;
    public $error;
    
    public function init()
    {
        $this->amazons3Key = 'AKIAIBIR5E6ATVIX3CPQ';
        $this->amazons3Secret = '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';
        $this->amazonBucketName = 'nios-rekognition';

        //Initilize sqs client
        $this->rekognitionClient = new RekognitionClient(array(
            'credentials' => array(
                'key' => $this->amazons3Key,
                'secret' => $this->amazons3Secret
            ),
            'region' => 'ap-south-1',
            'version' => 'latest'
        ));

        parent::init();
    }

    public function detectFace($mediaUrl)
    {
        ini_set('exif.encode_unicode', 'UTF-8');
 
        $result = $this->rekognitionClient->detectFaces(array(
            'Image' => array(
                'Bytes' => file_get_contents($mediaUrl),
            ),
            'Attributes' => ['ALL'],
          )
        );
        
        print "<pre>";
        print_r($result); die;

        return $result;
 
    }

    public function downloadRemoteMedia($mediaUrl)
    {
        try {
            // Download image from cloudinary to local
            $uploadPostFix = 'rekognition/' . date('Y/M/d');
            $uploadDir = $this->fileUploadObj->uploadDir . '/' . $uploadPostFix;
            $this->fileUploadObj->createDirectory($uploadDir);

            $ext = \components\Helper::getImageExtensionByMimeType($mediaUrl);
            $this->s3FileUniqueName = $this->fileUploadObj->generateRandomFileName($uploadDir, $ext);
            $this->s3FileRelativePath = $uploadPostFix . "/" . $this->s3FileUniqueName;
            $imgAbsoluteLocalPath = $uploadDir . "/" . $this->s3FileUniqueName;

            //Download File Locally
            \components\Helper::DownloadRemoteFile($mediaUrl, $imgAbsoluteLocalPath);

            //Upload Local image to amazon S3
            $s3FilePath = $uploadPostFix . '/' . $this->s3FileUniqueName;
            $s3Result = $this->fileUploadObj->uploadFiletoS3($imgAbsoluteLocalPath, $s3FilePath);
            $this->s3MediaUrl = $s3Result['ObjectURL'];
            
            // Delete image from server
            $this->fileUploadObj->deleteLocalFile($this->s3FileRelativePath);
        }
        catch (\Exception $ex) {
            if (!empty($this->s3FileRelativePath)) {
                // Delete image from server
                $this->fileUploadObj->deleteLocalFile($this->s3FileRelativePath);
            }

            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return TRUE;
    }
}

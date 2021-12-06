<?php

namespace frontend\controllers;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\caching\ModelCache;

/**
 * Description of TmaController
 *
 * @author Hp
 */
class TmaController extends AppController
{

    private $studentId = 0;
    private $_studentModel = NULL;
    use \frontend\controllers\traits\MigrateStudentTrait;
    
    /**
     * {@inheritdoc}
     */
    

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }

    public function actionIndex()
    {
        
        $params = [
            
            'joinStudentSubject' => true,
            'studentId' => $this->_studentModel->id,
            'academicYearCode' => \common\models\AcademicYear::getAcademicYears([
                'isActive' => 1
            ]),
            'isVerified' => \common\models\Tma::IS_VERIFIED_YES,
            'courseCode' => $this->_studentModel->course_code,
        ];

        $model = \common\models\Tma::getAllTmaPapers($params);
        
        if(empty($model)) {
           $this->setErrorMessage("Sorry, You canot download Tma as there is no Assignments Available");
           return $this->redirect(\yii\helpers\Url::toRoute(['/home/dashboard']));
        }

        $result = [];
        foreach($model as $tma){
            $subjectCode = $tma->subjectCode->code;
            $result[$subjectCode][] = $tma;
            
        }

        return $this->render('index', [
            'tma' => $result,
            'old' => $model
                    
        ]);
    }

    public function actionDownload($guid)
    {
        $model = \common\models\Tma::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }
        $response = Yii::$app->amazons3->getDownloadMediaUrl($model->media->cdn_path, $model->media->filename);
        // $response = Yii::$app->getResponse();
        // $response->setDownloadHeaders($model['filename'], 'application/pdf', false);
        // $response->content = base64_decode($model['filecontent']);
        
    }
	
	 public function actionSingleTma()
    {
        return $this->render('single-tma');
        
    }
    
}

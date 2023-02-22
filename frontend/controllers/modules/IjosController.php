<?php

namespace frontend\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use frontend\controllers\AppController;
use yii\helpers\Url;
use components\Helper;

/**
 * Description of IjosController
 *
 * @author vikas
 */
class IjosController extends AppController
{
    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        
        Yii::$app->session->set('ijos_header', true);
        
        return $parentAction;
    }

    public function actionIjos()
    {
        return $this->render('ijos');
    }
	public function actionAboutJournal()
    {
     return $this->render('about-the-journal');
    }
    public function actionFrequencyOfPublications()
    {
     return $this->render('frequency-of-publications');
    }
    public function actionFormatOfPublications()
    {
     return $this->render('format-of-publications');
    }
    public function actionAnnouncement()
    {
     return $this->render('announcement');
    }
    public function actionIssues()
    {
     return $this->render('issues');
    }
    public function actionPolicy()
    {
     return $this->render('policy');
    }
    public function actionReviewPolicy()
    {
     return $this->render('review-policy');
    }
    public function actionPlagiarismPolicy()
    {
     return $this->render('plagiarism-policy');
    }
    public function actionPublishingEthics()
    {
     return $this->render('publishing-ethics');
    }
    public function actionGuidelinesAuthors()
    {
     return $this->render('guidelines-authors');
    }
    public function actionContact()
    {
     return $this->render('contact');
    }
    public function actionEditorialBoard()
    {
     return $this->render('editorial-board');
    }
}

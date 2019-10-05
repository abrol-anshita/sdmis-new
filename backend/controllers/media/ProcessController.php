<?php
namespace backend\controllers\media;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
use Yii;
/**
 * Description of ProcessController
 *
 * @author Pawan Kumar
 */
class ProcessController extends \backend\controllers\AdminController
{

//    public function actionIndex()
//    {
//        $params = [
//            'selectCols' => [
//                'media.cdn_path'
//            ]
//        ];
//        $type = \common\models\StudentDocument::PHOTO;
//        $documents = \common\models\Student::findStudentsDocument($type, $params);
//        print "<pre>";
//        print_r($documents);die;
//        
//    }
    
     public function actionMissing()
    {
        $searchModel = new \common\models\search\MissingDocumentSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('missing', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

}

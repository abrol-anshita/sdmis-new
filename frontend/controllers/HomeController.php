<?php

namespace frontend\controllers;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AppController
{
    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionDashboard()
    {
        return $this->render('dashboard');
    }
    
    public function actionFirst()
    {
        return $this->render('first');
    }
    
    public function actionSecond()
    {
        return $this->render('second');
    }
    
     public function actionThird()
    {
        return $this->render('third');
    }
    public function actionError()
    {
        return $this->render('error');
    }
    public function actionAdmission()
    {
        return $this->render('admission');
    }
    public function actionExamResults()
    {
        return $this->render('exam-results');
    }
    public function actionEServices()
    {
        return $this->render('e-services');
    }
    public function actionNotification()
    {
        return $this->render('notification');
    }
    public function actionNotificationDetail()
    {
        return $this->render('notification-detail');
    }
    public function actionNewsList()
    {
        return $this->render('news-list');
    }
    public function actionNewsDetail()
    {
        return $this->render('news-detail');
    }
    public function actionStudyMetrialDownload()
    {
        return $this->render('study-metrial-download');
    }
    public function actionMyDocument()
    {
        return $this->render('my-document'); 
    }
    public function actionMainHome()
    {
        return $this->render('main-home'); 
    }
    public function actionSuccess()
    {
        return $this->render('success'); 
    }
    public function actionThankyou()
    {
        return $this->render('thankyou'); 
    }
    public function actionVocalHome()
    {
        return $this->render('vocal-home'); 
    }
}


<?php
namespace console\controllers\import;

use Yii;

/**
 * Description of ImportController
 *
 * @author Ravi Sikarwar
 */
class ImportController extends \yii\console\Controller
{
    
    //Connection for old fieldandgames
    const FROM_DB_HOST = "localhost";//"52.64.72.54"; //countrynews
    const FROM_DB_USERNAME = "root";//"rfansunite";
    const FROM_DB_PASSWORD = "";//"DLCMtvNsBhUBCbzn";
    const FROM_DB_NAME = "nios-v1";//"fansunite_migrate";
    
    const RECORDS_LIMIT = 1;
    const EXPORT_COLUMN_NAME = 'export_id';
    
    private $dbObj;
    
    public function beforeAction($action)
    {
        // Connect  DB
        $this->connectDatabse();
            
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        set_time_limit(0);

        try {
            // Import Country
            $this->getCountryAndImport();

            // Import States
            //$this->getStateAndImport();

            // Import District
            //$this->getDistrictAndImport();

            echo "Import Successful";
            exit;
        }
        catch (\Exception $e) {
            print $e;
        }
    }

    /**
     * Function to create a database connection
     */
    private function connectDatabse()
    {
        $this->dbObj = new \PDO("mysql:host=".self::FROM_DB_HOST.";dbname=".self::FROM_DB_NAME, self::FROM_DB_USERNAME, self::FROM_DB_PASSWORD, [\PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8']);
        $this->dbObj->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }
    
    private function getCountryAndImport()
    {
        print "Importing Country" . \PHP_EOL;
        print "==========================" . \PHP_EOL;

        $countries = $this->getData("SELECT * FROM country");
        foreach ($countries as $country) {
            $countryModel = $this->importCountry($country);
            if ($countryModel!==NULL) {
                $this->getStatesAndImport($countryModel);
                //$this->execute("UPDATE sport set " . self::EXPORT_COLUMN_NAME . " = {$new_blog_id} where id = {$sport->id}");
            }
        }
    }
    
     private function importCountry($country)
    {
        print "Creating : " . $country->name . \PHP_EOL;

        $countryModel = new \common\models\location\Country;
        // Create new blog into new database
        $data = [

            "name" => $country->name,
            "code" => $this->_checkCountryCode($country->name),
            "is_active" => 1,
            "is_deleted" => 0,
        ];

        // Set blog attributes
        $countryModel->setAttributes($data);

        // save the blog
        if ($countryModel->save(false)) {
            return $countryModel;
        }
        else {
            print_r($countryModel->errors);
            print "\n";
            return false;
        }
    }
    
    private function _checkCountryCode($countryName)
    {

        $code = [

            'India' => 991,
            'Qatar' => 974,
            'Saudi Arabia' => 966,
            'U.A.E' => 971,
            'Kingdom of Bahrain' => 973,
            'Kuwait' => 965,
            'Sultanate Of Oman' => 968,
            'Nepal' => 977
        ];
        if (in_array($countryName, $code)) {
            return $code[$countryName];
        }
    }
    
    private function getStatesAndImport($countryModel)
    {
        // get states based on country
        $stateModel = $this->getData("SELECT * FROM study_center_states where `country_id`={$countryModel->id}");
        foreach ($stateModel as $states) {
            $countryModel = $this->ImportStates($states);
            //if ($countryModel !== NULL) {
            // $this->getStatesAndImport($countryModel);
            //$this->execute("UPDATE sport set " . self::EXPORT_COLUMN_NAME . " = {$new_blog_id} where id = {$sport->id}");
            //}
        }
    }

    private function ImportStates()
    {
        
        
    }

    private function getSportsAndImport()
    {
        print "Importing Sports" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        $sports = $this->getData("SELECT * FROM sport where ".self::EXPORT_COLUMN_NAME." IS NULL");
            
        foreach ($sports as $sport) {
            $new_blog_id = $this->importSport($sport);

            if($new_blog_id) {
                $this->execute("UPDATE sport set ".self::EXPORT_COLUMN_NAME." = {$new_blog_id} where id = {$sport->id}");
            }
        }
    }

    /**
     * Import all the users
     */
    private function importUsers()
    {
        print "Importing Users" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        $users = $this->getData("SELECT id from user where ".self::EXPORT_COLUMN_NAME." IS NULL");
        
        foreach ($users as $userToImport) {
            $new_users_id = $this->importUser($userToImport->id);

            if($new_users_id) {
                $this->execute("UPDATE user set ".self::EXPORT_COLUMN_NAME." = {$new_users_id} where id = {$userToImport->id}");
            }
        }
        
        if (count($users) <= 0) {
            return true;
        }
        
        print "Creating Users Author Role" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        //get users with posts
        $usersWithArticles = $this->getData("SELECT DISTINCT u.". self::EXPORT_COLUMN_NAME .",b.". self::EXPORT_COLUMN_NAME ." as blog_id from post p inner join user u on u.id = p.created_by inner join blog b on b.id = p.blog_id group by u.id,p.blog_id");
        
        $roleId = \common\models\Role::ROLE_BLOG_LEAD_AUTHOR;
        foreach($usersWithArticles as $user) {            
            $checkUserRole = \common\models\UserRole::findOne(['user_id' => $user->{self::EXPORT_COLUMN_NAME}, 'blog_id' => $user->blog_id, 'role_id' => $roleId ]);
            if($checkUserRole === NULL) {
                // save user author role
                $userRoleModel = new \common\models\UserRole;
                    $attributes = [
                        'channel_id' => self::CHANNEL_ID,
                        'network_id' => self::NETWORK_ID,
                        'user_id' => $user->{self::EXPORT_COLUMN_NAME},
                        'blog_id' => $user->blog_id,
                    ];
                $userRoleModel->saveUserRole($attributes, $roleId);            
            }
        }
        return true;
    }

    /**
     * This function import blogs into new database.
     */
    private function importBlog($blog)
    {
        print "Creating Blog: " . $blog->title . \PHP_EOL;
        
        $blogTags = $this->getData("SELECT tag.title FROM blog_tag INNER JOIN tag ON tag.id = blog_tag.tag_id where blog_id = {$blog->id}");
        
        $tags = [];
        foreach($blogTags as $blogTag) {
            $tags[] = $blogTag->title;
        }
        
        $blogModel = new \common\models\Blog;

        // Create new blog into new database
        $data = [
            "network_id" => self::NETWORK_ID,
            "title" => $blog->title,
            'url_prefix' => $blog->url_prefix,
            'type' => \common\models\Blog::TYPE_BLOG,
            "keywords" => empty($tags) ? NULL : implode(',', $tags),
            "short_description" => $blog->short_description,
            "is_default" => $blog->is_fansunite == 1 ? 1 : 0,
            "meta_title" => $blog->meta_title,
            "meta_description" => $blog->meta_description,
            "meta_keywords" => $blog->meta_keywords,
            "status" => $blog->status,
            "created_at" => $blog->created_at,
            "updated_at" => $blog->updated_at
        ];
        
        // Save cover media if any
        if(!empty($blog->cover_media_id)) {
            $blogModel->cover_media_id = $this->saveMedia($blog->cover_media_id);             
        }
        
        // Save thumb media if any
        if(!empty($blog->thumb_media_id)) {
            $blogModel->thumb_media_id = $this->saveMedia($blog->thumb_media_id); 
        }
        
        // Set blog attributes
        $blogModel->setAttributes($data);
        
        // save the blog
        if($blogModel->save(false)) {
            $blogSettings = $this->getData("SELECT * FROM blog_setting where blog_id = {$blog->id}", 'one');
            
            if($blogSettings && count($blogSettings) > 0) {
                $blogSettingModel = \common\models\BlogSetting::find()->where('blog_id = ' . $blogModel->id)->one();                
                $settingData = [
                    "contact_email" => $blogSettings->email,
                    "contact_phone" => $blogSettings->phone,
                    "contact_address" => $blogSettings->address,
                    "contact_city" => $blogSettings->city,
                    "contact_state" => null,
                    "contact_postcode" => $blogSettings->post_code,
                    "facebook_url" => $blogSettings->facebook_url,
                    "linkedin_url" => $blogSettings->linkedin_url,
                    "google_url" => $blogSettings->google_url,
                    "twitter_url" => $blogSettings->twitter_url,
                    "pinterest_url" => $blogSettings->pinterest_url,
                    "instagram_url" => $blogSettings->instagram_url,
                    "website_url" => $blogSettings->website_url1,
                    "is_allow_comments" => $blogSettings->allow_comments,
                    "created_at" => $blogSettings->created_at,
                    "updated_at" => $blogSettings->updated_at
                ];
                
                $blogSettingModel->setAttributes($settingData);
                $blogSettingModel->save(FALSE);
            }

            return $blogModel->id;
        }
        else {
            print_r($blogModel->errors);
            print "\n";
            return false;
        }
    }
    
    /**
     * This function import sport into new database.
     */
   
    
    public function actionUpdatePostTime()
    {
        print "Updating Post time" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        $articles = $this->getData("SELECT post.post_type, post.published_at, post.created_at, post.".self::EXPORT_COLUMN_NAME.", event_info.start_date, event_info.end_date from post left join event_info on event_info.post_id = post.id");
        foreach ($articles as $article) {
            $data = [
                'published_at' => $this->convertTime($article->published_at,'UTC','Australia/Melbourne','U'),
                'created_at' => $this->convertTime($article->created_at,'UTC','Australia/Melbourne','U'),
            ];
            
            if($article->post_type == 'event' && $article->start_date == 0) {
                $data['status'] = \common\models\Article::STATUS_DRAFT; 
            }
            
            ///update article fields
            \common\models\Article::updateAll(
                $data,
                'id=:id',
                [':id' => $article->{self::EXPORT_COLUMN_NAME}]
            );
                    
            if($article->post_type == 'event') {
                $eventData = [
                    'start_date' => null,
                    'end_date' => null,
                ];

                if ($article->start_date > 0) {
                    $eventData['start_date'] = $this->convertTime($article->start_date, 'Australia/Melbourne', 'Australia/Melbourne', 'Y-m-d h:i:s');
                }

                if ($article->end_date > 0) {
                    $eventData['end_date'] = $this->convertTime($article->end_date, 'Australia/Melbourne', 'Australia/Melbourne', 'Y-m-d h:i:s');
                }

                ///update article fields
                \common\models\Event::updateAll(
                    $eventData,
                    'article_id=:articleId',
                    [':articleId' => $article->{self::EXPORT_COLUMN_NAME}]
                );
            }
        }
    }
    
    private function convertTime($timestamp, $toTimezone, $fromTimezone, $format)
    {
        return \components\Helper::getTimezoneDateTime($timestamp, $toTimezone, $format, $fromTimezone);
    }
    
    private function setParentPage()
    {
        print "Setting Parent Pages" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        // Get Pages
        $pages = $this->getData("SELECT * FROM page where ".self::EXPORT_COLUMN_NAME." IS NOT NULL and parent_id = 0");
        
        foreach ($pages as $page) {
            $childPages = $this->getData("SELECT * FROM page where parent_id = {$page->id}");
            
            foreach($childPages as $childPage) {
                $data = [
                    'parent_page_id' => $page->{self::EXPORT_COLUMN_NAME},
                ];

                ///update page
                \common\models\Page::updateAll(
                    $data,
                    'id=:id',
                    [':id' => $childPage->{self::EXPORT_COLUMN_NAME}]
                );
            }            
        }
    }

    /**
    * This function import article to new database
    */
    private function importArticles()
    {
        print "Importing Articles" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        // Get Articles
        $articles = $this->getData("SELECT post.*, user.".self::EXPORT_COLUMN_NAME." as userId, blog.".self::EXPORT_COLUMN_NAME." as blogId, sport.".self::EXPORT_COLUMN_NAME." as sportId from post inner join user on user.id = post.created_by inner join blog on blog.id = post.blog_id left join sport on sport.id = post.sport_id where post.".self::EXPORT_COLUMN_NAME." IS NULL ORDER BY published_at ASC, id ASC LIMIT 0, ".self::RECORDS_LIMIT);
        //print_r($articles);exit;

        foreach ($articles as $article) {
            print "Importing article: {$article->title}" . \PHP_EOL;
            
            $articleMedias = $this->getData("SELECT post_asset.media_id, media.caption, media.".self::EXPORT_COLUMN_NAME." from post_asset inner join media on post_asset.media_id = media.id where post_asset.post_id = {$article->id} order by post_asset.display_order ASC");
            $mediaIds = [];
            $featuredMedia = NULL;
            foreach($articleMedias as $media) {
                $mediaId = ($media->{self::EXPORT_COLUMN_NAME} === NULL) ? $this->saveMedia($media->media_id, $media->caption) : $media->{self::EXPORT_COLUMN_NAME};
                                
                if($media->media_id == $article->asset_media_id) {
                    $featuredMedia = $mediaId;
                }
                
                $mediaIds[] = $mediaId;
            }   
            
            $blogsArr = array_filter([$article->blogId, $article->sportId]);
        
            // Create new article into new database
            $postData = [
                'network_id' => self::NETWORK_ID,
                'title' => $article->title,
                'content' => $article->content,
                'blogs' => $blogsArr, // remove empty value from $blogArr
                'channel_blog_id' => (!empty($article->sportId)) ? $article->sportId : NULL,
                "type" => $article->post_type,
                'media_ids' => implode(',', $mediaIds),
                'media_id' => $featuredMedia,
                'status' => $article->published_status,
                'user_id' => $article->userId,
                'published_at' => $this->convertTime($article->published_at,'UTC','Australia/Melbourne','d-m-Y h:i a')
            ];
            
            if($article->post_type == 'event') {
                $event = $this->getData("SELECT * from event_info where post_id = {$article->id}", 'one');
                if(!empty($event) && count($event) > 0) {
                    $eventData = [
                        'venue' => $event->venue,
                        'address1' => $event->address,
                        'suburb' => $event->suburb,
                        'postcode' => $event->postcode,
                        'contact_name' => $event->contact_name,
                        'contact_email' => $event->contact_email,
                        'contact_number' => $event->contact_number,
                        'website_url' => $event->website_url,
                        'latitude' =>  $event->latitude,
                        'longitude' => $event->longitude
                    ];
                    
                    if ($event->start_date > 0) {
                        $eventData['start_date'] = $this->convertTime($event->start_date, 'Australia/Melbourne', 'Australia/Melbourne', 'Y-m-d h:i:s');
                    }
                    else {
                        $postData['status'] = \common\models\Article::STATUS_DRAFT;
                    }
                    
                    if ($event->end_date > 0) {
                        $eventData['end_date'] = $this->convertTime($event->end_date, 'Australia/Melbourne', 'Australia/Melbourne', 'Y-m-d h:i:s');
                    }

                    $postData = array_merge($postData,$eventData);
                }
                else {
                    $postData['status'] = \common\models\Article::STATUS_DRAFT;
                }
            }

            $model = new \frontend\modules\admin\models\ArticleForm;
            $model->load(['ArticleForm' => $postData]);
            $model->validate();
            
            if($model->save(FALSE)) {
                $data = [
                    "short_url" => $article->shorten_url,
                    "external_url" => $article->external_url,  
                    "total_views" => $article->total_views,
                    "total_comments" => $article->total_comments,
                    "is_promoted" => ($article->custom_field1 == 'yes') ? 1 : 0,
                    "premium_content" => ($article->custom_field2 == 'yes') ? 1 : 0,
                    'created_at' => $this->convertTime($article->created_at,'UTC','Australia/Melbourne','U'),
                ];
                
                ///update article fields
                \common\models\Article::updateAll(
                    $data,
                    'id=:id',
                    [':id' => $model->id]
                );
                
                // update export_id in old database
                $this->execute("UPDATE post set ".self::EXPORT_COLUMN_NAME." = {$model->id} where id = {$article->id}");
            }
        }
    }

    /**
    * This function import users to new database
    */
    private function importUser($user_id)
    {
        print "User: $user_id to be imported" . \PHP_EOL;

        // Get User
        $user = $this->getData("SELECT * FROM user where id =  $user_id and ".self::EXPORT_COLUMN_NAME." IS NULL", 'one');
        
        if($user && count($user) > 0) {
            
            $userModel = new \common\models\User;
         
            // Create new user into new database
            $data = [
                "channel_id" => self::CHANNEL_ID,
                "network_id" => self::NETWORK_ID,
                "username" => $user->username,
                "auth_key" => $user->auth_key,
                "password_hash" => $user->password_hash,
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "email" => $user->email,
                "bio" => $user->bio,
                "by_line" => $user->by_line,
                "status" => $user->status,
                "is_subscriber" => $user->is_subscriber,
                "email_address_verified" => $user->email_address_verified,
                "password_reset_token" => $user->password_reset_token,
                "verify_email_token" => $user->verify_email_token,
                "last_login_at" => $user->last_login_at,
                "last_login_ip" => $user->last_login_ip,
                "created_at" => $user->created_at,
                "updated_at" => $user->updated_at
            ];   
            
            // Save thumb media if any
            if(!empty($user->profile_thumb_media_id)) {
                $userModel->profile_media_id = $this->saveMedia($user->profile_thumb_media_id);          
            }

            // Set user attributes
            $userModel->setAttributes($data);

            // save the user
            if($userModel->validate(['username']) && $userModel->save(false)) {
                $userRoleModel = new \common\models\UserRole;
                $userRoleModel->user_id = $userModel->id;
                $userRoleModel->channel_id = $userModel->channel_id;
                $userRoleModel->network_id = $userModel->network_id;
                $userRoleModel->role_id = \common\models\Role::ROLE_END_USER;
                $userRoleModel->save();
                
                $userFollow = $this->getData("SELECT * FROM follow where follower_id = $user_id and (following_id is not null or blog_id is not null)");
                
                // save user follow records
                foreach($userFollow as $follow) {
                    
                    $followingId = $followingBlogId = null;
                    
                    if ($follow->following_id > 0) {
                        $userFollowing = $this->getData("SELECT ". self::EXPORT_COLUMN_NAME ." FROM user where id = {$follow->following_id}", 'one');
                        $followingId = $userFollowing->{self::EXPORT_COLUMN_NAME};
                    }
                    
                    if ($follow->blog_id > 0) {
                        $blogFollowing = $this->getData("SELECT ". self::EXPORT_COLUMN_NAME ." FROM blog where id = {$follow->blog_id}", 'one');
                        $followingBlogId = $blogFollowing->{self::EXPORT_COLUMN_NAME};
                    }
                    
                    $followModel = new \common\models\Follow;
                    $followModel->network_id = self::NETWORK_ID;
                    $followModel->follower_id = $user->{self::EXPORT_COLUMN_NAME};
                    $followModel->following_id = $followingId;
                    $followModel->blog_id = $followingBlogId;
                    $followModel->save();
                }
                
                // save user setting 
                $userSetting = $this->getData("SELECT * FROM user_setting where user_id =  $user_id", 'one');
                if(!empty($userSetting) && count($userSetting) > 0) {
                    \common\models\UserSetting::updateAll(
                        [
                            'noty_follow_my_blog_or_channel' => $userSetting->notify_follow_my_blog,
                            'noty_follow_me' => $userSetting->email_notify_new_follower,
                            'customized_edm' => $userSetting->customized_edm
                        ],
                        'user_id=:userId',
                        [':userId' => $userModel->id]
                    );
                }
                
                return $userModel->id;
            }
            else {
                print_r($userModel->errors);
                print "\n";
                return false;
            }
        }
        
        return false;
    }
    
    /**
    * This function import article to new database
    */
    private function importPages()
    {
        print "Importing Pages" . \PHP_EOL;
        print "==========================" . \PHP_EOL;
        
        // Get Pages
        $pages = $this->getData("SELECT * FROM page where ".self::EXPORT_COLUMN_NAME." IS NULL");
        
        foreach ($pages as $page) {
            
            print "Importing Page: {$page->page_title}" . \PHP_EOL;
            
            $pageModel = new \common\models\Page();
            $pageData = [
                'title' => $page->page_title,
                'network_id' => self::NETWORK_ID,
                'content' => $page->page_content,
                'meta_description' => $page->meta_title,
                'meta_keyword' => $page->meta_keywords,
                'meta_title' => $page->meta_description,
                'status' => \common\models\Page::STATUS_ACTIVE_YES
            ];

            $pageModel->setAttributes($pageData);

            if($pageModel->save(FALSE)) {
                // update export_id in old database
                $this->execute("UPDATE page set ".self::EXPORT_COLUMN_NAME." = {$pageModel->id} where id = {$page->id}");
            }
        }
        
        if (count($pages) > 0) {
            $this->setParentPage();
        }
    }
    
    /**
    * This function uploads article media to cloudinary
    * 
    * @param none
    * @return type
    */
    public function actionSaveArticleMedia()
    {
        set_time_limit(0);

        try {            
            // Add export_id to tables
            $this->addExportIdToTables(['media']);
            
            // Set Channel Components
            $this->setChannelComponents();

            // Import Article Media
            $this->saveArticleMedia();  
            
            echo "Import Successful";
            exit;
        }
        catch (\Exception $e) {
            print $e;
        }
    }
    
    private function saveArticleMedia()            
    {
        $articleMedias = $this->getData('SELECT post_asset.media_id, media.caption from post_asset inner join media on media.id = post_asset.media_id where media.'.self::EXPORT_COLUMN_NAME.' IS NULL LIMIT 1000');
        foreach ($articleMedias as $articleMedia) {
            print "Importing Media: {$articleMedia->media_id}" . \PHP_EOL;
            $mediaId = $this->saveMedia($articleMedia->media_id, $articleMedia->caption);
            $this->execute("UPDATE media set ".self::EXPORT_COLUMN_NAME." = {$mediaId} where id = {$articleMedia->media_id}");
        }
        return true;
    }
    
    public function actionSaveArticleMediaCaption()            
    {
        $articleMedias = $this->getData('SELECT media.'.self::EXPORT_COLUMN_NAME.', media.caption FROM media WHERE media.'.self::EXPORT_COLUMN_NAME.' IS NOT NULL AND media.caption IS NOT NULL');
        foreach ($articleMedias as $articleMedia) {
            if ($articleMedia->caption == '') {
                continue;
            }
               
            \common\models\Media::updateAll(['caption' => $articleMedia->caption], 'id = :id', [':id' => $articleMedia->{self::EXPORT_COLUMN_NAME}]);
        }
        return true;
    }
    
    public function actionRebuildBlogFeed()
    {
        // Get article from DB
        $articles = \common\models\Article::find()
                ->select('id')
                ->where('network_id = :networkId', [':networkId' => self::NETWORK_ID])
                ->orderBy('published_at ASC, id ASC')
                ->asArray()
                ->all();
        
        foreach ($articles as $article) {
            
            print "Processing Article: {$article['id']}" . \PHP_EOL;
            
            $articleDetails = $this->getData('SELECT post.id, blog.'.self::EXPORT_COLUMN_NAME.' as blogId, sport.'.self::EXPORT_COLUMN_NAME.' as sportId from post left join blog on blog.id = post.blog_id left join sport on sport.id = post.sport_id where post.'.self::EXPORT_COLUMN_NAME.' = '.$article['id'], 'one');
            
            if(empty($articleDetails) || !isset($articleDetails->id)) {
                continue;
            }
            
            $blogArr = [];
            
            if(isset($articleDetails->blogId) && !empty($articleDetails->blogId)) {
                $blogArr[] = $articleDetails->blogId;
            }
            
            if(isset($articleDetails->sportId) && !empty($articleDetails->sportId)) {
                $blogArr[] = $articleDetails->sportId;
            }
            
            // Save blogs in also publish in
            foreach($blogArr as $blogId) {
                $alsoPublishInModel = new \common\models\AlsoPublishIn;
                $alsoPublishInModel->article_id = $article['id'];
                $alsoPublishInModel->blog_id = $blogId;
                $alsoPublishInModel->type = \common\models\AlsoPublishIn::TYPE_BLOG;
                $alsoPublishInModel->save();
            }
            
            // process also publish in to insert record in blogFeed
            \common\models\Article::processAlsoPublishIn($article['id']);
        }
    }
    
    /**
    * This function updates label id in exported articles
    * 
    * @return type
    */
    public function actionUpdateArticleLabel()
    {
        // Get article from DB
        $articles = \common\models\Article::find()
                ->select('id')
                ->where('network_id = :networkId', [':networkId' => self::NETWORK_ID])
                ->orderBy('id')
                ->asArray()
                ->all();
        
        foreach ($articles as $article) {
            
            print "Processing Article: {$article['id']}" . \PHP_EOL;
            
            $articleDetails = $this->getData('SELECT post.id, post.custom_field1, post.custom_field2, sport.'.self::EXPORT_COLUMN_NAME.' as sportId from post left join sport on sport.id = post.sport_id where post.'.self::EXPORT_COLUMN_NAME.' = '.$article['id'], 'one');
            
            if(empty($articleDetails) || !isset($articleDetails->id) || empty($articleDetails->sportId)) {
                continue;
            }
            
            \common\models\Article::updateAll(
                [
                    "channel_blog_id" => (!empty($articleDetails->sportId)) ? $articleDetails->sportId : NULL,
                    //"is_promoted" => ($articleDetails->custom_field1 == 'yes') ? 1 : 0,
                    //"premium_content" => ($articleDetails->custom_field2 == 'yes') ? 1 : 0,
                ], 
                'id = :id', [':id' => $article['id']]
            );
        }
    }

  

    /**
    * This function executes a query and return resultset.
    * 
    * @param type $query
    * @return type
    */
    private function getData($query, $resultCount = 'all')
    {
        $stmt = $this->dbObj->query($query);

        if ($resultCount == 'all') {
            $arrResultSet = $stmt->fetchAll(\PDO::FETCH_OBJ);
        }
        else {
            $arrResultSet = $stmt->fetch(\PDO::FETCH_OBJ);
        }

        $stmt->closeCursor();

        return $arrResultSet;
    }

    /**
    * This function executes a query and return resultset.
    * 
    * @param type $query
    * @return result
    */
    private function execute($query)
    {
        $stmt = $this->dbObj->prepare($query);
        $result = $stmt->execute();
        $stmt->closeCursor();

        return $result;
    }
}

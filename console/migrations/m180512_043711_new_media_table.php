<?php

use yii\db\Migration;

/**
 * Class m180512_043711_new_media_table
 */
class m180512_043711_new_media_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand('create table `media` (
	`id` int (11),
	`media_type` char (30),
	`filename` varchar (765),
	`filepath` varchar (765),
	`filesize` int (11),
	`filetype` varchar (765),
	`width` int (11),
	`height` int (11),
	`caption` varchar (765),
	`cdn_path` varchar (765),
	`cdn_uploaded` tinyint (1),
	`modified_on` int (11),
	`created_on` int (11)
);')->execute();
        
        $this->db->createCommand("ALTER TABLE `media` CHANGE `id` `id` INT(11) NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180512_043711_new_media_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180512_043711_new_media_table cannot be reverted.\n";

        return false;
    }
    */
}

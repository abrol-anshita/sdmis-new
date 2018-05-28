<?php

use yii\db\Migration;

/**
 * Handles the creation of table `message_template`.
 */
class m180528_193454_create_message_template_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
            {
                /* $this->createTable('message_template', [
                  'code' => $this->primaryKey(),
                  'guid' => $this->string(36)
                  'title' => $this->string(100)->notNull(),
                  'type' =>
                  ]);
                 * 
                 */
                $this->db->createCommand("CREATE TABLE  `message_template`(  
                  `code` SMALLINT NOT NULL,
                  `guid` VARCHAR(36),
                  `title` VARCHAR(100) NOT NULL,
                  `type` ENUM('EMAIL','SMS'),
                  `template` LONGTEXT,
                  `is_active` TINYINT(1),
                  `is_deleted` TINYINT(1),
                  `created_by` INT,
                  `modified_by` INT,
                  `created_on` INT,
                  `modified_on` INT,
                  PRIMARY KEY (`code`),
                  UNIQUE INDEX `unique_guid` (`guid`),
                  UNIQUE INDEX `unique_title` (`title`),
                  INDEX `message_template_created_by` (`created_by`),
                  INDEX `message_template_modified_by` (`modified_by`),
                  INDEX `title` (`title`),
                  CONSTRAINT `fk_message_template_created_by_user_id` FOREIGN KEY (`created_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
                  CONSTRAINT `fk_message_template_modified_by_user_id` FOREIGN KEY (`modified_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL
                );
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('message_template');
    }
}

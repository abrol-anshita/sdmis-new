<?php

use yii\db\Migration;

/**
 * Class m180522_113813_alter_fees_tbl
 */
class m180522_113813_alter_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fees`   
            CHANGE `session_id` `session_code` INT(11) NOT NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `fees`   
            DROP INDEX `fees_session_id_stream_id_course_id`,
            ADD  UNIQUE INDEX `fees_session_code_stream_code_course_code` (`session_code`, `stream_code`, `course_code`);
          ")->execute();
        
        $this->db->createCommand("ALTER TABLE `fees` DROP FOREIGN KEY `fees_session_id`;")->execute();
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_113813_alter_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_113813_alter_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}

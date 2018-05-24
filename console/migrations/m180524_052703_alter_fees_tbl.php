<?php

use yii\db\Migration;

/**
 * Class m180524_052703_alter_fees_tbl
 */
class m180524_052703_alter_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fees`   
            CHANGE `session_code` `academic_year_code` SMALLINT(6) NOT NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `fees`   
            DROP INDEX `fees_session_code_stream_code_course_code`,
            ADD  UNIQUE INDEX `fees_academic_year_code_stream_code_course_code` (`academic_year_code`, `stream_code`, `course_code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `fees` 
            ADD CONSTRAINT `fees_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION,
            DROP FOREIGN KEY `fees_session_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_052703_alter_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_052703_alter_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}

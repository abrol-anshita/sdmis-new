<?php

use yii\db\Migration;

/**
 * Class m180522_115943_alter_fees_tbl
 */
class m180522_115943_alter_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fees`   
            CHANGE `session_code` `session_code` SMALLINT(6) NOT NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `fees` ADD CONSTRAINT `fees_session_code` FOREIGN KEY (`session_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION;")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_115943_alter_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_115943_alter_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}

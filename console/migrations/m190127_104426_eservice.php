<?php

use yii\db\Migration;

/**
 * Class m190127_104426_eservice
 */
class m190127_104426_eservice extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `eservice` 
        CHANGE COLUMN `is_exam` `validation_type` TINYINT(4) NULL DEFAULT '0' ;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190127_104426_eservice cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190127_104426_eservice cannot be reverted.\n";

        return false;
    }
    */
}

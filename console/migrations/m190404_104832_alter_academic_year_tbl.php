<?php

use yii\db\Migration;

/**
 * Class m190404_104832_alter_academic_year_tbl
 */
class m190404_104832_alter_academic_year_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `academic_year`   
            CHANGE `code` `code` SMALLINT(4) NOT NULL, 
            DROP INDEX `academic_year_code`")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190404_104832_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190404_104832_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }
    */
}

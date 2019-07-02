<?php

use yii\db\Migration;

/**
 * Class m190306_054127_alter_pcp_batch
 */
class m190306_054127_alter_pcp_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `pcp_batch` CHANGE `name` `name` INT(11) NOT NULL; ")->execute();
        Yii::$app->db->createCommand("ALTER TABLE `pcp_batch` CHANGE `name` `name` BIGINT NOT NULL; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190306_054127_alter_pcp_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190306_054127_alter_pcp_batch cannot be reverted.\n";

        return false;
    }
    */
}

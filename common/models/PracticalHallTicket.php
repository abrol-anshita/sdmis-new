<?php



namespace common\models;

use Yii;
use common\models\base\PracticalHallTicket as BasePracticalHallTicket;

/**
 * Description of PracticalHallTicket
 *
 * @author Pawan Kumar
 */
class PracticalHallTicket extends BasePracticalHallTicket
{
    public static function primaryKey()
    {
        return ['ROLLNO_N'];
    }
}

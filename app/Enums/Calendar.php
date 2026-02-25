<?php
 
namespace App\Enums;
 
use Rexlabs\Enum\Enum;
 
/**
 * The Calendar enum.
 *
 * @method static self MONTHS()
 * @method static self SHORT_MONTHS()
 * @method static self DAYS()
 * @method static self SHORT_DAYS()
 */
class Calendar extends Enum
{
    // Full month names
    const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    // Short month names
    const SHORT_MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    // Full day names
    const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    // Short day names
    const SHORT_DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
}
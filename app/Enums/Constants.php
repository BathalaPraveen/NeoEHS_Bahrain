<?php

namespace App\Enums;

use Rexlabs\Enum\Enum;

/**
 * The Constants enum.
 *
 * @method static self TWO_FACTOR_AUTHENTICATION()
 * @method static self PASS_CHANGE_INTERVAL()
 * @method static self INCORRECT_PASS_COUNT()
 * @method static self CONTINUES_PASS_INTERVAL()
 * @method static self IP_BLOCKING_TIME()
 * @method static self CAPTCHA()
 * @method static self CAPTCHA_TYPE()
 * @method static self RESEND_OTP_TIME()
 */
class Constants extends Enum
{
    const TWO_FACTOR_AUTHENTICATION = 'TWO_FACTOR_AUTHENTICATION';
    const PASS_CHANGE_INTERVAL = 'PASS_CHANGE_INTERVAL';
    const INCORRECT_PASS_COUNT = 'INCORRECT_PASS_COUNT';
    const CONTINUES_PASS_INTERVAL = 'CONTINUES_PASS_INTERVAL';
    const IP_BLOCKING_TIME = 'IP_BLOCKING_TIME';
    const CAPTCHA = 'CAPTCHA';
    const CAPTCHA_TYPE = 'CAPTCHA_TYPE';
    const RESEND_OTP_TIME = 'RESEND_OTP_TIME';
}

<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', 'Втора стъпка');
define('_US_2FA_PROMPT', 'Въведете кода от вашето приложение за удостоверяване');
define('_US_2FA_CODE', 'Код за удостоверяване');
define('_US_2FA_PROMPT_EMAIL', 'Изпратихме шестцифрен код на %s. Въведете го по-долу.');
define('_US_2FA_CODE_EMAIL', 'Кодът от вашия имейл');
define('_US_2FA_SEND', 'Изпрати нов код');
define('_US_2FA_SENT', 'Изпратен е нов код на %s. Валиден е десет минути.');
define('_US_2FA_SEND_WAIT', 'Код е изпратен преди по-малко от минута. Проверете входящата поща и папката за спам, преди да поискате друг.');
define('_US_2FA_SEND_FAILED', 'Кодът не можа да бъде изпратен в момента. Опитайте отново след малко или използвайте код за възстановяване.');
define('_US_2FA_EMAIL_SUBJECT', '%s: вашият код за вход');
define('_US_2FA_EMAIL_BODY', 'Вашият код за вход за %s е:

%s

Валиден е %d минути и работи веднъж. Ако не сте го поискали, игнорирайте това съобщение и обмислете смяна на паролата си.');
define('_US_2FA_RECOVERY', 'Използвайте код за възстановяване вместо това');
define('_US_2FA_RECOVERY_HINT', 'Всеки код за възстановяване работи веднъж. Използването на такъв ви изпраща имейл.');
define('_US_2FA_SUBMIT', 'Продължи');
define('_US_2FA_STARTAGAIN', 'Този вход е изтекъл или е бил прекъснат. Моля, започнете отново.');
define('_US_2FA_BACKTOLOGIN', 'Обратно към формата за вход');
define('_US_2FA_BADCODE', 'Този код не беше приет.');
define('_US_2FA_LOCKED', 'Твърде много опити. Втората стъпка е заключена за петнадесет минути; код за възстановяване все още работи.');
define('_US_2FA_UNAVAILABLE', 'Втората стъпка не е налична в момента. Код за възстановяване все още работи, или се свържете с администратора на сайта.');
define('_US_2FA_REQUIRED', 'Този акаунт има активирано двуфакторно удостоверяване. Моля, влезте през страницата за вход на сайта.');
define('_US_2FA_HTTP_LOGIN', 'Този изскачащ прозорец не може да завърши двуфакторен вход през HTTP, тъй като паролата ви ще бъде изпратена без криптиране. Използвайте входа на сайта или помолете администратора да активира HTTPS за сайта.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: втората стъпка е заключена');
define('_US_2FA_LOCKED_MAIL_BODY', 'Въведени са пет грешни кода за втора стъпка за вашия акаунт на %s от %s. Втората стъпка е заключена за петнадесет минути. Ако не сте били вие, сменете паролата си.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: използван е код за възстановяване');
define('_US_2FA_RECOVERY_MAIL_BODY', 'Код за възстановяване е използван за вход във вашия акаунт на %s от %s. Този код вече не работи. Ако не сте били вие, сменете паролата си и нулирайте кодовете си за възстановяване.');

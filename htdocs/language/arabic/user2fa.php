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
define('_US_2FA_TITLE', 'الخطوة الثانية');
define('_US_2FA_PROMPT', 'أدخل الرمز من تطبيق المصادقة الخاص بك');
define('_US_2FA_CODE', 'رمز المصادقة');
define('_US_2FA_PROMPT_EMAIL', 'أرسلنا رمزًا مكونًا من ست خانات إلى %s. أدخله أدناه.');
define('_US_2FA_CODE_EMAIL', 'الرمز من بريدك الإلكتروني');
define('_US_2FA_SEND', 'إرسال رمز جديد');
define('_US_2FA_SENT', 'تم إرسال رمز جديد إلى %s. صالح لمدة عشر دقائق.');
define('_US_2FA_SEND_WAIT', 'تم إرسال رمز قبل أقل من دقيقة. تحقق من صندوق الوارد ومجلد البريد العشوائي قبل طلب رمز آخر.');
define('_US_2FA_SEND_FAILED', 'تعذّر إرسال الرمز الآن. حاول مرة أخرى بعد قليل، أو استخدم رمز استرداد.');
define('_US_2FA_EMAIL_SUBJECT', '%s: رمز تسجيل الدخول الخاص بك');
define('_US_2FA_EMAIL_BODY', 'رمز تسجيل الدخول الخاص بك لـ %s هو:

%s

صالح لمدة %d دقيقة ويعمل مرة واحدة فقط. إذا لم تطلبه، فتجاهل هذه الرسالة وفكّر في تغيير كلمة المرور.');
define('_US_2FA_RECOVERY', 'استخدام رمز استرداد بدلاً من ذلك');
define('_US_2FA_RECOVERY_HINT', 'يعمل كل رمز استرداد مرة واحدة فقط. استخدام أحدها يرسل لك رسالة بريد إلكتروني.');
define('_US_2FA_SUBMIT', 'متابعة');
define('_US_2FA_STARTAGAIN', 'انتهت صلاحية عملية تسجيل الدخول هذه أو تمت مقاطعتها. يرجى البدء من جديد.');
define('_US_2FA_BACKTOLOGIN', 'العودة إلى نموذج تسجيل الدخول');
define('_US_2FA_BADCODE', 'لم يُقبل هذا الرمز.');
define('_US_2FA_LOCKED', 'عدد كبير جدًا من المحاولات. الخطوة الثانية مقفلة لمدة خمس عشرة دقيقة؛ لا يزال رمز الاسترداد يعمل.');
define('_US_2FA_UNAVAILABLE', 'الخطوة الثانية غير متاحة حاليًا. لا يزال رمز الاسترداد يعمل، أو تواصل مع مسؤول الموقع.');
define('_US_2FA_REQUIRED', 'هذا الحساب مفعّل عليه المصادقة الثنائية. يرجى تسجيل الدخول عبر صفحة تسجيل الدخول الخاصة بالموقع.');
define('_US_2FA_HTTP_LOGIN', 'لا يمكن لهذه النافذة المنبثقة إتمام تسجيل الدخول الثنائي عبر HTTP لأن كلمة المرور ستُرسل دون تشفير. استخدم تسجيل الدخول الخاص بالموقع بدلاً من ذلك، أو اطلب من المسؤول تفعيل HTTPS للموقع.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: تم قفل الخطوة الثانية');
define('_US_2FA_LOCKED_MAIL_BODY', 'تم إدخال خمسة رموز خاطئة للخطوة الثانية لحسابك على %s من %s. الخطوة الثانية مقفلة لمدة خمس عشرة دقيقة. إذا لم يكن هذا أنت، فغيّر كلمة المرور.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: تم استخدام رمز استرداد');
define('_US_2FA_RECOVERY_MAIL_BODY', 'تم استخدام رمز استرداد لتسجيل الدخول إلى حسابك على %s من %s. لم يعد ذلك الرمز يعمل. إذا لم يكن هذا أنت، فغيّر كلمة المرور وأعد ضبط رموز الاسترداد الخاصة بك.');

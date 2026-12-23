<?php
/**
 * Two-factor management strings.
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

define('_US_2FAM_TITLE', 'المصادقة الثنائية');
define('_US_2FAM_PASSWORD', 'كلمة المرور الحالية الخاصة بك');
define('_US_2FAM_ENABLE', 'إعداد جهاز مصادقة');
define('_US_2FAM_CONFIRM', 'تأكيد جهاز المصادقة');
define('_US_2FAM_CHOOSE', 'اختر كيف تريد استلام الخطوة الثانية: تطبيق مصادقة، أو رمز عبر البريد الإلكتروني.');
define('_US_2FAM_ENABLE_EMAIL', 'استخدام رموز البريد الإلكتروني');
define('_US_2FAM_EMAIL_HELP', 'رموز البريد الإلكتروني: يُرسل رمز مكوّن من ست خانات إلى %s في كل مرة تسجّل فيها الدخول. أقل أمانًا من تطبيق المصادقة، لأن أي شخص يمكنه قراءة بريدك الإلكتروني يمكنه اجتياز هذه الخطوة.');
define('_US_2FAM_EMAIL_STEP', 'أرسلنا رمزًا مكونًا من ست خانات إلى %s. أدخله أدناه للتأكيد. صالح لمدة عشر دقائق.');
define('_US_2FAM_CONFIRM_EMAIL', 'تأكيد رموز البريد الإلكتروني');
define('_US_2FAM_CODE_HELP_EMAIL', 'الرمز المكوّن من ست خانات الموجود في البريد الإلكتروني الذي أرسلناه لك للتو.');
define('_US_2FAM_ENABLED_EMAIL', 'رموز البريد الإلكتروني مسجَّلة. لإجراء تغيير، أدخل كلمة المرور الحالية والرمز الذي نرسله إليك عبر البريد الإلكتروني، أو رمز استرداد. استخدم الزر أدناه لطلب رمز.');
define('_US_2FAM_SEND', 'أرسل لي رمزًا');
define('_US_2FAM_MANUAL', 'مفتاح الإعداد اليدوي');
define('_US_2FAM_SCAN', 'رمز QR لتطبيق المصادقة الخاص بك');
define('_US_2FAM_STEP_APP', 'تحتاج إلى جهاز مصادقة: أي تطبيق أو مدير كلمات مرور يولّد رموزًا لمرة واحدة قائمة على الوقت (TOTP) سيعمل، على هاتفك أو حاسوبك. إذا لم يكن لديك واحد بعد، فثبّت أولاً أحدها حسب اختيارك (مثل Google Authenticator أو Microsoft Authenticator أو Aegis أو FreeOTP).');
define('_US_2FAM_STEP_ADD', 'في التطبيق، أضف حسابًا: امسح رمز QR هذا ضوئيًا، أو اختر الإدخال اليدوي واكتب مفتاح الإعداد الموضح أدناه.');
define('_US_2FAM_STEP_CODE', 'يعرض التطبيق الآن رمزًا مكوّنًا من ست خانات يتغيّر كل 30 ثانية. اكتب الرمز المعروض حاليًا في الحقل أدناه وأكّد.');
define('_US_2FAM_CODE_HELP', 'الرمز المكوّن من ست خانات الذي يعرضه تطبيق المصادقة الخاص بك حاليًا.');
define('_US_2FAM_HTTP', 'يستخدم هذا الاتصال HTTP غير مشفّر. يمكن اعتراض كلمة المرور والجلسة ومفتاح إعداد جهاز المصادقة ورموز الاسترداد الخاصة بك. استخدم HTTPS كلما أمكن ذلك.');
define('_US_2FAM_CODES', 'احفظ رموز الاسترداد هذه الآن');
define('_US_2FAM_CODES_HELP', 'يعمل كل رمز مرة واحدة فقط. لن تُعرض هذه الرموز مرة أخرى. احتفظ بها في مكان آمن، منفصل عن هذا الحساب.');
define('_US_2FAM_DISABLE', 'تعطيل المصادقة الثنائية');
define('_US_2FAM_REGENERATE', 'استبدال رموز الاسترداد');
define('_US_2FAM_ENABLED', 'جهاز المصادقة مسجَّل. أدخل كلمة المرور الحالية ورمز مصادقة أو استرداد لإجراء تغيير.');
define('_US_2FAM_DISABLED', 'المصادقة الثنائية معطَّلة.');
define('_US_2FAM_PAUSED', 'أوقف الموقع مؤقتًا تحديات المصادقة الثنائية. عامل المصادقة الخاص بك محفوظ، ويظل خيار «تذكرني» غير متاح للحسابات المسجَّلة.');
define('_US_2FAM_UNAVAILABLE', 'إعداد أو إدارة المصادقة الثنائية غير متاح. يرجى التواصل مع مسؤول الموقع.');
define('_US_2FAM_STARTAGAIN', 'انتهت صلاحية الإعداد أو تغيّر الحساب. أدخل كلمة المرور لبدء الإعداد من جديد.');
define('_US_2FAM_BADPASSWORD', 'لم تُقبل كلمة المرور الحالية الخاصة بك.');
define('_US_2FAM_RESET', 'إعادة ضبط المصادقة الثنائية لهذا المستخدم');
define('_US_2FAM_STATUS_NONE', 'غير مسجَّل');
define('_US_2FAM_STATUS_TOTP', 'تطبيق المصادقة مسجَّل');
define('_US_2FAM_STATUS_EMAIL', 'رموز البريد الإلكتروني مسجَّلة');
define('_US_2FAM_STATUS_UNAVAILABLE', 'الحالة غير متاحة');
define('_US_2FAM_RESET_HELP', 'يؤدي هذا إلى تعطيل العامل الثاني للمستخدم، أيًّا كانت الطريقة المسجَّلة، وإلغاء رموز الاسترداد وملفات تعريف الارتباط «تذكرني» الخاصة به. تظل الجلسات الحالية المسجَّل دخولها نشطة. أدخل كلمة مرور المسؤول الخاصة بك للتأكيد.');
define('_US_2FAM_RESET_DONE', 'تمت إعادة ضبط المصادقة الثنائية للمستخدم.');
define('_US_2FAM_BACK', 'العودة إلى الحساب');
define('_US_2FAM_DONE', 'المصادقة الثنائية مفعَّلة.');
define('_US_2FAM_REPLACED', 'تم إلغاء رموز الاسترداد السابقة.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: تم تغيير المصادقة الثنائية');
define('_US_2FAM_NOTICE_BODY', 'تم تغيير المصادقة الثنائية أو رموز الاسترداد لحسابك على %s من %s. إذا لم يكن هذا أنت، فتواصل مع مسؤول الموقع.');
define('_US_2FAM_RESET_SUBJECT', '%s: قام مسؤول بإعادة ضبط المصادقة الثنائية الخاصة بك');
define('_US_2FAM_RESET_BODY', 'قام مسؤول بتعطيل العامل الثاني الخاص بك وإلغاء رموز الاسترداد الخاصة به على %s من %s. تظل الجلسات الحالية المسجَّل دخولها نشطة. سجّل الدخول وأعد إعداد المصادقة الثنائية. تواصل مع مسؤول الموقع إذا كان هذا غير متوقَّع.');

<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Arabic strings for quiz_oralexam.
 *
 * @package    quiz_oralexam
 * @copyright  2026 Mahmoud Salem
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['academicid'] = 'الرقم الأكاديمي';
$string['allgroups'] = 'جميع المجموعات';
$string['allmodels'] = 'عرض جميع النماذج';
$string['allstatuses'] = 'جميع المتدربين';
$string['attempttab'] = 'المحاولة #{$a->num} ({$a->grade} درجة)';
$string['averagegrade'] = 'متوسط درجات المجموعة';
$string['backtolist'] = 'العودة لقائمة المتدربين';
$string['cannotattemptoral'] = 'هذا اختبار شفهي / عملي يتم تقييمه ورصد درجاته مباشرة من قبل المقيم. غير مصرح للطلاب ببدء المحاولة أو إدخال الإجابات ذاتياً.';
$string['clickstudentprompt'] = 'اختر متدرباً من القائمة الجانبية لفتح استمارة التقييم الشفهي ورصد الدرجات.';
$string['competency'] = 'الجدارة المرتبطة';
$string['computedtotal'] = 'المجموع الكلي:';
$string['confirmfinish'] = 'هل أنت متأكد من اعتماد التقييم الشفهي؟ سيتم ترحيل وتحديث الدرجة في سجل الدرجات المعتمد فوراً.';
$string['currentattempt'] = 'المحاولة الحالية';
$string['custommark'] = 'الدرجة';
$string['discardaudio'] = 'حذف التسجيل';
$string['editingattempt'] = 'تعديل المحاولة رقم #{$a}';
$string['evaluatedby'] = 'تم التقييم بواسطة {$a->examiner} بتاريخ {$a->date}';
$string['evaluatedstudents'] = 'تم التقييم';
$string['evaluating'] = 'جاري التقييم';
$string['evaluationfailed'] = 'حدث خطأ أثناء حفظ التقييم الشفهي، يرجى المحاولة مرة أخرى.';
$string['audiofiletoobig'] = 'التسجيل الصوتي يتجاوز الحد الأقصى المسموح {$a}.';
$string['audionotsupported'] = 'التسجيل المرفوع ليس بصيغة صوتية مدعومة.';
$string['evaluationsaved'] = 'تم حفظ واعتماد التقييم الشفهي للمتدرب {$a} بنجاح وترحيل درجته لسجل الدرجات!';
$string['evaluationsheet'] = 'استمارة التقييم الشفهي والعملي المباشر';
$string['examinernotes'] = 'ملاحظات وتغذية راجعة من المقيم:';
$string['full'] = '100% (كاملة)';
$string['generalfeedback'] = 'الملاحظات العامة على الاختبار الشفهي';
$string['generalfeedback_placeholder'] = 'أدخل أي ملاحظات عامة حول أداء المتدرب، مهارات التواصل، أو النقاط التي تميز أو تعثر بها...';
$string['gotoquizsettings'] = 'تفعيل الاختبار الشفهي في الإعدادات';
$string['half'] = '50% (نصف)';
$string['lastattemptgrade'] = 'الدرجة المسجلة: {$a->grade} / {$a->maxgrade} ({$a->percent}%)';
$string['maxmark'] = 'الدرجة العظمى: {$a} درجات';
$string['micnotallowed'] = 'تم رفض الوصول للميكروفون. يرجى السماح بالإذن في المتصفح لتتمكن من تسجيل إجابة المتدرب.';
$string['missingaccessrule'] = 'يُوصى بتثبيت إضافة قيد الاختبار الشفهي (quizaccess_oralexam) لمنع المتدربين من محاولة حل هذا الاختبار إلكترونياً.';
$string['model_chosen_note'] = 'تم التقييم على النموذج: {$a}';
$string['modelx'] = 'نموذج ({$a})';
$string['modela'] = 'نموذج (A)';
$string['modelb'] = 'نموذج (B)';
$string['modelc'] = 'نموذج (C)';
$string['modeld'] = 'نموذج (D)';
$string['modele'] = 'نموذج (E)';
$string['newattempt'] = 'تسجيل محاولة جديدة (إعادة تقييم)';
$string['nocompetency'] = 'لا توجد جدارة مرتبطة';
$string['nostudentsfound'] = 'لا يوجد متدربون مسجلون يطابقون المجموعة أو معايير البحث المحددة.';
$string['notanoralexam_desc'] = 'تم إيقاف إمكانية رصد الدرجات من هذه الصفحة لأن هذا الاختبار غير مصنف كاختبار شفهي أو عملي في إعداداته، مما يتيح للمتدربين الدخول وحل الاختبار ذاتياً. إذا كان هذا الاختبار مخصصاً للتقييم الشفهي المباشر من قبل المدرب، يرجى تفعيل خيار "اختبار شفهي / عملي" من إعدادات الاختبار.';
$string['notanoralexam_title'] = 'هذا الاختبار غير مفعّل كاختبار شفهي / عملي';
$string['oralexam'] = 'التقييم الشفهي والعملي';
$string['oralexam:evaluate'] = 'إجراء وتقييم واعتماد الاختبارات الشفهية والعملية';
$string['oralexam:view'] = 'معاينة تقييمات الاختبار الشفهي والعملي';
$string['oralexamnotice'] = 'تنبيه: اختبار شفهي / عملي';
$string['oralexamnotice_desc'] = 'يتم إجراء وتقييم هذا الاختبار مباشرة من قبل المدرب أو لجنة التقييم. لا يُسمح بالحل الذاتي.';
$string['pendingstudents'] = 'قيد الانتظار';
$string['pluginname'] = 'مقيم الاختبارات الشفهية والعملية';
$string['prevattempts'] = 'المحاولات والتقييمات السابقة:';
$string['privacy:metadata'] = 'إضافة مقيم الاختبارات الشفهية تخزن التسجيلات الصوتية لإجابات الطلاب وترصد الدرجات في جداول مودل الأساسية.';
$string['privacy:metadata:audio_recordings'] = 'تسجيلات صوتية يلتقطها المقيم لكل سؤال يتم تقييمه.';
$string['privacy:metadata:core_files'] = 'تخزن الملفات الصوتية باستخدام نظام ملفات مودل.';
$string['questionno'] = 'السؤال رقم #{$a}';
$string['quickscore'] = 'رصد سريع:';
$string['recordaudio'] = 'تسجيل إجابة الطالب';
$string['recording'] = 'جاري التسجيل...';
$string['recordingattempt'] = 'تسجيل محاولة جديدة #{$a}';
$string['recordnewattempt'] = '➕ تسجيل محاولة جديدة (إعادة تقييم)';
$string['rerecord'] = 'إعادة التسجيل';
$string['resumingattempt'] = 'استئناف التقييم للمحاولة الجارية #{$a}';
$string['saveandfinish'] = 'حفظ واعتماد التقييم الشفهي';
$string['savedaudio'] = 'التسجيل الصوتي لإجابة المتدرب';
$string['searchstudent'] = 'بحث بالاسم أو الرقم التدريبي...';
$string['selectmodel'] = 'تصفية نموذج الاختبار';
$string['selectstudent'] = 'اختر متدرباً لبدء التقييم';
$string['status_evaluated'] = 'تم التقييم';
$string['status_pending'] = 'في انتظار التقييم';
$string['stoprecording'] = 'إيقاف';
$string['studentnotenrolled'] = 'المتدرب المحدد غير مسجل في هذا المقرر الدراسي.';
$string['submitting'] = 'جاري حفظ التقييم وترحيل الدرجات...';
$string['totalstudents'] = 'إجمالي المتدربين';
$string['unratedwarning'] = 'تنبيه: لا يمكن حفظ التقييم! يوجد {$a} أسئلة لم يتم رصد درجات لها. يجب رصد درجات جميع الأسئلة أولاً قبل اعتماد التقييم.';
$string['readytofinalize'] = 'مكتمل وجاهز للاعتماد ✓';
$string['questionsremaining'] = 'متبقي: {$a} أسئلة';
$string['draftrestored'] = 'تم استرجاع مسودة التقييم المحفوظة تلقائياً.';
$string['viewquizresults'] = 'معاينة سجل درجات الاختبار المعتمد';
$string['zero'] = '0% (صفر)';

$string['invalidattempt'] = 'محاولة غير صالحة.';
$string['pulseheader'] = 'تنبيه الجلسات المتزامنة';
$string['pulsequizenabled'] = 'تنبيه الجلسات المتزامنة (نبض الامتحان)';
$string['pulsequizenabled_help'] = 'عند التفعيل (وهو الافتراضي) ترسل صفحة المحاولة نبضة صغيرة كل 15 ثانية. إذا كانت المحاولة نفسها حية من عنواني IP مختلفين في الوقت نفسه يظهر تنبيه للمدربين في صفحة تنبيهات الجلسات المتزامنة. هذا لا يحظر أي طالب ولا يوقف امتحانه ولا يطرده. البيانات المسجلة: المستخدم والامتحان والمحاولة وعنوان IP وبصمة الجلسة ووقتا أول وآخر نبضة، وتبقى على هذا السيرفر وتُحذف بعد مدة الاحتفاظ (30 يومًا افتراضيًا). وإذا ضبط مدير الموقع أيضًا تحويل التنبيهات الاختياري المعلن إلى Edafi في إعدادات البلجن، يُرسل تنبيه الجلسات المتزامنة (اسم الطالب وبريده واسم الامتحان ورقم المحاولة وعدد الجلسات الحية وعناوين IP والوقت) إلى رابط Edafi المضبوط؛ وهو معطّل افتراضيًا.';
$string['pulseenabled'] = 'تفعيل نبض الجلسات المتزامنة على مستوى الموقع';
$string['pulseenabled_desc'] = 'مفتاح رئيسي. مفاتيح كل امتحان في إعداداته تعمل فوقه، والامتحانات مفعّلة افتراضيًا.';
$string['pulseinterval'] = 'فاصل النبض (ثوانٍ)';
$string['pulseinterval_desc'] = 'كل كم ترسل صفحة المحاولة نبضة. الافتراضي 15.';
$string['pulselivewindow'] = 'نافذة الحياة (ثوانٍ)';
$string['pulselivewindow_desc'] = 'تُعد الجلسة حية إذا كانت آخر نبضة داخل هذه النافذة. الافتراضي 90.';
$string['pulseretentiondays'] = 'مدة الاحتفاظ ببيانات النبض (أيام)';
$string['pulseretentiondays_desc'] = 'تُحذف سجلات النبض الأقدم من ذلك بالمهمة المجدولة. الافتراضي 30.';
$string['pulsealerts'] = 'تنبيهات الجلسات المتزامنة';
$string['pulsealerts_desc'] = 'تنبيه فقط: لا يُحظر أي طالب ولا يُطرد. جلستان حيتان للمحاولة نفسها من عنواني IP مختلفين تُعلّمان لمراجعة المدرب.';
$string['pulsesessions'] = 'الجلسات';
$string['pulseips'] = 'عناوين IP';
$string['pulselast'] = 'آخر نبضة';
$string['pulseconcurrent'] = '⚠ جلستان متزامنتان';
$string['pulsewasconcurrent'] = '⚠ كانت متزامنة';
$string['pulseok'] = 'سليم';
$string['pulsenoalerts'] = 'لا بيانات نبض لهذا الامتحان في آخر 7 أيام.';
$string['taskcleanup'] = 'حذف سجلات نبض الجلسات المتزامنة القديمة';
$string['privacy:metadata:pulse'] = 'سجلات نبض الجلسات المتزامنة: المستخدم والامتحان والمحاولة وعنوان IP وبصمة الجلسة ووقتا أول وآخر نبضة.';
$string['edafiurl'] = 'رابط تنبيهات نبض Edafi (اختياري)';
$string['edafiurl_desc'] = 'تحويل اختياري معلن لتنبيهات الجلسات المتزامنة إلى Edafi، مثال https://edafi.date/api/pulse-alerts. اتركه فارغًا (وهو الافتراضي) لتعطيل التحويل تمامًا؛ عندها تبقى التنبيهات على سيرفر Moodle هذا فقط. عند ضبطه مع التوكن أدناه يُرسل طلب JSON واحد عندما تكون المحاولة نفسها حية من عنواني IP مختلفين في الوقت نفسه، بحد أقصى مرة واحدة لكل محاولة كل 5 دقائق. الجسم يحتوي فقط على: اسم الطالب وبريده واسم الامتحان ورقم المحاولة وعدد الجلسات الحية وعناوين IP الحية والوقت. تنبيه فقط: لا يحظر أي طالب ولا يوقف امتحانه ولا يطرده.';
$string['edafitoken'] = 'توكن تنبيهات نبض Edafi (اختياري)';
$string['edafitoken_desc'] = 'توكن Bearer يُرسل في هيدر Authorization مع تنبيه نبض Edafi. يُحفظ في إعدادات البلجن فقط، لا في الكود أبدًا. اتركه فارغًا (وهو الافتراضي) لتعطيل التحويل.';
$string['privacy:metadata:pulsealert'] = 'وقت آخر تنبيه جلسات متزامنة أُرسل إلى Edafi لمحاولة ما، ويُستخدم لمنع إرسال أكثر من تنبيه واحد لكل محاولة كل 5 دقائق.';
$string['privacy:metadata:edafi'] = 'إذا ضبط مدير الموقع تحويل التنبيهات الاختياري إلى Edafi (معطّل افتراضيًا) يُرسل تنبيه جلسات متزامنة أو تعدد أجهزة يحتوي اسم الطالب وبريده واسم الامتحان ورقم المحاولة وعدد الجلسات الحية وعناوين IP الحية وعدد/أسماء الأجهزة وعدد مرات الخروج والوقت إلى رابط Edafi المضبوط.';
$string['pulsedevices'] = 'الأجهزة';
$string['pulseleaves'] = 'مرات الخروج/المغادرة';
$string['pulsemultidevice'] = '⚠ تعدد أجهزة ({$a})';
$string['pulsesummary'] = 'عدد الطلاب: {$a->students} | الأجهزة الفريدة: {$a->devices} | محاولات متعددة الأجهزة: {$a->multidevice} | إجمالي مرات الخروج: {$a->leaves}';
$string['pulsestudents'] = 'الطلاب';
$string['pulseuniquedevices'] = 'الأجهزة الفريدة';

<?php

// -------------------------------------------------------------
//  STRING FUNCTIONS (ALL) — WITH EXPLANATION COMMENTS
// -------------------------------------------------------------

// addcslashes — إضافة شرطات هروب حسب نطاق معين
addcslashes("Hello", "A..Z");

// addslashes — إضافة شرطات هروب قبل ' و " و \
addslashes("It's good!");

// bin2hex — تحويل بيانات ثنائية إلى نص HEX
bin2hex("ABC");

// chop — إزالة المسافات من نهاية النص (نفس rtrim)
chop("Hello   ");

// chr — تحويل رقم ASCII إلى حرف
chr(65);

// chunk_split — تقسيم النص إلى أجزاء مع فاصل
chunk_split("ABCDEFG", 2, "-");

// convert_cyr_string — تحويل بين الترميزات السلافية
// (نادر الاستخدام)
convert_cyr_string("тест", "w", "k");

// convert_uudecode — فك ترميز uuencode
convert_uudecode("=00");

// convert_uuencode — ترميز نص بنمط uuencode
convert_uuencode("Hello");

// count_chars — عدّ تكرار كل حرف
count_chars("Hello", 1);

// crc32 — حساب قيمة CRC32 للنص
crc32("Hello");

// echo — طباعة نص على الشاشة
echo "Hello";

// explode — تقسيم نص إلى مصفوفة حسب فاصل
explode(" ", "Hello World");

// fprintf — طباعة في ملف باستخدام تنسيق
// (مثل printf لكن في ملف)
fprintf(fopen("file.txt","w"), "Value: %d", 10);

// get_html_translation_table — جدول تحويل HTML
get_html_translation_table();

// hebrev — تحويل نص عبري من اليمين إلى اليسار
hebrev("shalom");

// hebrevc — مثل hebrev لكن يحول الأسطر أيضًا
hebrevc("shalom\nworld");

// hex2bin — تحويل HEX إلى نص
hex2bin("414243");

// html_entity_decode — تحويل كيانات HTML إلى نص
html_entity_decode("&amp;");

// htmlentities — تحويل النص إلى HTML entities
htmlentities("<a>");

// htmlspecialchars — تحويل < و > و & إلى HTML entities
htmlspecialchars("<tag>");

// htmlspecialchars_decode — عكس htmlspecialchars
htmlspecialchars_decode("&lt;tag&gt;");

// implode — دمج مصفوفة إلى نص
implode("-", ["a","b"]);

// join — نفس implode
join(",", ["a","b"]);

// lcfirst — جعل أول حرف صغير
lcfirst("HELLO");

// levenshtein — حساب الفرق بين سلسلتين
levenshtein("hello", "hallo");

// localeconv — معلومات التنسيق حسب اللغة
localeconv();

// ltrim — إزالة المسافات من بداية النص
ltrim("   Hello");

// md5 — إنشاء بصمة md5
md5("text");

// md5_file — إنشاء md5 لملف
md5_file("file.php");

// metaphone — خوارزمية تشابه النطق للكلمات
metaphone("world");

// nl2br — وضع <br> مكان الفواصل الأسطر
nl2br("Hello\nWorld");

// number_format — تنسيق رقم مع الفواصل
number_format(12345.678, 2);

// ord — جلب قيمة ASCII لأول حرف
ord("A");

// parse_str — تحويل query string إلى متغيرات/مصفوفة
parse_str("a=1&b=2", $output);

// print — طباعة نص
print("Hi");

// printf — طباعة نص بتنسيق
printf("Value: %d", 20);

// quoted_printable_decode — فك ترميز quoted printable
quoted_printable_decode("=48=65");

// quoted_printable_encode — ترميز quoted printable
quoted_printable_encode("Hello");

// quotemeta — إضافة شرطات هروب للرموز الخاصة
quotemeta("Hello. (test)");

// rtrim — إزالة المسافات من نهاية النص
rtrim("Hello   ");

// setlocale — تغيير إعدادات اللغة
setlocale(LC_ALL, "en_US");

// sha1 — تشفير SHA1
sha1("text");

// sha1_file — SHA1 لملف
sha1_file("file.php");

// similar_text — حساب نسبة التشابه بين نصين
similar_text("hello", "hallo");

// soundex — مرمز صوتي للكلمات الإنجليزية
soundex("World");

// sprintf — إرجاع نص منسق (بدون طباعة)
sprintf("Value: %d", 50);

// sscanf — استخراج قيم من نص بنمط محدد
sscanf("Age: 20", "Age: %d");

// str_contains — فحص هل النص يحتوي على كلمة معينة (PHP 8)
str_contains("Hello", "el");

// str_ends_with — فحص إذا كان النص ينتهي بكلمة معينة
str_ends_with("Hello", "lo");

// str_getcsv — قراءة نص CSV وتحويله لمصفوفة
str_getcsv("a,b,c");

// str_ireplace — استبدال نص بدون حساسية للحروف
str_ireplace("HELLO", "Hi", "hello world");

// str_pad — ملء النص بطول معين
str_pad("Hi", 5, "_");

// str_repeat — تكرار النص
str_repeat("A", 3);

// str_replace — استبدال نص داخل نص
str_replace("world", "PHP", "Hello world");

// str_rot13 — تشفير Rot13
str_rot13("Hello");

// str_shuffle — خلط أحرف النص عشوائيًا
str_shuffle("Hello");

// str_split — تقسيم النص إلى مصفوفة أحرف
str_split("Hi");

// str_starts_with — فحص هل النص يبدأ بكلمة معينة
str_starts_with("Hello", "He");

// str_word_count — عدّ الكلمات
str_word_count("Hello World");

// strcasecmp — مقارنة بدون حساسية للحروف
strcasecmp("Hello", "hello");

// strchr — العثور على أول تطابق من حرف معين
strchr("Hello", "e");

// strcmp — مقارنة نصين (حساسة للحروف)
strcmp("a", "b");

// strcoll — مقارنة نص حسب locale
strcoll("a", "b");

// strcspn — طول الجزء الأول قبل ظهور أي رمز
strcspn("hello", "l");

// strip_tags — إزالة HTML tags
strip_tags("<p>Hello</p>");

// stripcslashes — إزالة الشرطات التي أضيفت بـ addcslashes
stripcslashes("A\B");

// stripslashes — إزالة الشرطات التي أضيفت بـ addslashes
stripslashes("It\'s");

// stristr — البحث بدون حساسية للحروف
stristr("Hello", "E");

// strlen — طول النص
strlen("Hello");

// strnatcasecmp — مقارنة ذكية بدون حساسية
strnatcasecmp("a10", "a2");

// strnatcmp — مقارنة ذكية حساسة للحروف
strnatcmp("a10", "a2");

// strncasecmp — مقارنة لأول n حروف بدون حساسية
strncasecmp("ABCDE", "abcXY", 3);

// strncmp — مقارنة لأول n حروف حساسة
strncmp("ABCDE", "ABCXY", 3);

// strpbrk — أول تطابق مع أي مجموعة حروف
strpbrk("hello", "aeiou");

// strpos — أول ظهور لكلمة داخل نص
strpos("Hello", "l");

// strrchr — آخر ظهور لحرف معين
strrchr("Hello", "l");

// strrev — عكس النص
strrev("Hello");

// strripos — آخر ظهور لكلمة بدون حساسية
strripos("Hello", "L");

// strrpos — آخر ظهور لكلمة حساسة
strrpos("Hello", "l");

// strspn — طول بداية النص التي تحتوي فقط على مجموعة معينة
strspn("abc123", "abc");

// strstr — أول ظهور لكلمة حساسة
strstr("Hello", "e");

// strtok — تقسيم النص باستخدام فاصل
strtok("Hello World", " ");

// strtolower — تحويل النص إلى حروف صغيرة
strtolower("HELLO");

// strtoupper — تحويل النص إلى حروف كبيرة
strtoupper("hello");

// strtr — استبدال أحرف محددة
strtr("abc", "a", "X");

// substr — اقتطاع جزء من النص
substr("Hello", 1, 3);

// substr_compare — مقارنة جزء من نص بجزء آخر
substr_compare("Hello", "He", 0, 2);

// substr_count — حساب عدد مرات ظهور كلمة
substr_count("Hello Hello", "Hello");

// substr_replace — استبدال جزء من النص
substr_replace("Hello", "X", 1, 2);

// trim — إزالة المسافات من البداية والنهاية
trim("  Hello  ");

// ucfirst — جعل أول حرف كبير
ucfirst("hello");

// ucwords — جعل أول حرف في كل كلمة كبير
ucwords("hello world");

// utf8_decode — تحويل UTF-8 إلى ISO-8859-1
utf8_decode("مرحبا");

// utf8_encode — تحويل ISO-8859-1 إلى UTF-8
utf8_encode("Olá");

// vfprintf — كتابة نص منسق إلى ملف
vfprintf(fopen("file.txt","w"), "Age: %d", [20]);

// vprintf — طباعة نص منسق باستخدام مصفوفة قيم
vprintf("Age: %d", [20]);

// vsprintf — إرجاع نص منسق باستخدام مصفوفة قيم
vsprintf("Age: %d", [20]);

// wordwrap — تقسيم النص إلى أسطر حسب عرض معين
wordwrap("HelloWorldHello", 5);

?>
<?php

// -----------------------------
//  ARRAY FUNCTIONS (ALL)
// -----------------------------

// array_change_key_case — تحويل حالة الحروف في المفاتيح إلى كبيرة/صغيرة
array_change_key_case(["A"=>1, "B"=>2]);

// array_chunk — تقسيم مصفوفة إلى أجزاء صغيرة
array_chunk([1,2,3,4], 2);

// array_column — استخراج عمود معيّن من مصفوفة متعددة الأبعاد
array_column([["id"=>1],["id"=>2]], "id");

// array_combine — دمج مصفوفتين إلى مصفوفة واحدة (مفاتيح + قيم)
array_combine(["a","b"], [1,2]);

// array_count_values — عدّ تكرار كل عنصر في المصفوفة
array_count_values(["a","b","a"]);

// array_diff — الفرق بين مصفوفات (ما يوجد في الأولى وليس في الثانية)
array_diff([1,2,3], [2]);

// array_diff_assoc — الفرق مع مقارنة المفاتيح
array_diff_assoc(["a"=>1,"b"=>2], ["b"=>2]);

// array_diff_key — الفرق بناءً على المفاتيح فقط
array_diff_key(["a"=>1,"b"=>2], ["b"=>9]);

// array_fill — إنشاء مصفوفة مكررة بالقيمة نفسها
array_fill(0, 3, "x");

// array_fill_keys — تعبئة مصفوفة بقيم بناء على مفاتيح
array_fill_keys(["a","b"], 0);

// array_filter — تصفية المصفوفة بشرط
array_filter([1,2,3], fn($x) => $x > 1);

// array_flip — عكس المفاتيح مع القيم
array_flip(["a"=>1,"b"=>2]);

// array_intersect — التقاطع بين مصفوفتين (القيم المشتركة)
array_intersect([1,2,3], [2,3]);

// array_intersect_key — التقاطع بناء على المفاتيح
array_intersect_key(["a"=>1, "b"=>2], ["b"=>0]);

// array_key_exists — فحص وجود مفتاح داخل مصفوفة
array_key_exists("a", ["a"=>1]);

// array_key_first — جلب أول مفتاح
array_key_first(["a"=>1,"b"=>2]);

// array_key_last — جلب آخر مفتاح
array_key_last(["a"=>1,"b"=>2]);

// array_keys — جلب جميع المفاتيح
array_keys(["a"=>1,"b"=>2]);

// array_map — تطبيق دالة على كل عنصر
array_map(fn($x)=>$x*2, [1,2,3]);

// array_merge — دمج مصفوفتين
array_merge([1,2], [3,4]);

// array_multisort — فرز عدة مصفوفات معًا
array_multisort($x=[3,1,2]);

// array_pad — ملء مصفوفة بعدد إضافي من القيم
array_pad([1,2], 5, 0);

// array_pop — حذف آخر عنصر
array_pop($array=[1,2,3]);

// array_push — إضافة عناصر إلى النهاية
array_push($array=[1,2], 3);

// array_rand — اختيار عنصر عشوائي
array_rand([10,20,30]);

// array_reduce — اختزال عناصر المصفوفة إلى قيمة واحدة
array_reduce([1,2,3], fn($a,$b)=>$a+$b);

// array_replace — استبدال العناصر حسب المفاتيح
array_replace(["a"=>1], ["a"=>2]);

// array_reverse — عكس ترتيب المصفوفة
array_reverse([1,2,3]);

// array_search — البحث عن قيمة وإرجاع المفتاح
array_search(2, [1,2,3]);

// array_shift — حذف أول عنصر
array_shift($array=[1,2,3]);

// array_slice — استخراج جزء من مصفوفة
array_slice([1,2,3,4], 1, 2);

// array_splice — حذف/استبدال جزء من مصفوفة
array_splice($arr=[1,2,3], 1, 1);

// array_sum — جمع القيم
array_sum([1,2,3]);

// array_unique — إزالة المكررات
array_unique([1,1,2,2]);

// array_unshift — إضافة عناصر إلى البداية
array_unshift($arr=[1,2], 0);

// array_values — استخراج القيم فقط
array_values(["a"=>1,"b"=>2]);

// array_walk — تطبيق دالة على كل عنصر
array_walk($arr=[1,2], fn(&$v)=>$v*=2);

// arsort — ترتيب القيم تنازليًا مع الحفاظ على المفاتيح
arsort($arr=[1,3,2]);

// asort — ترتيب القيم تصاعديًا مع الحفاظ على المفاتيح
asort($arr=[1,3,2]);

// compact — إنشاء مصفوفة من متغيرات
$a=1; compact("a");

// count — عدد العناصر
count([1,2,3]);

// current — جلب العنصر الحالي
current([1,2,3]);

// end — جلب آخر عنصر
end([1,2,3]);

// extract — تحويل مفاتيح مصفوفة إلى متغيرات
extract(["a"=>1]);

// in_array — فحص وجود قيمة
in_array(2, [1,2,3]);

// key — جلب المفتاح الحالي
key(["a"=>1]);

// ksort — ترتيب حسب المفاتيح تصاعديًا
ksort($arr=["b"=>2,"a"=>1]);

// krsort — ترتيب حسب المفاتيح تنازليًا
krsort($arr=["b"=>2,"a"=>1]);

// list — استخراج القيم إلى متغيرات
list($x,$y) = [10,20];

// natcasesort — ترتيب ذكي بدون حساسية حروف
natcasesort($arr=["b10","b2"]);

// natsort — ترتيب ذكي
natsort($arr=["b10","b2"]);

// next — التحرك للمؤشر التالي
next($arr=[1,2,3]);

// prev — العودة للمؤشر السابق
prev($arr=[1,2,3]);

// range — إنشاء مصفوفة أرقام
range(1, 5);

// reset — إعادة المؤشر لأول عنصر
reset([1,2,3]);

// rsort — ترتيب تنازلي
rsort($arr=[1,3,2]);

// shuffle — خلط المصفوفة عشوائيًا
shuffle($arr=[1,2,3]);

// sizeof — عدد العناصر (نفس count)
sizeof([1,2,3]);

// sort — ترتيب تصاعدي
sort($arr=[3,1,2]);

// uasort — ترتيب بقيمة مخصصة مع الحفاظ على المفاتيح
uasort($arr=[3,1,2], fn($a,$b)=>$a<=>$b);

// uksort — ترتيب المفاتيح بدالة مخصصة
uksort(["b"=>2,"a"=>1], fn($a,$b)=>$a<=>$b);

// usort — ترتيب القيم بدالة مخصصة
usort($arr=[3,1,2], fn($a,$b)=>$a<=>$b);

?>
<?php
session_start();

// مسح كل السيشن
session_unset();
session_destroy();

// إعادة التوجيه باستخدام مسار كامل من root المشروع
header("Location: /smart_cafeteria/auth/login.php");
exit();
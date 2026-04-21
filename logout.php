<?php
session_start();
session_destroy(); // সেশন ধ্বংস করা
header("Location: login.php"); // লগইন পেজে ফেরত পাঠানো
exit();
?>
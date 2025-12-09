<?php
session_start();
session_unset();
session_destroy();
header("Location: index.html"); // أو أي صفحة تريد توجيه المستخدم إليها
exit();

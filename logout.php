<?php
    if(!isset($_SESSION)){
    session_start();
    }
    // پاکسازی تمام دادههای سشن
    $_SESSION = array();
    // نابودی کامل سشن
    session_destroy();
    // ریدایرکت به صفحه لاگین
    header('Location: login.php?action=logout');
    exit();

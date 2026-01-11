<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===== SET LANGUAGE FROM URL ===== */
if (isset($_GET['lang'])) {
    $allowed_langs = ['fa', 'ps', 'en'];
    if (in_array($_GET['lang'], $allowed_langs, true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

$lang = $_SESSION['lang'] ?? 'fa';

$translations = [
    'fa' => [
        'ولایات'                     => 'ولایت‌ها',
        'ثبت ولایت جدید'             => 'ثبت ولایت جدید',
        'تمام ولایات'                => 'تمام ولایات',
        'ولسوالی‌ها'                 => 'ولسوالی‌ها',
        'ثبت ولسوالی جدید'          => 'ثبت ولسوالی جدید',
        'تمام ولسوالی‌ها'             => 'تمام ولسوالی‌ها',
        'ریاست‌ها'                    => 'ریاست‌ها',
        'ثبت ریاست جدید'            => 'ثبت ریاست جدید',
        'تمام ریاست‌ها'              => 'تمام ریاست‌ها',
        'ولسوالی‌ها'                 => 'ولسوالی‌ها',
        'ولسوالی‌ها'                 => 'ولسوالی‌ها',
        'داشبورد'                   => 'داشبورد',
        'صفحه اصلی'                 => 'صفحه اصلی',
        'تنظیمات'                   => 'تنظیمات',
        'خروج'                      => 'خروج',
        'logout_confirm'            => '%s! آیا مطمئن هستید که از سیستم خارج می‌شوید؟',

    ],
    'ps' => [
        'ولایات'                   => 'ولایتونه',
        'ثبت ولایت جدید'            => 'نوې ولایت ثبت',
        'لیست تمام ولایت‌ها'         => 'د ټولو ولایتونو لېست',
        'ولسوالی‌ها'                 => 'ولسوالۍ',
        'ثبت ولسوالی جدید'          => 'نوې ولسوالۍ ثبت',
        'لیست تمام ولسوالی‌ها'       => 'د ټولو ولسوالیو لېست',
        'داشبورد'                   => 'ډشبورډ',
        'صفحه اصلی'                 => 'کور',
        'خروج'                      => 'وتل',
    ],
    'en' => [
        'ولایات'                         => 'Provinces',
        'ثبت ولایت جدید'                => 'New Province',
        'تمام ولایات'                   => 'All Provinces',
        'ولسوالی‌ها'                    => 'Districts',
        'ثبت ولسوالی جدید'             => 'New District',
        'تمام ولسوالی‌ها'               => 'All Districts',
        'ریاست‌ها'                       => 'Chairmanship',
        'ثبت ریاست جدید'                => 'New Chairmanships',
        'تمام ریاست‌ها'                  => 'All Chairmanships',
        'داشبورد'                       => 'Dashboard',
        'صفحه اصلی'                     => 'Home',
        'مهمانان ماه جاری'              => 'Current Month Guests',
        'آمار مهمانان'                   => 'Guest Statistics',
         // Titles
    'ثبت مراجعین' => 'Register Visitors',

    // Sections
    'اطلاعات شخصی' => 'Personal Information',
    'اطلاعات شغلی' => 'Job Information',
    'اطلاعات مکانی' => 'Location Information',
    'تضمین و مهمانداری' => 'Guarantor & Hosting',
    'توضیحات اضافی' => 'Additional Notes',

    // Common
    'ضروری' => 'Required',
    'اختیاری' => 'Optional',
    'بله' => 'Yes',
    'نخیر' => 'No',
    'بستن' => 'Close',
    'انصراف' => 'Cancel',

    // Personal info
    'اسم' => 'First Name',
    'تخلص' => 'Last Name',
    'اسم پدر' => 'Father Name',
    'شماره تماس' => 'Phone Number',

    'اسم خود را وارد کنید' => 'Enter your first name',
    'تخلص خود را وارد کنید' => 'Enter your last name',
    'اسم پدر را وارد کنید' => 'Enter father name',
    'شماره تماس را وارد کنید' => 'Enter phone number',

    // Job
    'وظیفه دارید' => 'Are you employed',
    'عنوان وظیفه' => 'Job Title',
    'ریاست مربوطه' => 'Related Department',
    'اداره مربوطه' => 'Related Administration',

    'عنوان وظیفه را وارد کنید' => 'Enter job title',
    'ریاست مربوطه را وارد کنید' => 'Enter department',
    'اداره مربوطه را وارد کنید' => 'Enter administration',

    // Location
    'ولایت مربوطه' => 'Province',
    'ولسوالی مربوطه' => 'District',
    'آدرس مکمل' => 'Full Address',

    'لطفاً ولایت مربوطه را انتخاب کنید!' => 'Please select a province!',
    'لطفاً ولسوالی مربوطه را انتخاب کنید!' => 'Please select a district',
    'آدرس مکمل را وارد کنید' => 'Enter full address',

    // Guarantor / Hosteler
    'تضمین کننده' => 'Guarantor',
    'مهماندار' => 'Host',

    'لطفاً تضمین کننده را انتخاب کنید!' => 'Please select a guarantor',
    'لطفاً مهماندار را انتخاب کنید!' => 'Please select a host',

    // Descriptions
    'توضیحات' => 'Description',
    'توضیحات اضافی را وارد کنید' => 'Enter additional notes',

    // Buttons
    'ثبت' => 'Submit',
    'ثبت مراجعین' => 'Register Visitors',

        'تنظیمات'                       => 'Settings',
        'خروج'                          => 'Logout',
        'logout_confirm'                => '%s! Are you sure you want to log out?',


    ],
];

function __($key)
{
    global $translations, $lang;
    return $translations[$lang][$key] ?? $key;
}

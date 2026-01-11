<?php require_once "layout/header.php"; ?>

<link href="assets/css/carousel.rtl.css" rel="stylesheet" />

<header data-bs-theme="dark">
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">سیستم مدیریت اجرائیه</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="تبديل التنقل">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">صفحه اصلی</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">در باره سیستم</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">در باره ما</a>
                    </li>
                </ul>
                <a href="login.php" class="btn btn-outline-success ms-2">ورود</a>
                <a href="register.php" class="btn btn-outline-primary">ثبت نام</a>
            </div>
        </div>
    </nav>
</header>

<main>
    <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                </svg>
                <div class="container">
                    <div class="carousel-caption text-start">
                        <h1>موضوع اول</h1>
                        <p class="opacity-75">
                          ذبیح‌الله عزیزی، نامی آمیخته با وقار، صداقت و تلاش خستگی‌ناپذیر است. شخصیتی که با اخلاق نیکو، اندیشه‌ی روشن و تعهد در عمل، همواره الهام‌بخش اطرافیان خود بوده است. حضور او مایه‌ی اطمینان، گفتارش نشان خرد، و رفتارش آیینه‌ی مسئولیت‌پذیری است. بی‌تردید اثر نیک او در دل‌ها ماندگار خواهد ماند و مسیر زندگی‌اش همواره روشن و پربرکت باد.
                        </p>
                        <p><a class="btn btn-lg btn-primary" href="#">بیشتر</a></p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                </svg>
                <div class="container">
                    <div class="carousel-caption text-start">
                        <h1>عنوان دوم</h1>
                        <p>
                           ذبیح‌الله عزیزی، شخصیتی متین و اندیشمند که رفتار شایسته و گفتار سنجیده‌اش نشان از عمق شخصیت و پاکی نیت او دارد. او با تلاش پیوسته، روحیه‌ی مسئولیت‌پذیر و اخلاق پسندیده، جایگاهی ارزشمند در دل اطرافیان یافته است. حضورش آرامش‌بخش و اثر وجودش سازنده است و بی‌گمان نام نیک و کردار شایسته‌اش همواره به نیکی یاد خواهد شد.
                        </p>
                        <p><a class="btn btn-lg btn-primary" href="#">بیشتر</a></p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                </svg>
                <div class="container">
                    <div class="carousel-caption text-start">
                        <h1>موضوع سوم</h1>
                        <p>
                           ذبیح‌الله عزیزی، انسانی فرهیخته و خوش‌نام که صداقت در گفتار و استواری در کردار از ویژگی‌های برجسته‌ی اوست. او با منش نیک، نگاه مسئولانه و تلاش صادقانه، همواره منشأ خیر و تأثیر مثبت در محیط پیرامون خود بوده است. شخصیت آرام و متینش اعتماد می‌آفریند و نامش با احترام و نیکی در یادها باقی خواهد ماند.
                        </p>
                        <p><a class="btn btn-lg btn-primary" href="#">بیشتر</a></p>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">قبلی</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">بعدی</span>
        </button>
    </div>
</main>

<?php require_once "layout/footer.php"; ?>
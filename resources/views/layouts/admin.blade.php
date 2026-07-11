<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>{{ config('app.name', 'Cloud Crystal') }} - @yield('title')</title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <meta name="_token" content="{{ csrf_token() }}">

        <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-touch-icon.png">
        <link rel="icon" type="image/png" href="/favicons/favicon-32x32.png" sizes="32x32">
        <link rel="icon" type="image/png" href="/favicons/favicon-16x16.png" sizes="16x16">
        <link rel="manifest" href="/favicons/manifest.json">
        <link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#bc6e3c">
        <link rel="shortcut icon" href="/favicons/favicon.ico">
        <meta name="msapplication-config" content="/favicons/browserconfig.xml">
        <meta name="theme-color" content="#0e4688">

        @include('layouts.scripts')

        @section('scripts')
            {!! Theme::css('vendor/select2/select2.min.css?t={cache-version}') !!}
            {!! Theme::css('vendor/bootstrap/bootstrap.min.css?t={cache-version}') !!}
            {!! Theme::css('vendor/adminlte/admin.min.css?t={cache-version}') !!}
            {!! Theme::css('vendor/adminlte/colors/skin-blue.min.css?t={cache-version}') !!}
            {!! Theme::css('vendor/sweetalert/sweetalert.min.css?t={cache-version}') !!}
            {!! Theme::css('vendor/animate/animate.min.css?t={cache-version}') !!}
            {!! Theme::css('css/pterodactyl.css?t={cache-version}') !!}
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">

            <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
            <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
            <![endif]-->
        @show
    </head>
    <body class="hold-transition skin-blue fixed sidebar-mini">
        <div class="wrapper">
            <header class="main-header">
                <a href="{{ route('index') }}" class="logo">
<svg version="1.1" viewBox="0 0 1244 535" xmlns="http://www.w3.org/2000/svg" xmlns:svg="http://www.w3.org/2000/svg" width="120pt" height="34pt">
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="m 408.9754,575.25348 317.65627,0.0145 -60.71481,115.34573 -311.96066,0.65391 v 0 z" id="path9" transform="scale(0.75)" sodipodi:nodetypes="cccscc"></path>
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="M 54.380816,638.57838 11.761634,585 l 0.0062,-219.67888 c 2.55e-4,-8.9813 5.565284,-11.75692 12.075453,-5.80143 16.205353,14.82461 54.159277,49.67914 143.049715,130.39044 -0.001,0.005 -0.47944,85.18053 -0.47944,85.18053 L 320.70964,575.256 260.98296,692.00635 97,692.15676 Z" id="path10" transform="scale(0.75)" sodipodi:nodetypes="ccscccccc" inkscape:path-effect="#path-effect6" inkscape:original-d="M 54.380816,638.57838 11.761634,585 l 0.0067,-235.94097 c 3.4e-5,-1.19651 0,0 155.124706,140.8511 -0.001,0.005 -0.47944,85.18053 -0.47944,85.18053 L 320.70964,575.256 260.98296,692.00635 97,692.15676 Z"></path>
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="m 965.38712,311.46297 19.0738,-18.23149 c 49.67868,-47.48487 71.69128,-68.46177 84.40658,-80.32635 6.879,-6.41881 18.1143,-16.83241 25.9807,-21.97954 7.5547,-4.94322 18.5059,5.6089 21.4048,15.60011 l 13.7858,47.51356 3.9708,-7.40305 a 112.3152,112.3152 148.80365 0 1 97.7988,-59.2205 l 324.5602,-3.40306 c 6.7701,-0.071 17.8558,19.0503 25.9223,35.12602 9.6276,19.18677 13.3317,30.04306 12.8775,30.05874 L 1425,255.0751 c -102.3887,3.53655 -150.7021,7.54613 -228,19.02267 -71.2136,10.57319 -93.0153,19.05884 -135.9189,52.90223 -15.3556,12.11285 -87.62691,69.63729 -87.62691,69.63729 z" id="path11" transform="scale(0.75)" sodipodi:nodetypes="csssccsssssssc" inkscape:path-effect="#path-effect3" inkscape:original-d="m 965.38712,311.46297 19.0738,-18.23149 c 70.74918,-67.62487 85.38708,-81.48731 96.96948,-91.83251 12.3318,-11.01458 27.3418,-20.65614 29.5737,-12.96395 l 19.0347,65.60424 35.3618,-65.92726 390.968,-4.09935 c 5.3656,-0.0563 7.3494,1.25067 10.3938,6.5 21.2789,36.69015 29.0523,58.66244 28.406,58.68476 -170.1684,5.87769 0,0 -170.1684,5.87769 -102.3887,3.53655 -150.7021,7.54613 -228,19.02267 -71.2136,10.57319 -93.0153,19.05884 -135.9189,52.90223 -15.3556,12.11285 -87.62691,69.63729 -87.62691,69.63729 z"></path>
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="m 820.74956,499.29136 -0.0398,-57.93469 94.14233,-92.00374 a 5.5436061,5.5436061 22.530865 0 1 9.41794,3.90698 l 0.72525,69.66056 -94.47365,80.8654 a 5.9215033,5.9215033 24.699276 0 1 -9.77209,-4.49451 z" id="path12" transform="scale(0.75)" sodipodi:nodetypes="ccccc" inkscape:path-effect="#path-effect4" inkscape:original-d="m 820.75838,512.14281 -0.0486,-70.78614 103.42514,-101.07568 0.86038,82.63948 z"></path>
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="m 15,263.2761 v -42.51551 l -0.04639,-43.58237 8.546386,0.038 c 4.709077,0.0209 15.25,-1.50285 23.5,-2.08214 30.093434,-2.11307 68.014564,-16.92162 94.173824,-36.77575 26.45202,-20.07635 49.30402,-50.10126 61.94187,-81.266359 0.57859,-1.426816 1.47641,-3.756201 2.03148,-5.192351 l 3.59411,-9.29924 A 4.0663126,4.0663126 145.56566 0 1 212.53416,40 h 225.05582 227.84366 l -1.164,4.5 c -0.6402,2.475 -10.54872,27.9 -22.01892,56.5 l -20.8549,52 -111.6979,1.52353 C 448.26406,155.36147 352.1,156.35899 296,156.74026 c -44.15449,-0.0167 -129.86732,0.11743 -129.86732,0.11743 l 1.87369,246.6432 c -7.6e-4,-0.10045 0,0 -153.00637,-140.22479 z" id="path29" transform="scale(0.75)" sodipodi:nodetypes="cccsssscccsscssccc" inkscape:path-effect="#path-effect9" inkscape:original-d="m 15,263.2761 v -42.51551 l -0.04639,-43.58237 8.546386,0.038 c 4.709077,0.0209 15.25,-1.50285 23.5,-2.08214 C 77.09343,173.02101 115.01456,158.21246 141.17382,138.35833 168.35848,117.72593 191.74094,86.586242 204.14213,54.5 L 209.74632,40 h 227.84366 227.84366 l -1.164,4.5 c -0.6402,2.475 -10.54872,27.9 -22.01892,56.5 l -20.8549,52 -111.6979,1.52353 C 448.26406,155.36147 352.1,156.35899 296,156.74026 c -44.15449,-0.0167 -129.86732,0.11743 -129.86732,0.11743 l 1.87369,246.6432 c -7.6e-4,-0.10045 0,0 -153.00637,-140.22479 z"></path>
  <path style="fill:#800000;fill-opacity:1;stroke-width:2" d="m 1122.8633,365.17982 c 0,0 40.7929,-26.82618 59.1367,-32.8925 25.9262,-8.57385 74.5961,-19.28812 115,-25.31629 42.7935,-6.3847 106.199,-8.72486 240.3638,-8.8713 l 91.3638,-0.0997 3.875,5.5 c 2.1313,3.025 5.707,9.12143 7.9461,13.54762 l 4.071,8.04762 -40.3098,3.5769 c 1.8598,-0.16503 0,0 -424.5128,66.4546 z" id="path30" transform="scale(0.75)" sodipodi:nodetypes="cssscsscccc"></path>
  <path style="fill:#800000;stroke-width:2" d="m 979.98854,467.66081 c 0.015,0.0401 95.68316,-68.74305 95.68316,-68.74305 l 76.3283,38.71421 0.327,39.09037 -158.83651,116.01533 v 0 z" id="path31" transform="scale(0.75)" sodipodi:nodetypes="ccccscc"></path>
  <path style="fill:#850000;fill-opacity:1;stroke-width:2" d="m 820.78113,682.23635 0.0251,-21.2435 c 0.008,-6.62609 21.22674,-1.99362 40.68827,-35.66377 2.53569,-4.38697 16.66089,-41.18053 10.11841,-59.76192 l -5.56359,-18.82362 58.96882,-44.73648 -0.0617,136.87839 -85.75185,53.578 a 12.042438,12.042438 29.035216 0 1 -18.42346,-10.2271 z" id="path32" transform="scale(0.75)" sodipodi:nodetypes="csssccsc" inkscape:path-effect="#path-effect2" inkscape:original-d="m 820.75543,703.99054 0.0508,-42.99769 c 0.008,-6.62609 21.22674,-1.99362 40.68827,-35.66377 2.53569,-4.38697 16.66089,-41.18053 10.11841,-59.76192 l -5.56359,-18.82362 58.96882,-44.73648 -0.0617,136.87839 z"></path>
</svg>
                    
                </a>
                <nav class="navbar navbar-static-top">
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">تبديل التنقل</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <li class="user-menu">
                                <a href="{{ route('account') }}">
                                    <img src="https://www.gravatar.com/avatar/{{ md5(strtolower(Auth::user()->email)) }}?s=160" class="user-image" alt="صورة المستخدم">
                                    <span class="hidden-xs">{{ Auth::user()->name_first }} {{ Auth::user()->name_last }}</span>
                                </a>
                            </li>
                            <li>
                                <li><a href="{{ route('index') }}" data-toggle="tooltip" data-placement="bottom" title="الخروج من لوحة التحكم الإدارية"><i class="fa fa-server"></i></a></li>
                            </li>
                            <li>
                                <li><a href="{{ route('auth.logout') }}" id="logoutButton" data-toggle="tooltip" data-placement="bottom" title="تسجيل الخروج"><i class="fa fa-sign-out"></i></a></li>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <aside class="main-sidebar">
                <section class="sidebar">
                    <ul class="sidebar-menu">
                        <li class="header">كلاود كرستل - لوحة الإدارة</li>
                        <li class="{{ Route::currentRouteName() !== 'admin.index' ?: 'active' }}">
                            <a href="{{ route('admin.index') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" height="22" viewBox="2 0 22 16" width="14"><rect width="8" height="18" x="3" y="3" rx="1"></rect><path d="M7 3v18"></path><path d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z"></path></svg> <span>نظرة عامة</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.settings') ?: 'active' }}">
                            <a href="{{ route('admin.settings')}}">
                                <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="18" viewBox="0 -3 22 16" height="18"><path d="M 11.403018,7.7024498 11.225202,7.1153507 10.850957,6.4443432 10.428136,5.8994869 c -0.310816,-0.4005247 0,0 -0.357953,-0.373414 L 9.3184214,4.9235158 8.8004239,4.6375509 7.99999,4.4428549 6.8746552,4.816356 6.2433696,5.2684107 c -0.1233616,-0.057329 0,0 -0.6495416,0.6325494 L 5.1790902,6.422714 4.5857451,7.6115783 4.7268515,8.8765801 c 0.2770745,0.4991841 -0.00128,-0.00282 0.2705048,0.4882571 0.3717191,0.4966231 0,0 0.7556975,0.9065218 0.2203366,0.201499 0,0 0.5047954,0.435491 0.4845968,0.35269 0,0 1.1387034,0.633832 l 1.0907929,0.03145 c 0.3334807,-0.126257 0.3334807,-0.126257 0.3334807,-0.126257 -0.1421112,0.0538 0.024127,0.0023 0.1882714,-0.09299 0.2210401,-0.128323 0.4593146,-0.301374 0.1347293,-0.07543 0.5656228,-0.393737 0,0 0.5656228,-0.393737 0.118567,-0.08093 0,0 0.5604153,-0.517454 0.243998,-0.2729809 0,0 0.335749,-0.3851289 l 0.504003,-0.76264 0.243865,-0.6010444 0.06942,-0.4711506 z m 3.700215,2.6281472 c -0.456147,0.311472 -0.97945,0.511141 -1.434994,0.822179 -0.118556,0.08091 -0.148146,0.131155 -0.16149,0.274222 -0.05126,0.549757 0.02775,1.104338 -0.02356,1.654558 -0.04958,0.532311 -0.300442,0.958104 -0.741856,1.25973 -0.488161,0.333515 -1.050861,0.639497 -1.596454,0.871301 -0.466531,0.198055 -0.938147,0.19014 -1.3977818,-0.02356 C 9.203293,14.935976 8.7260791,14.559201 8.1823591,14.306198 8.0598152,14.249235 8.0029332,14.247883 7.8784083,14.300699 7.3501093,14.524814 6.8807074,14.868448 6.3521346,15.092635 5.886559,15.290092 5.4142468,15.282 4.9557301,15.068728 4.3874693,14.804406 3.8030258,14.460459 3.2947145,14.090555 2.8858261,13.793011 2.6496793,13.383891 2.5965559,12.880972 2.5362792,12.309895 2.6090883,11.732359 2.54887,11.162129 2.5346466,11.027605 2.5059031,10.978531 2.3966542,10.898992 1.9121531,10.546475 1.3509177,10.311706 0.86570144,9.9587672 0.45588048,9.6604419 0.22025264,9.2518598 0.16717999,8.7478099 0.10542035,8.160077 0.09992155,7.5186694 0.15486243,6.9291021 0.20454977,6.3967879 0.45529861,5.9709256 0.89671818,5.6693725 1.3530139,5.3576635 1.8766132,5.1576346 2.3322735,4.8463406 2.4509244,4.7652886 2.4804618,4.7150134 2.4937632,4.5721184 2.5448686,4.0226281 2.4656107,3.4684001 2.5167601,2.9184134 2.5663139,2.3861251 2.8172772,1.960273 3.2585956,1.6587183 3.7475555,1.3246755 4.3111574,1.0184234 4.8550634,0.78741394 5.3216184,0.58933831 5.793229,0.59720308 6.2528558,0.81095421 6.7966772,1.0639822 7.2739326,1.4408043 7.8176247,1.6937562 c 0.1225288,0.056989 0.1794102,0.058282 0.3039524,0.00548 0.528267,-0.2240416 0.9976602,-0.5676808 1.526257,-0.79188805 0.4655669,-0.19744154 0.9378719,-0.18933807 1.3964099,0.023898 0.568271,0.26430375 1.152708,0.60826205 1.661015,0.97817345 0.408868,0.2975794 0.645021,0.706688 0.698154,1.2095918 0.06027,0.5710268 -0.01249,1.1486242 0.0477,1.7187941 0.01421,0.1345144 0.04295,0.1836462 0.152215,0.2631599 0.484942,0.3528119 1.045895,0.5873913 1.530923,0.9402539 0.40983,0.2982722 0.645463,0.7069039 0.698512,1.2109746 0.06181,0.5877187 0.0673,1.2291086 0.0123,1.8187114 -0.04964,0.5322163 -0.300381,0.9581977 -0.741836,1.2596947 z" fill="currentColor" id="path1" sodipodi:nodetypes="cccsccccccccccccccccscccccccccccccccccccccccccccccccccccccccccccccc"></path><path d="M 9.8624122,7.9194531 C 9.8355666,7.2104162 8.6016444,6.0570209 7.9731444,6.0570209 c -0.6285,0 -1.808731,1.3413147 -1.808731,1.9698147 0,0.6285 1.2339223,1.8892679 1.8624223,1.8892679 0.6285,0 1.8593558,-1.3686004 1.8355765,-1.9966504 z m 1.5604848,0.026846 c 0,1.37127 -2.051637,3.5034439 -3.422907,3.5034439 -1.37127,0 -3.4765986,-2.0247913 -3.4765986,-3.3960613 0,-1.37127 2.1053286,-3.6108268 3.4765986,-3.6108268 1.37127,0 3.422907,2.1321742 3.422907,3.5034442 z" fill="currentColor" id="path2" sodipodi:nodetypes="ssssssssss"></path>&gt;</svg> <span>الضبط</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.api') ?: 'active' }}">
                            <a href="{{ route('admin.api.index')}}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" height="22" viewBox="2 0 22 16" width="14"><path d="m 17,19 c -0.552285,0 -1,-1.751678 -1,-1 v -2 c 0,-1.104569 1.056504,-2 2.161074,-2 H 20 c 1.104569,0 2,0.895431 2,2 v 2 c 0,0.552285 -0.447715,1 -1,1 z" id="path1" sodipodi:nodetypes="sssssssss" style="fill:#ffffff"></path>
  <path d="M17 21v-2" id="path2"></path>
  <path d="M 19,14 V 6.5 c 0,-4.6666646 -7,-4.6666646 -7,0 v 11 c 0,4.666665 -7,4.666665 -7,0 V 10" id="path3" sodipodi:nodetypes="cssssc"></path>
  <path d="M21 21v-2" id="path4"></path>
  <path d="M3 5V3" id="path5"></path>
  <path d="M 4,10 C 2.8954305,10 2,9.1045695 2,8 V 6 C 2,5.4477153 2.4477153,5 3,5 h 4 c 0.5522847,0 1,0.4477153 1,1 v 2 c 0,1.1045695 -0.8954305,2 -2,2 z" id="path6" sodipodi:nodetypes="sssssssss" style="fill:#ffffff"></path>
  <path d="M7 5V3" id="path7"></path></svg> <span>البرنامج API</span>
                            </a>
                        </li>
                        <li class="header">الإدارة</li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.databases') ?: 'active' }}">
                            <a href="{{ route('admin.databases') }}">
                                <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="18" viewBox="0 -3 22 16" height="18"><path fill-rule="evenodd" clip-rule="evenodd" d="m13.6657 9.17394c.165.09591.2059.15346.213.34645l.0314.83681c.0072.19448.0467.24984.2131.3465l.7664.42231c.1996.11001.2055.11887.2139.34693l.0298.82322c.0072.19865-.0321.2712-.2048.3717l-.6999.40737c-.1744.10603-.2124.16524-.2048.37161l.0294.80931c.0072.19865-.0321.27106-.2048.3717l-.7119.4145c-.1696.09172-.2362.09227-.4076.0044l-.7663-.42249c-.1705-.08896-.2387-.09272-.4068.0049l-.7243.42045c-.1652.09154-.2383.09268-.4067.0049l-.7663-.4225c-.1992-.1098-.2046-.11892-.213-.34645l-.0315-.83692c-.0072-.1944-.0469-.24988-.213-.34645l-.7664-.42232c-.1646-.0972-.2011-.15718-.214-.34694l-.0298-.8232c-.0075-.20554.0321-.26525.2048-.3717l.6999-.4074c.1747-.1017.2082-.17298.2048-.37161l-.0295-.80932c-.0074-.19849.0367-.26501.2048-.3717l.7119-.4145c.1675-.0974.2377-.09155.4076-.00443l.7663.42231c.166.09141.2437.08979.4067-.00493l.7243-.42034c.1967-.11434.2075-.11468.4067-.00493z" fill="currentColor"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M7.51205.790634c1.6785 0 3.22805.278466 4.37995.753016.5744.23665 1.0799.53521 1.4516.89716.3735.36386.648.83173.6482 1.38304l.008 2.23318-1.168-.01987-.0381-1.37262c-.2601.16444-.5501.31147-.8609.4395-1.152.47461-2.7013.75302-4.37995.75302-1.67835 0-3.22705-.2785-4.37896-.75302-.31094-.12812-.60145-.27495-.86188-.4395v1.74896c.00013.34327.33539.85756 1.35381 1.32054.96139.43693 1.88431.32041 3.43168.32131l-.00632 1.17667c-1.61817.09934-3.10021.25531-4.11345-.20524-.29484-.13406-.58007-.29238-.84071-.47177v1.86492c.00037.3432.33576.8567 1.35381 1.3195.79431.361 2.0945.14768 3.31649.22718l.01727 1.23121c-1.92676.05099-3.14132.22659-4.21533-.26161-1.10153-.5009-2.07826-1.3193-2.07859-2.4465V3.82385c.00019-.55111.27388-1.01923.64716-1.38304.37162-.36187.87838-.66054 1.4526-.89716C4.28492 1.06927 5.83393.79069 7.51205.790634z" fill="currentColor"></path></svg> <span>قواعد البيانات</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.locations') ?: 'active' }}">
                            <a href="{{ route('admin.locations') }}">
                                <i class="fa fa-globe"></i> <span>المواقع</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.nodes') ?: 'active' }}">
                            <a href="{{ route('admin.nodes') }}">
                                <i class="fa fa-sitemap"></i> <span>العقد</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.servers') ?: 'active' }}">
                            <a href="{{ route('admin.servers') }}">
                                <i class="fa fa-server"></i> <span>الخوادم</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.users') ?: 'active' }}">
                            <a href="{{ route('admin.users') }}">
                                <i class="fa fa-users"></i> <span>المستخدمين</span>
                            </a>
                        </li>
                        <li class="header">إدارة الخدمات</li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.mounts') ?: 'active' }}">
                            <a href="{{ route('admin.mounts') }}">
                                <i class="fa fa-magic"></i> <span>الوصلات</span>
                            </a>
                        </li>
                        <li class="{{ ! starts_with(Route::currentRouteName(), 'admin.nests') ?: 'active' }}">
                            <a href="{{ route('admin.nests') }}">
                                <i class="fa fa-th-large"></i> <span>الأعشاش</span>
                            </a>
                        </li>
                    </ul>
                </section>
            </aside>
            <div class="content-wrapper">
                <section class="content-header">
                    @yield('content-header')
                </section>
                <section class="content">
                    <div class="row">
                        <div class="col-xs-12">
                            @if (count($errors) > 0)
                                <div class="alert alert-danger">
                                    حدث خطأ في التحقق من البيانات المقدمة.<br><br>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @foreach (Alert::getMessages() as $type => $messages)
                                @foreach ($messages as $message)
                                    <div class="alert alert-{{ $type }} alert-dismissable" role="alert">
                                        {{ $message }}
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                    @yield('content')
                </section>
            </div>
            <footer class="main-footer">
                <div class="pull-right small text-gray" style="margin-right:10px;margin-top:-7px;">
                    <strong><i class="fa fa-fw {{ $appIsGit ? 'fa-git-square' : 'fa-code-fork' }}"></i></strong> {{ $appVersion }}<br />
                    <strong><i class="fa fa-fw fa-clock-o"></i></strong> {{ round(microtime(true) - LARAVEL_START, 3) }}ث
                </div>
                حقوق النشر &copy; 2025 - {{ date('Y') }} <a href="https://pterodactyl.io/">Cloud Crystal</a>.
            </footer>
        </div>
        @section('footer-scripts')
            <script src="/js/keyboard.polyfill.js" type="application/javascript"></script>
            <script>keyboardeventKeyPolyfill.polyfill();</script>

            {!! Theme::js('vendor/jquery/jquery.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/sweetalert/sweetalert.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/bootstrap/bootstrap.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/slimscroll/jquery.slimscroll.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/adminlte/app.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/bootstrap-notify/bootstrap-notify.min.js?t={cache-version}') !!}
            {!! Theme::js('vendor/select2/select2.full.min.js?t={cache-version}') !!}
            {!! Theme::js('js/admin/functions.js?t={cache-version}') !!}
            <script src="/js/autocomplete.js" type="application/javascript"></script>

            @if(Auth::user()->root_admin)
                <script>
                    $('#logoutButton').on('click', function (event) {
                        event.preventDefault();

                        var that = this;
                        swal({
                            title: 'هل أنت متأكد من رغبتك في تسجيل الخروج؟',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d9534f',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'نعم، تأكيد'
                        }, function () {
                             $.ajax({
                                type: 'POST',
                                url: '{{ route('auth.logout') }}',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },complete: function () {
                                    window.location.href = '{{route('auth.login')}}';
                                }
                        });
                    });
                });
                </script>
            @endif

            <script>
                $(function () {
                    $('[data-toggle="tooltip"]').tooltip();
                })
            </script>
        @show
    </body>
</html>
<!doctype html>
<html lang="ar">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> لوحة التحكم </title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/seodashlogo.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  </head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
  data-sidebar-position="fixed" data-header-position="fixed">
  <!-- Sidebar Start -->
  <aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
      <div class="brand-logo d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
          <img src="{{ asset('assets/images/logos/logo-light.svg') }}" alt="" />
        </a>
        <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
          <i class="ti ti-x fs-8"></i>
        </div>
      </div>
      <!-- Sidebar navigation-->
      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
            <span class="hide-menu">الرئيسية</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">لوحة التحكم</span>
            </a>
          </li>
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
            <span class="hide-menu">مكونات واجهة المستخدم</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('products.index') }}" aria-expanded="false"> <!-- تعديل الرابط إلى route الخاص بالمنتجات -->
              <span>
                <iconify-icon icon="solar:cart-large-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">المنتجات</span>
            </a>
        </li>


          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('branches.index') }}" aria-expanded="false">
              <span>
                <iconify-icon icon="mdi:source-branch" class="fs-6"></iconify-icon> <!-- ✅ الفروع -->
              </span>
              <span class="hide-menu">الفروع</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('section.index') }}" aria-expanded="false">
              <span>
                <iconify-icon icon="fluent:apps-20-filled" class="fs-6"></iconify-icon> <!-- ✅ الأقسام -->
              </span>
              <span class="hide-menu">الأقسام</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('suppliers.index') }}" aria-expanded="false">
              <span>
                <iconify-icon icon="material-symbols:local-shipping-rounded" class="fs-6"></iconify-icon> <!-- ✅ الموردين -->
              </span>
              <span class="hide-menu">الموردين</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('payments.index') }}" aria-expanded="false">
                <span>
                    <i class="bi bi-credit-card fs-6"></i>   <!-- أيقونة سلة التسوق -->
                </span>
                <span class="hide-menu">المدفوعات</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('order.statistics') }}" aria-expanded="false">
                <span>
                    <i class="bi bi-bar-chart-fill fs-6"></i>
                </span>
                <span class="hide-menu">الاحصائيات</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('supplier.statistics') }}" aria-expanded="false">
                <span>
                    <i class="bi bi-bar-chart-fill fs-6"></i>
                </span>
                <span class="hide-menu">احصائيات الموردين</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('show.comments') }}" aria-expanded="false">
                <span>
                    <i class="bi bi-chat-dots-fill fs-6"></i>
                </span>
                <span class="hide-menu">التعليقات</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('out_of_stock') }}" aria-expanded="false">
                <span>
                    <i class="bi bi-exclamation-circle-fill fs-6 text-danger"></i>
                </span>
                <span class="hide-menu">المنتجات المنهية</span>
            </a>
        </li>


          <li class="sidebar-item">
            @if(auth()->user()->role === 'admin')  <!-- تحقق من دور المستخدم -->
              <a class="sidebar-link" href="{{ route('users.index') }}" aria-expanded="false">
                <span>
                    <iconify-icon icon="mdi:account-circle-outline" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">المستخدمون</span>
              </a>
            @else
              <!-- في حالة عدم وجود صلاحية -->
              <span class="text-muted">ليس لديك صلاحية للوصول إلى هذه الصفحة</span>
            @endif
          </li>

          <li class="nav-small-cap">
            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-6"></iconify-icon>
            <span class="hide-menu">التوثيق</span>
          </li>
          <li class="sidebar-item">
            @if(auth()->user()->role === 'admin')  <!-- تحقق من صلاحية المستخدم -->
              <a class="sidebar-link" href="{{ route('register') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:user-plus-rounded-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">التسجيل</span>
              </a>
            @else
              <!-- في حالة عدم وجود صلاحية -->
              <span class="text-muted">ليس لديك صلاحية للوصول إلى هذه الصفحة</span>
            @endif
          </li>


        </ul>
      </nav>
      <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  بداية الرأس -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="{{ route('notifications.index') }}">
                <i class="ti ti-bell-ringing"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <!-- Display user name -->
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">{{ Auth::user()->name }}</p> <!-- Display user's name -->
                    </a>
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 dropdown-item">
                        <i class="ti ti-user fs-6"></i>
                        <p class="mb-0 fs-3">حسابي</p>
                    </a>
                    <!-- Log out button -->
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block">تسجيل الخروج</button>
                    </form>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>

      @yield('contact')
    </div>



    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

</body>

</html>

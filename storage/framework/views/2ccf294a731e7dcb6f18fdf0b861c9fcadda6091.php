    <?php
      $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();
    ?>

    <header
      class="header-area header-2 h7-header header-absolute section-gap-x <?php echo e($currentRoute !== 'home' ? 'header--white' : ''); ?>">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="header-wrapper">
              <!-- site logo -->
              <div class="site_logo">
                <a class="logo" href="<?php echo e(route('home')); ?>">
                  <?php if($currentRoute === 'home'): ?>
                    <img src="<?php echo e(asset('common/logo (1).png')); ?>" alt="Sun Group" />
                  <?php else: ?>
                    <img src="<?php echo e(asset('assets/images/logos/logo.svg')); ?>" alt="Sun Group" />
                  <?php endif; ?>
                </a>
              </div>

              <!-- navigation -->
              <div class="menu-area d-none d-lg-inline-flex align-items-center">
                <nav id="mobile-menu" class="mainmenu" style="display: block">
                  <ul>
                    <li class="has-dropdown <?php echo e($currentRoute === 'home' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('home')); ?>">Home</a>
                    </li>
                    <li class="has-dropdown <?php echo e($currentRoute === 'about' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('about')); ?>">About</a>
                    </li>
                    <li class="<?php echo e($currentRoute === 'contactus' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('contactus')); ?>">Contact Us</a>
                    </li>
                  </ul>
                </nav>
              </div>

              <!-- header right info -->
              <div class="header-right-item d-none d-lg-inline-flex">
                <div class="header-button">
                  <a class="tj-primary-btn" href="<?php echo e(route('contactus')); ?>">
                    <span class="btn-text"><span>Let’s Talk</span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
                <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </div>

              <!-- menu bar -->
              <div class="menu_bar mobile_menu_bar d-lg-none">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Popup -->
      <div class="search_popup">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-8">
              <div class="tj_search_wrapper">
                <div class="search_form">
                  <form action="#">
                    <div class="search_input">
                      <div class="search-box">
                        <input
                          class="search-form-input"
                          type="text"
                          placeholder="Type Words and Hit Enter"
                          required="" />
                        <button type="submit">
                          <i class="tji-search"></i>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- end: Header Area -->

    <!-- start: Header Area -->
    <header
      class="header-area header-2 h7-header header-duplicate header-sticky section-gap-x sticky">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="header-wrapper">
              <!-- site logo -->
              <div class="site_logo">
                <a class="logo" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('assets/images/logos/logo.svg')); ?>" alt="Sun Group" /></a>
              </div>

              <!-- navigation -->
              <div class="menu-area d-none d-lg-inline-flex align-items-center">
                <nav id="mobile-menu" class="mainmenu" style="display: block">
                  <ul>
                    <li class="has-dropdown <?php echo e($currentRoute === 'home' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('home')); ?>">Home</a>
                    </li>
                    <li class="has-dropdown <?php echo e($currentRoute === 'about' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('about')); ?>">About</a>
                    </li>
                    <li class="<?php echo e($currentRoute === 'contactus' ? 'current-menu-ancestor' : ''); ?>">
                      <a href="<?php echo e(route('contactus')); ?>">Contact Us</a>
                    </li>
                  </ul>
                </nav>
              </div>

              <!-- header right info -->
              <div class="header-right-item d-none d-lg-inline-flex">
                <div class="header-button">
                  <a class="tj-primary-btn" href="<?php echo e(route('contactus')); ?>">
                    <span class="btn-text"><span>Let’s Talk</span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
                <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </div>

              
              <div class="menu_bar mobile_menu_bar d-lg-none">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Popup -->
      <div class="search_popup">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-8">
              <div class="tj_search_wrapper">
                <div class="search_form">
                  <form action="#">
                    <div class="search_input">
                      <div class="search-box">
                        <input
                          class="search-form-input"
                          type="text"
                          placeholder="Type Words and Hit Enter"
                          required="" />
                        <button type="submit">
                          <i class="tji-search"></i>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- end: Header Area -->


    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main id="primary" class="site-main">
          <div class="top-space-15"></div><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/kadson/resources/views/frontend/header.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="" />

  <!-- Site Title -->
  <title>SunGroup </title>

  <!-- Place favicon.ico in the root directory -->
  <link
    rel="shortcut icon"
    type="image/x-icon"
    href="assets/images/logos/logo-icon.svg" />
  <!-- CSS
    ============================================ -->
  <!-- CSS - Optimized for performance -->
  <link rel="preload" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>"></noscript>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome-pro.min.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/animate.min.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/sungroup-icons.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/nice-select.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/swiper.min.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/venobox.min.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/odometer-theme-default.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/meanmenu.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/main.css')); ?>" />
  <style>
    /* Normal home header: transparent background, white text/logo */
    .header-area.header-absolute:not(.header--white) {
      background-color: transparent !important;
      background: transparent !important;
      border-radius: 0 !important;
    }

    .header-area.header-absolute:not(.header--white) .mainmenu ul > li > a {
      color: #ffffff !important;
    }

    .header-area.header-absolute:not(.header--white) .mainmenu ul > li:hover > a {
      color: #ffffff !important;
    }
    
    .header-area.header-absolute:not(.header--white) .mainmenu ul > li.current-menu-ancestor > a,
    .header-area.header-absolute:not(.header--white) .mainmenu ul > li.current-menu-item > a {
      color: #fa4820 !important;
    }

    .header-area.header-absolute:not(.header--white) .site_logo,
    .header-area.header-absolute:not(.header--white) .site_logo a,
    .header-area.header-absolute:not(.header--white) .site_logo .logo {
      color: #ffffff !important;
    }

    /* Sticky header: white background, black text, with radius */
    .header-area.header-sticky {
      background-color: #ffffff !important;
      background: #ffffff !important;
      border-radius: 12px !important;
    }

    .header-area.header-sticky .header-wrapper {
      border-radius: 12px !important;
    }

    .header-area.header-sticky .mainmenu ul > li > a {
      color: #000000 !important;
    }

    .header-area.header-sticky .mainmenu ul > li:hover > a {
      color: #000000 !important;
    }
    
    .header-area.header-sticky .mainmenu ul > li.current-menu-ancestor > a,
    .header-area.header-sticky .mainmenu ul > li.current-menu-item > a {
      color: #fa4820 !important;
    }

    /* Remove extra border radius from normal home header wrapper */
    .header-area.header-absolute:not(.header--white) .header-wrapper {
      border-radius: 0 !important;
    }

    /* Extra safeguard for the home header variant */
    .h7-header.header-area.header-absolute {
      background-color: transparent !important;
      background: transparent !important;
      border-radius: 0 !important;
    }

    /* Hide duplicate sticky header completely on page load */
    .header-area.header-duplicate {
      display: none !important;
    }
    
    /* Show sticky header when it has the show-sticky class (added by JS after scroll) */
    .header-area.header-duplicate.show-sticky {
      display: block !important;
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      right: 0 !important;
      z-index: 999 !important;
      width: 100% !important;
    }
    
    /* Make header navigation links black for better visibility */
    .header-area .mainmenu ul > li > a {
      color: #000000 !important;
    }
    
    /* Make site logo text/name black if it's text-based */
    .header-area .site_logo,
    .header-area .site_logo a,
    .header-area .site_logo .logo {
      color: #000000 !important;
    }
    
    /* Ensure header links are black on hover (optional - can keep theme color or make black) */
    .header-area .mainmenu ul > li:hover > a {
      color: #000000 !important;
    }
    
    /* Active menu items: orange color */
    .header-area .mainmenu ul > li.current-menu-ancestor > a,
    .header-area .mainmenu ul > li.current-menu-item > a {
      color: #fa4820 !important;
    }
    
    /* Make sticky header links black too */
    .header-sticky .mainmenu ul > li > a {
      color: #000000 !important;
    }
    
    .header-sticky .mainmenu ul > li:hover > a {
      color: #000000 !important;
    }
    
    .header-sticky .mainmenu ul > li.current-menu-ancestor > a,
    .header-sticky .mainmenu ul > li.current-menu-item > a {
      color: #fa4820 !important;
    }
    
    /* Mobile header alignment fixes */
    @media (max-width: 991px) {
      .header-area {
        margin-left: 15px !important;
        margin-right: 15px !important;
        width: calc(100% - 30px) !important;
      }
      
      .header-area .container-fluid {
        padding-left: 0 !important;
        padding-right: 0 !important;
        width: 100% !important;
      }
      
      .header-area .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
      }
      
      .header-area .col-12 {
        padding-left: 0 !important;
        padding-right: 0 !important;
      }
      
      .header-area .header-wrapper {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 12px 15px !important;
        width: 100% !important;
        gap: 15px !important;
      }
      
      .header-area .site_logo {
        flex: 0 0 auto !important;
        display: flex !important;
        align-items: center !important;
        margin: 0 !important;
      }
      
      .header-area .site_logo .logo {
        display: flex !important;
        align-items: center !important;
        max-width: 120px !important;
        height: auto !important;
        margin: 0 !important;
      }
      
      .header-area .site_logo .logo img {
        max-width: 100% !important;
        height: auto !important;
        display: block !important;
        vertical-align: middle !important;
      }
      
      /* Redesigned hamburger menu for mobile */
      .header-area .menu_bar.mobile_menu_bar {
        flex: 0 0 auto !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0px 10px !important;
        padding: 10px !important;
        width: 48px !important;
        min-width: 48px !important;
        height: 40px !important;
        min-height: 40px !important;
        background: #fa481f !important;
        border-radius: 8px !important;
        cursor: pointer !important;
        position: relative !important;
        z-index: 100 !important;
        visibility: visible !important;
        opacity: 1 !important;
        box-sizing: border-box !important;
      }
      
      /* Ensure hamburger is visible on mobile */
      @media (max-width: 991px) {
        .header-area .menu_bar.mobile_menu_bar.d-lg-none {
          display: flex !important;
          visibility: visible !important;
          opacity: 1 !important;
        }
      }
      
      /* Redesigned hamburger lines */
      .header-area .menu_bar.mobile_menu_bar span {
        display: block !important;
        width: 22px !important;
        height: 2.5px !important;
        background-color: #ffffff !important;
        margin: 0.8px 0 !important;
        transition: all 0.3s ease !important;
        border-radius: 2px !important;
        opacity: 1 !important;
        visibility: visible !important;
        position: relative !important;
        flex-shrink: 0 !important;
      }
      
      .header-area .menu_bar.mobile_menu_bar span:first-child {
        margin-top: 0 !important;
        width: 22px !important;
      }
      
      .header-area .menu_bar.mobile_menu_bar span:last-child {
        margin-bottom: 0 !important;
        width: 22px !important;
      }
      
      .header-area .menu_bar.mobile_menu_bar span:nth-child(2) {
        width: 22px !important;
      }
      
      /* Force spans to be visible on mobile - override all other styles */
      @media (max-width: 991px) {
        .header-area .menu_bar.mobile_menu_bar.d-lg-none {
          display: flex !important;
          visibility: visible !important;
          opacity: 1 !important;
        }
        
        .header-area .menu_bar.mobile_menu_bar.d-lg-none span {
          display: block !important;
          visibility: visible !important;
          opacity: 1 !important;
          background-color: #ffffff !important;
          height: 2.5px !important;
          width: 22px !important;
          margin: 0.8px 0 !important;
          content: normal !important;
        }
        
        .header-area .menu_bar.mobile_menu_bar.d-lg-none span:first-child,
        .header-area .menu_bar.mobile_menu_bar.d-lg-none span:last-child,
        .header-area .menu_bar.mobile_menu_bar.d-lg-none span:nth-child(2) {
          display: block !important;
          visibility: visible !important;
          opacity: 1 !important;
          background-color: #ffffff !important;
          width: 22px !important;
        }
      }
    }
    
    @media (max-width: 575px) {
      .header-area {
        margin-left: 10px !important;
        margin-right: 10px !important;
        width: calc(100% - 20px) !important;
      }
      
      .header-area .header-wrapper {
        padding: 10px 12px !important;
        gap: 12px !important;
      }
      
      .header-area .site_logo .logo {
        max-width: 100px !important;
      }
    }
    
    /* Circle icon font size for mobile only */
    @media (max-width: 991px) {
      .circle-text-wrap .circle-icon {
        font-size: 43px !important;
      }
    }
  </style>
</head>

<body>
  <div class="body-overlay"></div>
  <!-- back to top start -->
  <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
  <!-- back to top end -->

  <!-- start: Search Popup -->
  <div class="search-popup-overlay"></div>
  <!-- end: Search Popup -->

  <!-- start: Offcanvas Menu -->
  <div class="tj-offcanvas-area d-none d-lg-block">
    <div class="hamburger_bg"></div>
    <div class="hamburger_wrapper">
      <div class="hamburger_inner">
        <div
          class="hamburger_top d-flex align-items-center justify-content-between">
          <div class="hamburger_logo">
            <a href="<?php echo e(route('home')); ?>" class="mobile_logo">
              <img src="assets/images/logos/logo.svg" alt="Logo" />
            </a>
          </div>
          <div class="hamburger_close">
            <button class="hamburger_close_btn">
              <i class="fa-thin fa-times"></i>
            </button>
          </div>
        </div>
        <div class="offcanvas-text">
          <p>
          Sun Clean Cleaning Ind LLC was founded in 1998, and has since played a key role in efficiently catering to the local as well as international cleaning industry.
          </p>
        </div>
        <!-- <div class="hamburger-search-area">
          <h5 class="hamburger-title">Search Now!</h5>
          <div class="hamburger_search">
            <form method="get" action="index.html">
              <button type="submit"><i class="tji-search"></i></button>
              <input type="search" autocomplete="off" name="s" value="" placeholder="Search here...">
            </form>
          </div>
        </div> -->
        <div class="hamburger-infos">
          <h5 class="hamburger-title">Contact Info</h5>
          <div class="contact-info">
            <div class="contact-item">
              <span class="subtitle">Phone</span>
              <a class="contact-link" href="tel:+97148895050">+971 4 889 5050</a>
              <a class="contact-link" href="tel:+971543085055">+971 54 308 5055</a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Email</span>
              <a class="contact-link" href="mailto:sales@sun-cleaning.com">sales@sun-cleaning.com</a>
              <a class="contact-link" href="mailto:admin@sun-cleaning.com">admin@sun-cleaning.com</a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Location</span>
              <span class="contact-link">Dubai Investment Park - 1 - Dubai - United Arab Emirates</span>
            </div>
          </div>
        </div>
      </div>
      <div class="hamburger-socials">
        <h5 class="hamburger-title">Follow Us</h5>
        <div class="social-links style-3">
          <ul>
             <li>
                     <a href="https://www.youtube.com/@SunCleanIndustries" target="_blank"><i class="fa-brands fa-square-youtube"></i></a>
                   </li>
                   <li>
                     <a href="https://www.instagram.com/soap_doctor" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                   </li>
            <!--<li>-->
            <!--  <a href="https://x.com/" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>-->
            <!--</li>-->
            <!--<li>-->
            <!--  <a href="https://www.linkedin.com/" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>-->
            <!--</li>-->
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- end: Offcanvas Menu -->

  <!-- start: Hamburger Menu -->
  <div class="hamburger-area d-lg-none">
    <div class="hamburger_bg"></div>
    <div class="hamburger_wrapper">
      <div class="hamburger_inner">
        <div
          class="hamburger_top d-flex align-items-center justify-content-between">
          <div class="hamburger_logo">
            <a href="<?php echo e(route('home')); ?>" class="mobile_logo">
              <img src="assets/images/logos/logo.svg" alt="Logo" />
            </a>
          </div>
          <div class="hamburger_close">
            <button class="hamburger_close_btn">
              <i class="fa-thin fa-times"></i>
            </button>
          </div>
        </div>
        <!-- <div class="hamburger-search-area">
          <h5 class="hamburger-title">Search Now!</h5>
          <div class="hamburger_search">
            <form method="get" action="index.html">
              <button type="submit"><i class="tji-search"></i></button>
              <input type="search" autocomplete="off" name="s" value="" placeholder="Search here...">
            </form>
          </div>
        </div> -->
        <div class="hamburger_menu">
          <div class="mobile_menu"></div>
        </div>
        <div class="hamburger-infos">
          <h5 class="hamburger-title">Contact Info</h5>
          <div class="contact-info">
            <div class="contact-item">
              <span class="subtitle">Phone</span>
              <a class="contact-link" href="tel:+97148895050">+971 4 889 5050</a>
              <a class="contact-link" href="tel:+971543085055">+971 54 308 5055</a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Email</span>
              <a class="contact-link" href="mailto:sales@sun-cleaning.com">sales@sun-cleaning.com</a>
              <a class="contact-link" href="mailto:admin@sun-cleaning.com">admin@sun-cleaning.com</a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Location</span>
              <span class="contact-link">Dubai Investment Park - 1 - Dubai - United Arab Emirates</span>
            </div>
          </div>
        </div>
      </div>
      <div class="hamburger-socials">
        <h5 class="hamburger-title">Follow Us</h5>
        <div class="social-links style-3">
          <ul>
             <li>
                     <a href="https://www.youtube.com/@SunCleanIndustries" target="_blank"><i class="fa-brands fa-square-youtube"></i></a>
                   </li>
                   <li>
                     <a href="https://www.instagram.com/soap_doctor" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                   </li>
            <!--<li>-->
            <!--  <a href="https://x.com/" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>-->
            <!--</li>-->
            <!--<li>-->
            <!--  <a href="https://www.linkedin.com/" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>-->
            <!--</li>-->
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- end: Hamburger Menu -->
  <?php echo $__env->yieldContent('content'); ?>
  
  <script>
    // Hide duplicate header on page load and show only after scrolling
    (function() {
      const duplicateHeader = document.querySelector('.header-area.header-duplicate');
      if (!duplicateHeader) return;
      
      // Hide immediately
      duplicateHeader.style.display = 'none';
      
      // Show sticky header only after scrolling down
      let lastScrollTop = 0;
      window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > 100 && scrollTop > lastScrollTop) {
          // Scrolling down - show sticky header
          duplicateHeader.classList.add('show-sticky');
        } else if (scrollTop < 50) {
          // At top - hide sticky header
          duplicateHeader.classList.remove('show-sticky');
        }
        lastScrollTop = scrollTop;
      });
    })();
  </script>




</body>

<script>
  const currentUrl = window.location.href;
  const menuItems = document.querySelectorAll('.mainmenu ul li a');

  menuItems.forEach(item => {
    if(currentUrl === item.href){
      item.parentElement.classList.add('current-menu-ancestor');
    } else {
      item.parentElement.classList.remove('current-menu-ancestor');
    }
  });
</script>


<!-- JavaScript - Optimized with defer for performance -->
<script src="<?php echo e(asset('assets/js/jquery.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/bootstrap.bundle.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/gsap.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/ScrollSmoother.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/gsap-scroll-to-plugin.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/gsap-scroll-trigger.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/gsap-split-text.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/jquery.nice-select.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/swiper.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/odometer.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/venobox.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/appear.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/wow.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/meanmenu.js')); ?>" defer></script>
<script src="<?php echo e(asset('assets/js/main.js')); ?>" defer></script>

<!-- Lazy loading for images -->
<script>
  // Add lazy loading to all images that don't already have it
  document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img:not([loading])');
    images.forEach(function(img) {
      // Skip if image is already in viewport or is a logo/icon
      if (img.src && !img.src.includes('logo') && !img.src.includes('icon')) {
        img.loading = 'lazy';
        // Add responsive container if no width/height
        if (!img.width && !img.height && !img.style.width && !img.style.height) {
          img.style.maxWidth = '100%';
          img.style.height = 'auto';
        }
      }
    });
  });
</script>



</html><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/kadson/resources/views/layouts/frontend.blade.php ENDPATH**/ ?>
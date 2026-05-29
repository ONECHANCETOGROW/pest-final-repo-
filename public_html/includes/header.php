<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? $page_title : "Parker Pest Pro"; ?></title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
  
  <!-- Core stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Header & Footer Stylesheet -->
  <link rel="stylesheet" href="assets/css/header-footer.css">
</head>
<body>

<!-- Header -->
<header id="pppHeader" class="ppp-header">
  <div class="ppp-header__container">
    <a href="index.php" class="ppp-header__logo">
      <img src="images/logo.png" alt="Parker Pest Pro Logo" class="ppp-logo-img">
      <span class="ppp-logo-text">Parker Pest Pro</span>
    </a>
    
    <nav class="ppp-header__nav">
      <ul class="ppp-header__nav-list">
        <li><a href="index.php">Home</a></li>
        <li class="dropdown">
          <a href="parker-pest-pro-services.html">Services <span class="dropdown-caret">▼</span></a>
          <ul class="dropdown-menu">
            <li><a href="general-pest-control.php">General Pest Control</a></li>
            <li><a href="general-pest-control.php">Rodent Control</a></li>
            <li><a href="bed-bug-removal.php">Bed Bug Removal</a></li>
            <li><a href="ant-control.php">Ant Control</a></li>
            <li><a href="cockroach-control.php">Cockroach Control</a></li>
            <li><a href="flea-tick-control.php">Flea & Tick Control</a></li>
            <li><a href="general-pest-control.php">Spider Control</a></li>
            <li><a href="bee-removal.php">Wasp & Bee Removal</a></li>
            <li><a href="commercial-pest-control.php">Commercial Pest Control</a></li>
            <li><a href="all-seasons-pest-control.php">Seasonal Pest Control</a></li>
            <li><a href="eco-friendly-pest-control.php">Eco-Friendly Pest Control</a></li>
          </ul>
        </li>
        <li><a href="all-seasons-pest-control.php">Seasonal Plan</a></li>
        <li class="dropdown">
          <a href="areas.php">Service Areas <span class="dropdown-caret">▼</span></a>
          <ul class="dropdown-menu">
            <li><a href="fort-bragg-ca.php">Fort Bragg, CA</a></li>
            <li><a href="ukiah-ca.php">Ukiah, CA</a></li>
            <li><a href="windsor-ca.php">Windsor, CA</a></li>
            <li><a href="lakeport-ca.php">Lakeport, CA</a></li>
            <li><a href="clearlake-ca.php">Clearlake, CA</a></li>
            <li><a href="willits-ca.php">Willits, CA</a></li>
            <li><a href="cloverdale-ca.php">Cloverdale, CA</a></li>
            <li><a href="healdsburg-ca.php">Healdsburg, CA</a></li>
            <li><a href="nice-ca.php">Nice, CA</a></li>
            <li><a href="lucerne-ca.php">Lucerne, CA</a></li>
            <li><a href="redwood-valley-ca.php">Redwood Valley, CA</a></li>
            <li><a href="boonville-ca.php">Boonville, CA</a></li>
            <li><a href="mendocino-ca.php">Mendocino, CA</a></li>
            <li><a href="gualala-ca.php">Gualala, CA</a></li>
            <li><a href="hillsborough-ca.php">Hillsborough, CA</a></li>
            <li><a href="kelseyville-ca.php">Kelseyville, CA</a></li>
            <li><a href="calistoga-ca.php">Calistoga, CA</a></li>
            <li><a href="santa-rosa-ca.php">Santa Rosa, CA</a></li>
          </ul>
        </li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="contact.php">Contact Us</a></li>
      </ul>
    </nav>
    
    <div class="ppp-header__ctas">
      <a href="tel:7075136283" class="ppp-header__phone">📞 (707) 513-6283</a>
      <a href="contact.php" class="ppp-header__btn">Get Quote →</a>
    </div>
    
    <button id="pppHamburger" class="ppp-hamburger" aria-label="Open Menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</header>

<!-- Mobile Drawer Overlay -->
<div id="pppDrawerOverlay" class="ppp-drawer-overlay"></div>

<!-- Mobile Drawer -->
<div id="pppMobileDrawer" class="ppp-drawer">
  <div class="ppp-drawer__header">
    <span class="ppp-drawer__title">Navigation Menu</span>
    <button id="pppDrawerClose" class="ppp-drawer__close" aria-label="Close Menu">&times;</button>
  </div>
  <nav class="ppp-drawer__nav">
    <ul class="ppp-drawer__nav-list">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="blog.php">Blog</a></li>
      <li><a href="all-seasons-pest-control.php">Seasonal Plan</a></li>
      <li><a href="areas.php">Service Areas</a></li>
      <li><a href="contact.php">Contact Us</a></li>
    </ul>
    <div class="ppp-drawer__ctas">
      <a href="contact.php" class="ppp-drawer__btn">Request Inspection</a>
      <div class="ppp-drawer__offices">
        <span class="ppp-drawer__offices-title">Call Local Office:</span>
        <a href="tel:7079627015">Fort Bragg: (707) 962-7015</a>
        <a href="tel:7075136283">Ukiah: (707) 513-6283</a>
        <a href="tel:7078376317">Windsor: (707) 837-6317</a>
        <a href="tel:7072649372">Lakeport: (707) 264-9372</a>
      </div>
    </div>
  </nav>
</div>

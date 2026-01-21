<?php
include __DIR__ . '/../env.php';
$base_url =  $_ENV['BASE_URL'];
$environment =  $_ENV['ENVIRONMENT'] ?? 'DEV';

$title = '';
$description = '';
$keywords = '';
$full_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")
    . "://" . $_SERVER['HTTP_HOST']
    . $_SERVER['REQUEST_URI'];
$path = $_SERVER['SCRIPT_NAME'];
$isLocal = (
    $_SERVER['HTTP_HOST'] == 'localhost' ||
    $_SERVER['SERVER_ADDR'] == '127.0.0.1' ||
    $_SERVER['SERVER_NAME'] == 'localhost'
);
$basePath = '/servicestation-Marketing-site';

switch ($path) {

    case '/index.php':
    case '/':
        $title = 'Home Page';
        $description = '';
        $keywords = '';
        $og_title = $title;
        $og_site_name = 'ServiceStation';
        $og_url = $base_url;
        $og_type = 'website';
        $og_image = $base_url . 'assets/images/1000006639.png';
        break;

    case '/customer-management.php':
        $title = 'Customer Management - ServiceStation';
        $description = '';
        $keywords = '';
        $og_title = $title;
        $og_site_name = 'ServiceStation';
        $og_url = $base_url . 'customer-management';
        $og_type = 'website';
        $og_image = $base_url . 'assets/images/1000006639.png';
        break;
}

?>

<!doctype php>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <meta property="og:title" content="<?php echo $og_title; ?>">
    <meta property="og:site_name" content="<?php echo $og_site_name; ?>">
    <meta property="og:url" content="<?php echo $og_url; ?>">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:type" content="<?php echo $og_type; ?>">
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <title><?php echo $title; ?></title>
    <link rel="icon" href="<?php echo $base_url; ?>assets/images/favicon.png" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Phosphor Icon -->
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/duotone/style.css">

    <!-- Your custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
</head>

<body>

<header>
    <div class="container">
      <div class="header_nav_holder">
        <div class="cx_logo_holder">
          <a href="#"><img fetchpriority="high" width="207" height="47" class="img-fluid"
              src="./assets/images/logo.webp" alt="logo"></a>
        </div>

        <button class="cx_hamburg_btn">
          <img fetchpriority="high" width="19" height="19" class="w-100 img-fluid" src="<?php echo $base_url; ?>assets/images/menu-3-fill.webp"
            alt="icon" />
        </button>

        <ul class="cx_menu_lists_holder">
          <!-- Home -->
          <li class="nav-item">
            <a href="#" class="cstm_anchor_holder nav-link">
              Home
            </a>
          </li>

          <!-- Features Menu -->
          <li class="nav-item dropdown">
            <a class="cstm_anchor_holder nav-link dropdown-toggle">
              Features
            </a>
            <div class="dropdown-menu mobile_extra_content_dropdown_menu">
              <div class="dropdown_all_items_container">
                <!-- Left panel -->
                <div class="menu_item_panel">
                  <a href="#" class="menu_item" data-target="customer-management" data-heading="Customer Management" data-right-target="customer-management-right">
                    <i class="ph ph-users ph-duotone"></i>
                    Customer Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="work-order-management" data-heading="Work Order Management" data-right-target="work-order-management-right">
                    <i class="ph ph-clipboard-text ph-duotone"></i>
                    Work Order Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="stock-management" data-heading="Stock Management" data-right-target="">
                    <i class="ph ph-codesandbox-logo ph-duotone"></i>
                    Stock Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="invoicing-payments" data-heading="Invoicing & Payments" data-right-target="">
                    <i class="ph ph-invoice ph-duotone"></i>
                    Invoicing & Payments
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="service-contract-management" data-heading="Service Contract Management" data-right-target="">
                    <i class="ph ph-address-book ph-duotone"></i>
                    Service Contract Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="ticketing" data-heading="Ticketing" data-right-target="">
                    <i class="ph ph-ticket ph-duotone"></i>
                    Ticketing
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="warranty-management" data-heading="Warranty Management" data-right-target="">
                    <i class="ph ph-shield-checkered ph-duotone"></i>
                    Warranty Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="dispatch-management" data-heading="Dispatch Management" data-right-target="">
                    <i class="ph ph-truck ph-duotone"></i>
                    Dispatch Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="spare-part-management" data-heading="Spare Part Management" data-right-target="">
                    <i class="ph ph-pipe-wrench ph-duotone"></i>
                    Spare Part Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="product-service-campaign" data-heading="Product Service Campaign" data-right-target="">
                    <i class="ph ph-pencil-ruler ph-duotone"></i>
                    Product Service Campaign
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="service-centre" data-heading="Service Centre Repairs & Returns" data-right-target="">
                    <i class="ph ph-wrench ph-duotone"></i>
                    Service Centre Repairs & Returns
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="tat-sla" data-heading="TAT & SLA" data-right-target="">
                    <i class="ph ph-briefcase ph-duotone"></i>
                    TAT & SLA
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="finOps" data-heading="FinOps" data-right-target="">
                    <i class="ph ph-bank ph-duotone"></i>
                    FinOps
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="asset-management" data-heading="Asset Management" data-right-target="">
                    <i class="ph ph-cube ph-duotone"></i>
                    Asset Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="entitlement-management" data-heading="Entitlement Management" data-right-target="">
                    <i class="ph ph-user-square ph-duotone"></i>
                    Entitlement Management
                    <span class="arrow">&rarr;</span>
                  </a>
                </div>

                <!-- Middle panel -->
                <div class="menu_subitems_panel more_menu_right_panel">
                  <div class="back_right_btn">
                    <div class="icon_holder">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path
                          d="M7.82843 10.9999H20V12.9999H7.82843L13.1924 18.3638L11.7782 19.778L4 11.9999L11.7782 4.22168L13.1924 5.63589L7.82843 10.9999Z">
                        </path>
                      </svg>
                    </div>
                    <h4 class="dynamic_heading_holder">Test</h4>
                  </div>

                  <!-- Customer Management -->
                  <div class="submenu_group" id="customer-management">
                    <h4 class="main_heading_holder">Customer Management</h4>
                    <div class="submenu_links_outer_holder">
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Contacts Management</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Companies Management</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                    </div>
                  </div>

                  <!-- Work Order Management -->
                  <div class="submenu_group" id="work-order-management">
                    <h4 class="main_heading_holder">Work Order Management</h4>
                    <div class="submenu_links_outer_holder">
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Requests</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Job Sheets</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Estimates</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Service Reports</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Schedule & Dispatch</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Scheduled Maintenance</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Service Appointments</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                        <a href="#" class="submenu_item">
                            <span class="heading_span_holder">Notes & Attachments</span>
                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus nisi.</span>
                        </a>
                    </div>
                  </div>

                  <!-- Stock Management -->
                  <div class="submenu_group" id="stock-management">
                    <img src="https://www.codelogicx.com/assets/images/services-staff-abstract-img-2.webp" alt="image" />
                    <div class="content_wrapper_holder">
                        <h4 class="heading_holder">Lorem Ipsum</h4>
                        <p class="content_holder">Etiam ut massa lobortis, sodales risus viverra, consequat turpis. Sed auctor neque tellus, eu finibus eros sagittis eget. Nunc euismod, nisl sit amet ultricies imperdiet, erat libero elementum neque, imperdiet ullamcorper quam ligula in risus.</p>
                        <p class="content_holder">Etiam ut massa lobortis, sodales risus viverra, consequat turpis. Sed auctor neque tellus, eu finibus eros sagittis eget. Nunc euismod, nisl sit amet ultricies imperdiet, erat libero elementum neque, imperdiet ullamcorper quam ligula in risus.</p>
                    </div>
                  </div>
                </div>

                <!-- Right panel -->
                <div class="content_right_panel">
                    <div class="each_right_panel_holder" data-right-id="customer-management-right">
                        <img fetchpriority="high" class="img-fluid" src="./assets/images/capabilities-menu-banner.webp"
                        alt="image" />
                        <p class="content_holder">Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.</p>
                    </div>

                    <div class="each_right_panel_holder" data-right-id="work-order-management-right">
                        <!-- <h2 class="heading_holder">work-order-management</h2> -->
                        <img fetchpriority="high" class="img-fluid" src="./assets/images/capabilities-menu-banner.webp"
                        alt="image" />
                        <p class="content_holder">Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus. Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus. Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.Consecte tur adipiscing elit. Pellente sque luctus nisi dapibus mauris ege stas cursus.</p>
                    </div>
                </div>
              </div>
            </div>
          </li>

          <!-- Industries Menu -->
          <li class="nav-item dropdown">
            <a class="cstm_anchor_holder nav-link dropdown-toggle">
              Industries
            </a>
            <div class="dropdown-menu mobile_extra_content_dropdown_menu">
              <div class="dropdown_all_items_container">
                <!-- Left panel -->
                <div class="menu_item_panel">
                  <a href="#" class="menu_item" data-target="hvac" data-heading="HVAC" data-right-target="">
                    <i class="ph ph-plug-charging ph-duotone"></i>
                    HVAC
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="plumbing" data-heading="Plumbing" data-right-target="">
                    <i class="ph ph-plug-charging ph-duotone"></i>
                    Plumbing
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="electrical" data-heading="Electrical" data-right-target="">
                    <i class="ph ph-lightning ph-duotone"></i>
                    Electrical
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="roofing" data-heading="Roofing" data-right-target="">
                    <i class="ph ph-solar-roof ph-duotone"></i>  
                    Roofing
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="field-asset-management" data-heading="Field Asset Management" data-right-target="">
                    <i class="ph ph-map-pin-simple-line ph-duotone"></i>
                    Field Asset Management
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="cleaning-service" data-heading="Cleaning Service" data-right-target="">
                    <i class="ph ph-broom ph-duotone"></i>
                    Cleaning Service
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="general-contracting" data-heading="General Contracting" data-right-target="">
                    <i class="ph ph-briefcase ph-duotone"></i>
                    General Contracting
                    <span class="arrow">&rarr;</span>
                  </a>
                  <a href="#" class="menu_item" data-target="construction-management" data-heading="Construction Management" data-right-target="">
                    <i class="ph ph-hard-hat ph-duotone"></i>
                    Construction Management
                    <span class="arrow">&rarr;</span>
                  </a>
                </div>

                <!-- Middle panel -->
                <div class="menu_subitems_panel more_menu_right_panel">
                  <div class="back_right_btn">
                    <div class="icon_holder">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path
                          d="M7.82843 10.9999H20V12.9999H7.82843L13.1924 18.3638L11.7782 19.778L4 11.9999L11.7782 4.22168L13.1924 5.63589L7.82843 10.9999Z">
                        </path>
                      </svg>
                    </div>
                    <h4 class="dynamic_heading_holder">Test</h4>
                  </div>

                  <!-- Stock Management -->
                  <div class="submenu_group" id="hvac">
                    <img src="https://www.codelogicx.com/assets/images/services-staff-abstract-img-2.webp" alt="image" />
                    <div class="content_wrapper_holder">
                        <h4 class="heading_holder">Lorem Ipsum</h4>
                        <p class="content_holder">Etiam ut massa lobortis, sodales risus viverra, consequat turpis. Sed auctor neque tellus, eu finibus eros sagittis eget. Nunc euismod, nisl sit amet ultricies imperdiet, erat libero elementum neque, imperdiet ullamcorper quam ligula in risus.</p>
                        <p class="content_holder">Etiam ut massa lobortis, sodales risus viverra, consequat turpis. Sed auctor neque tellus, eu finibus eros sagittis eget. Nunc euismod, nisl sit amet ultricies imperdiet, erat libero elementum neque, imperdiet ullamcorper quam ligula in risus.</p>
                    </div>
                  </div>
                </div>

                <!-- Right panel -->
                <div class="content_right_panel"></div>
              </div>
            </div>
          </li>

          <!-- Pricing Menu -->
          <li class="nav-item">
            <a href="#" class="cstm_anchor_holder nav-link">
              Pricing
            </a>
          </li>

          <li class="nav-item mobile_links_holder">
            <a href="#" class="cstm_anchor_holder">Contact</a>
          </li>

          <li class="nav-item mobile_links_holder">
            <a href="#" class="cstm_anchor_btn_holder">
                Book A Demo
                <i class="ph ph-arrow-circle-up-right ph-duotone"></i>
            </a>
          </li>
        </ul>

        <div class="menu_right_btns_holder">
            <a href="#" class="cstm_anchor_holder">Contact</a>
            <a href="#" class="cstm_anchor_btn_holder">
                Book A Demo
                <i class="ph ph-arrow-circle-up-right ph-duotone"></i>
            </a>
        </div>

        <button class="cx_delete_btn">
          <img fetchpriority="high" width="15" height="15" class="img-fluid" src="<?php echo $base_url; ?>assets/images/close.webp"
            alt="image" />
        </button>
      </div>
    </div>
</header>
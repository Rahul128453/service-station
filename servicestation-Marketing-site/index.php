<?php
require('includes/header.php');
?>

<section class="hero-banner-area" style="background-image: url('<?php echo $base_url; ?>assets/images/banner.webp');">
  <div class="overlay">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1 class="text-main">Smarter Service. Happier Customers. <br><span>Stronger Business.</span> </h1>
          <p>All-in-one service CRM that streamlines field operations, automates workflows,
            and delivers experiences your customers remember. </p>
          <div class="btn-area">
            <a href="#">Talk to Our Experts <i class="fa-solid fa-arrow-right"></i></a>
          </div>
          <figure>
            <img src="<?php echo $base_url; ?>assets/images/hero-banner.webp" class="img-fluid" alt="image" height="335" width="1075">
          </figure>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="features-section">
  <div class="container">
    <div class="text-center">
      <span class="badge-title">Features at a Glance</span>
      <h2 class="section-title">The Complete Toolkit for Managing Operations and Growth</h2>
      <p class="section-subtitle">
        ServiceStation brings all your essential operations under one unified system,
        helping your teams work faster, smarter, and more efficiently than ever.
      </p>
    </div>
    <div class="row align-items-start mt-5">
      <!-- LEFT TABS -->
      <div class="col-lg-5 col-md-6">
        <ul class="nav flex-column feature-tabs" role="tablist">

          <!-- <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1">
              <div class="icon-box">
                <span class="icon-bg">
                  <i class="ph-duotone ph-clipboard-text"></i>
                </span><div>
                Work Order Management</div>
            </button>
          </li> -->
            <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1">
              <div class="icon-box"> <span class="icon-bg">
                  <i class="ph-duotone ph-clipboard-text"></i>
                </span></div>
              Work Order Management
            </button>
          </li>

          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2">
              <div class="icon-box purple"> <span class="icon-bg">
                  <i class="ph-duotone ph-kanban"></i>
                </span></div>
              Hassle-free Service Ticket Management
            </button>
          </li>

          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3">
              <div class="icon-box orange"><span class="icon-bg">
                  <i class="ph-duotone ph-codesandbox-logo"></i>
                </span></div>
              Stock & Inventory Control
            </button>
          </li>

          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab4">
              <div class="icon-box indigo"> <span class="icon-bg">
                  <i class="ph-duotone ph-currency-circle-dollar"></i>
                </span></div>
              Invoicing & Payments Made Effortless
            </button>
          </li>

          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab5">
              <div class="icon-box green"> <span class="icon-bg">
                  <i class="ph-duotone ph-clock-user"></i>
                </span></div>
              Smart Scheduling & Dispatch
            </button>
          </li>

          <li class=" nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab6">
              <div class="icon-box brown"> <span class="icon-bg">
                  <i class="ph-duotone ph-chart-pie"></i>
                </span></div>
              Automate GRN & ERP Sync
            </button>
          </li>
        </ul>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-7 col-md-6">
        <div class="tab-content preview-card">

          <div class="tab-pane fade show active" id="tab1">
            <div class="dashboard-mock">
              <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
            </div>

            <h3 class="content-title">Work Order Management</h3>
            <p class="content-text">
              Create, assign, track, and complete jobs with zero chaos.
              Automate ticketing, streamline technician allocation, and
              maintain full visibility from start to finish.
            </p>
            <div class="read-more-area">
              <a href="#" class="read-more-btn">
                Read More <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="tab-pane fade" id="tab2">
            <div class="tab-pane fade show active" id="tab2">
              <div class="dashboard-mock">
                <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
              </div>

              <h3 class="content-title">Hassle-free Service Ticket Management</h3>
              <p class="content-text">
                Create, assign, track, and complete jobs with zero chaos.
                Automate ticketing, streamline technician allocation, and
                maintain full visibility from start to finish.
              </p>
              <div class="read-more-area">
                <a href="#" class="read-more-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>

          </div>
          <div class="tab-pane fade" id="tab3">
            <div class="tab-pane fade show active" id="tab3">
              <div class="dashboard-mock">
                <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
              </div>

              <h3 class="content-title">Stock & Inventory Control</h3>
              <p class="content-text">
                Create, assign, track, and complete jobs with zero chaos.
                Automate ticketing, streamline technician allocation, and
                maintain full visibility from start to finish.
              </p>
              <div class="read-more-area">
                <a href="#" class="read-more-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

            </div>
          </div>
          <div class="tab-pane fade" id="tab4">
            <div class="tab-pane fade show active" id="tab4">
              <div class="dashboard-mock">
                <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
              </div>

              <h3 class="content-title">Invoicing & Payments Made Effortless</h3>
              <p class="content-text">
                Create, assign, track, and complete jobs with zero chaos.
                Automate ticketing, streamline technician allocation, and
                maintain full visibility from start to finish.
              </p>
              <div class="read-more-area">
                <a href="#" class="read-more-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

            </div>
          </div>
          <div class="tab-pane fade" id="tab5">
            <div class="tab-pane fade show active" id="tab5">
              <div class="dashboard-mock">
                <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
              </div>

              <h3 class="content-title">Smart Scheduling & Dispatch</h3>
              <p class="content-text">
                Create, assign, track, and complete jobs with zero chaos.
                Automate ticketing, streamline technician allocation, and
                maintain full visibility from start to finish.
              </p>
              <div class="read-more-area">
                <a href="#" class="read-more-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

            </div>
          </div>
          <div class="tab-pane fade" id="tab6">
            <div class="tab-pane fade show active" id="tab6">
              <div class="dashboard-mock">
                <img src="<?php echo $base_url; ?>assets/images/Features-right.webp" class="img-fluid" alt="image" height="337" width="650">
              </div>

              <h3 class="content-title">Automate GRN & ERP Sync</h3>
              <p class="content-text">
                Create, assign, track, and complete jobs with zero chaos.
                Automate ticketing, streamline technician allocation, and
                maintain full visibility from start to finish.
              </p>
              <div class="read-more-area">
                <a href="#" class="read-more-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
</section>

<section class="why-factor-section">
  <div class="container">
    <div class="text-center-new">
      <span class="why-badge">The Why Factor</span>
      <h2 class="why-title">One Platform. Endless Service Possibilities</h2>
      <p class="why-subtitle">
        ServiceStation simplifies the way you run your service business —
        bringing scheduling, billing, workforce management, and customer care
        into one powerful hub. More control for you, more satisfaction for your customers.
      </p>
    </div>
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 col-md-12 why-item-box">
        <div class="why-text">
          <h5 class="why-item-title">
            Streamlined Service Ops
          </h5>
          <p>
            From dockets to invoices, manage every workflow step in one connected
            platform — faster, cleaner, and smarter.
          </p>
        </div>
        <img src="<?php echo $base_url; ?>assets/images/WhyFactor1.webp" class="why-img" alt="WhyFactor1" width="280" height="200">
      </div>
      <div class="col-lg-6 col-md-12 why-item-box">
        <div class="why-text">
          <h5 class="why-item-title">
            Customer-First Experience
          </h5>
          <p>
            Deliver faster, more reliable services with smooth communication
            and on-time execution.
          </p>
        </div>
        <img src="<?php echo $base_url; ?>assets/images/WhyFactor2.webp" class="why-img" alt="WhyFactor1" width="280" height="200">
      </div>
      <div class="col-lg-6 col-md-12 why-item-box">
        <div class="why-text">
          <h5 class="why-item-title">
            Easy to Use, Easy to Scale
          </h5>
          <p>
            Intuitive design means your team can get started instantly,
            while flexibility ensures ServiceStation grows with your business.
          </p>
        </div>
        <img src="<?php echo $base_url; ?>assets/images/WhyFactor3.webp" class="why-img" alt="WhyFactor1" width="280" height="200">
      </div>
      <div class="col-lg-6 col-md-12 why-item-box">
        <div class="why-text">
          <h5 class="why-item-title blue">
            Seamless Payments & Billing
          </h5>
          <p>
            Send branded invoices, accept payments in multiple currencies,
            and stay compliant with country-specific tax rules.
          </p>
        </div>
        <img src="<?php echo $base_url; ?>assets/images/WhyFactor4.webp" class="why-img" alt="WhyFactor4" width="280" height="200">
      </div>
    </div>
  </div>
</section>


<section class="testimonial-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="testimonial-badge">What Our Clients Say</span>
      <h2 class="testimonial-title">
        Trusted by Teams Who Keep the World Running
      </h2>
    </div>

  <div class="testimonial-slider">
  <div class="testimonial-track">

         <div class="testimonial-card">
          <div class="testimonial-img">
          <img src="<?php echo $base_url; ?>assets/images/Team-member.webp" class="img-fluid" alt="Client Photo" width="240" height="220">
          <span class="quote-mark">
            <img src="<?php echo $base_url; ?>assets/images/dot-icon.webp" class="img-fluid quote-mark-img" alt="Quote" width="64" height="45">
          </span>
        </div>
        <div class="testimonial-content">
          <p class="testimonial-text">
            Before using ServiceStation, tracking service dockets and closing jobs was a constant challenge. Today, my
            team handles it all with zero delays. For a company like ours, with a large field force and strict SLAs,
            ServiceStation has been a
            game-changer.
          </p>
          <p class="testimonial-author">
            — <strong class="strong">Anirban C.</strong>, Operations Manager, Big Appliances Company
          </p>
        </div>
      </div>

       <div class="testimonial-card">
          <div class="testimonial-img">
          <img src="<?php echo $base_url; ?>assets/images/Team-member.webp" class="img-fluid" alt="Client Photo" width="240" height="220">
          <span class="quote-mark">
            <img src="<?php echo $base_url; ?>assets/images/dot-icon.webp" class="img-fluid quote-mark-img" alt="Quote" width="64" height="45">
          </span>
        </div>
        <div class="testimonial-content">
          <p class="testimonial-text">
            Before using ServiceStation, tracking service dockets and closing jobs was a constant challenge. Today, my
            team handles it all with zero delays. For a company like ours, with a large field force and strict SLAs,
            ServiceStation has been a
            game-changer.
          </p>
          <p class="testimonial-author">
            — <strong class="strong">Anirban C.</strong>, Operations Manager, Big Appliances Company
          </p>
        </div>
      </div>

  </div>

  <div class="nav-section">
      <button class="prev"><i class="fa-solid fa-arrow-left"></i></button>
      <button class="next"><i class="fa-solid fa-arrow-right"></i></button>
  </div>

</div>


  </div>
</section>


<section class="industries-section" style="background-image: url(<?php echo $base_url; ?>assets/images/industry.webp);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="industries-badge">Industries</span>
      <h2 class="industries-title">
        Built for the Service Businesses That Keep the World Running
      </h2>
      <p class="industries-subtitle">
        No matter your trade, managing field operations can be complex.
        ServiceStation simplifies it all. Our platform is built for service
        professionals who need a complete solution that drives efficiency and growth.
      </p>
    </div>

    <div class="row">
      <div class="col-lg-3 col-md-6">
        <div class="industry-card image-card">
          <img src="<?php echo $base_url; ?>assets/images/Industries-3.webp" class="img-fluid" alt="industries image" width="320" height="375">
          <div class="industry-overlay">
            
           <span class="industry-icon">
               <i class="ph-duotone ph-chalkboard-teacher"></i>
            </span>

            <h5 class="image-card-text">Asset Maintenance, Repair & Management</h5>
            <p class="text-regular">
              Perfect for consumer electronics brands, repair networks,
              and warranty service providers. Manage work orders,
              diagnostics, spare parts, and technician workflows with
              precision, while offering customers transparent,
              reliable service at every step.
            </p>
          </div>
        </div>
      </div>


      <div class="col-lg-3 col-md-6">
        <div class="industry-card image-card">
          <img src="<?php echo $base_url; ?>assets/images/Industries-2.webp" class="img-fluid" alt="industries image" width="320" height="375">
          <div class="industry-overlay">
            <span class="industry-icon orange">
               <i class="ph-duotone ph-pipe-wrench"></i>
            </span>
            <h5 class="image-card-text">Automobile Repair & Maintenance</h5>
            <p class="text-regular">
              Perfect for consumer electronics brands, repair networks,
              and warranty service providers. Manage work orders,
              diagnostics, spare parts, and technician workflows with
              precision, while offering customers transparent,
              reliable service at every step.
            </p>
          </div>
        </div>
      </div>


      <div class="col-lg-3 col-md-6">
        <div class="industry-card image-card">
          <img src="<?php echo $base_url; ?>assets/images/Industries-3.webp" class="img-fluid" alt="industries image" width="320" height="375">
          <div class="industry-overlay">
             <span class="industry-icon yellow">
               <i class="ph-duotone ph-handshake"></i>
            </span>
            <h5 class="image-card-text">Electronics & Appliance Service</h5>
            <p class="text-regular">
              Perfect for consumer electronics brands, repair networks,
              and warranty service providers. Manage work orders,
              diagnostics, spare parts, and technician workflows with
              precision, while offering customers transparent,
              reliable service at every step.
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="industry-card image-card">
          <img src="<?php echo $base_url; ?>assets/images/Industries-1.webp" class="img-fluid" alt="industries image" width="320" height="375">
          <div class="industry-overlay">
              <span class="industry-icon brown">
               <i class="ph-duotone ph-circuitry"></i>
            </span>
            <h5 class="image-card-text">General Contract Management</h5>
            <p class="text-regular">
              Perfect for consumer electronics brands, repair networks,
              and warranty service providers. Manage work orders,
              diagnostics, spare parts, and technician workflows with
              precision, while offering customers transparent,
              reliable service at every step.
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="book-btn-div">
      <a href="#" class="book-btn">
        Book A Demo <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>


<section class="faq-section">
  <div class="container">
    <div class="col-lg-10 col-md-12 mx-auto">

      <div class="text-center mb-5">
        <span class="faq-badge">Still Have Questions?</span>
        <h2 class="faq-title">Frequently Asked Questions</h2>
        <p class="faq-subtitle">
          We’re here to help. Whether you’re running a single service center or managing
          operations across multiple regions, our team can guide you through the best
          setup for your workflow.
        </p>
      </div>


      <div class="accordion faq-accordion" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              How quickly can we get started?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Most teams go live within a few days. ServiceStation is designed to be intuitive,
              so setup is fast and onboarding is smooth.
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              Does ServiceStation support multiple locations?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes. You can manage service centers, regions, and teams from a single
              unified dashboard, with granular permissions and role-based access.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
              Is training required for my team?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Minimal. The platform is built to be easy to use, and most technicians
              and coordinators become comfortable within a day.
            </div>
          </div>
        </div>


        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
              Can it integrate with our existing systems?
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Absolutely. ServiceStation connects with CRMs, ERPs, accounting tools,
              payment gateways, and third-party apps through APIs and native integrations.
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
              Can we track stock, invoices, and technicians in real time?
            </button>
          </h2>
          <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes. You get full visibility across inventory, billing stages,
              technician assignments, job progress, and SLAs — all updated live.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>


<section class="cta-inefficiency" style="background-image: url(<?php echo $base_url; ?>assets/images/footer.webp);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-5 col-md-5 mb-4 mb-lg-0">
        <div class="cta-visual">
          <figure>
            <img src="<?php echo $base_url; ?>assets/images/talk.webp" alt="Support Expert" class="img-fluid cta-inefficiency-img" height="443" width="360">
          </figure>
          <div class="cta-shape-blue"></div>
          <div class="cta-shape-orange"></div>
        </div>
      </div>
      <div class="col-lg-7 col-md-7">
        <h2 class="cta-title">
          Every Hour of Inefficiency Costs You More Than You Think.
        </h2>

        <p class="cta-text">
          <strong>Lost jobs. Untracked expenses. Missed follow-ups.</strong>
          These are revenue leaks for real. ServiceStation plugs the gaps,
          streamlines your operations, and helps you reclaim time, money,
          and customers you’re losing every single day.
        </p>

        <p class="cta-text">
          <strong>Don’t let another day drain your bottom line. </strong>
        </p>

        <div class="talk-expert-btn">
          <a href="#" class="cta-btn">
            Talk to Our Product Experts Today <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require('includes/footer.php');
?>
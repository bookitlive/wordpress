<?php
/*
 * Category Slider
 */
?>

<div class="category-slider">
  <!-- Additional required wrapper -->
  <div class="swiper-wrapper">
    <!-- Slides -->
    <div class="swiper-slide">
      <div class="card">
        <header class="card__hd">
          <span class="card__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-health.svg'); ?></span>
          <h4 class="card__heading">Health</h4>
        </header>
        <div class="card__bd">
          <ul>
            <li><a href="#">Personal trainers</a></li>
            <li><a href="#">Gyms</a></li>
            <li><a href="#">Fitness classes</a></li>
            <li><a href="#">Yoga classes</a></li>
            <li><a href="#">Golf classes</a></li>
            <li><a href="#">Sports equipment hire</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="swiper-slide">
      <div class="card">
        <header class="card__hd">
          <span class="card__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-government.svg'); ?></span>
          <h4 class="card__heading">Government</h4>
        </header>
        <div class="card__bd">
          <ul>
            <li><a href="#">Personal trainers</a></li>
            <li><a href="#">Gyms</a></li>
            <li><a href="#">Fitness classes</a></li>
            <li><a href="#">Yoga classes</a></li>
            <li><a href="#">Golf classes</a></li>
            <li><a href="#">Sports equipment hire</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="swiper-slide">
      <div class="card">
        <header class="card__hd">
          <span class="card__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-university.svg'); ?></span>
          <h4 class="card__heading">Education &amp; Training</h4>
        </header>
        <div class="card__bd">
          <ul>
            <li><a href="#">Personal trainers</a></li>
            <li><a href="#">Gyms</a></li>
            <li><a href="#">Fitness classes</a></li>
            <li><a href="#">Yoga classes</a></li>
            <li><a href="#">Golf classes</a></li>
            <li><a href="#">Sports equipment hire</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="swiper-slide">
      <div class="card">
        <header class="card__hd">
          <span class="card__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-activities-tours.svg'); ?></span>
          <h4 class="card__heading">Activities &amp; Tours</h4>
        </header>
        <div class="card__bd">
          <ul>
            <li><a href="#">Personal trainers</a></li>
            <li><a href="#">Gyms</a></li>
            <li><a href="#">Fitness classes</a></li>
            <li><a href="#">Yoga classes</a></li>
            <li><a href="#">Golf classes</a></li>
            <li><a href="#">Sports equipment hire</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="swiper-slide">
      <div class="card">
        <header class="card__hd">
          <span class="card__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-maintenance-repairs.svg'); ?></span>
          <h4 class="card__heading">Maintenance &amp; Repairs</h4>
        </header>
        <div class="card__bd">
          <ul>
            <li><a href="#">Personal trainers</a></li>
            <li><a href="#">Gyms</a></li>
            <li><a href="#">Fitness classes</a></li>
            <li><a href="#">Yoga classes</a></li>
            <li><a href="#">Golf classes</a></li>
            <li><a href="#">Sports equipment hire</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="category-swiper-pagination swiper-pagination"></div>
</div>

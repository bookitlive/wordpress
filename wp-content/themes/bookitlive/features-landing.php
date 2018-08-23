<?php
/**
 * Template Name: Features landing
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'page'); ?>

  <section class="featured-solutions">
    <div class="container">
      <div class="featured-solutions__bd">
        <h2>Simplified solutions that take the stress away</h2>

        <ul class="icon-feature-list icon-feature-list--stacked">
          <li>
              <span class="icon-feature-list__icon">
                <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-globe.svg'); ?>
              </span>
            <h3>Take bookings online</h3>
            <p>Grow your business with online bookings. Simple, convenient and no fuss</p>
          </li>
          <li>
              <span class="icon-feature-list__icon">
                <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-schedules.svg'); ?>
              </span>
            <h3>Flexible schedules</h3>
            <p>Take bookings for any time of day or night. We work to your precise schedule.</p>
          </li>
          <li>
              <span class="icon-feature-list__icon">
                <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-time.svg'); ?>
              </span>
            <h3>Save valuable time</h3>
            <p>Take time back for where it matters most. BookitLive’s automated software does it all for you.</p>
          </li>
          <li>
              <span class="icon-feature-list__icon">
                <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-smartphone.svg'); ?>
              </span>
            <h3>Smart phone & tablet compatible</h3>
            <p>Make bookings easy for the 80% of customers on mobile devices.</p>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="featured-bookings">
    <div class="container">
      <div class="featured-bookings__bd">
        <h2>Designed for one-on-one and group bookings</h2>
        <p class="lead--lg">Allow your customers to access individual, group or class bookings.</p>

        <div class="block-content-image-callout">
          <div class="content-image-callout">
            <div class="content-image-callout__image">
              <img src="<?php echo get_template_directory_uri() . '/dist/images/massage.jpg'; ?>" alt="">
            </div>
            <div class="content-image-callout__copy">
              <h3 class="content-image-callout__heading">bookit - Appointments</h3>
              <p>Customers can schedule appointments and classes right within your
                website, your mobile app or on social media. Let them book at the exact
                moment they’re ready to.</p>
            </div>
          </div>

          <div class="content-image-callout">
            <div class="content-image-callout__image">
              <img src="<?php echo get_template_directory_uri() . '/dist/images/fitness-women.jpg'; ?>" alt="">
            </div>
            <div class="content-image-callout__copy">
              <h3 class="content-image-callout__heading">bookit course & class bookings</h3>
              <p>Easily accept bookings for events, classes and workshops. BookitLive
                makes it simple to connect and convert and easily fill seats.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="featured-specialised-features">
    <div class="container">
      <div class="featured-specialised-features__bd">
        <h2>Specialised features that lead the way</h2>
        <p class="lead--lg">BookitLive’s features let you design a form that
          simplifies sign-up for your<br>customers and makes it easier for you to
          achieve your business goals.</p>
      </div>

      <div class="featured-specialised-features__articles">
        <article>
          <h3>Appointment reminders</h3>
          <p>Send out appointment reminders and reduce costly no-shows by up to 80%.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-calendar.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
        <article>
          <h3>Client Database</h3>
          <p>Collect and manage client information, save yourself time, money and effort.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-people-group.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
        <article>
          <h3>Online payments</h3>
          <p>Accept payments at time of booking. BookItLive integrates with payment processing providers like eWAY, SecurePay and PayPal.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-payments.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
        <article>
          <h3>Deals and promos</h3>
          <p>Target repeat and new customers with specific deals and promotions that boost their loyalty.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-promos.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
        <article>
          <h3>Vouchers & Coupon Codes</h3>
          <p>Integrate unique features into the BookitLive platform and make it work for your business.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-vouchers.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
        <article>
          <h3>Mini website</h3>
          <p>Don’t have a website? We can set up a minisite that lets customers click through and book from other parts of the web.</p>
          <p class="featured-specialised-features__icon"><?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-website.svg'); ?></p>
          <p><a href="#" class="btn">Learn More</a></p>
        </article>
      </div>
    </div>
  </section>
<?php endwhile; ?>

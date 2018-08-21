<?php while (have_posts()) : the_post(); ?>
  <?php echo get_template_part('templates/blocks/hero-block'); ?>

  <div class="hm-hero-nav">
    <div class="container">
      <ol>
        <li class="active">bookit appointments</li>
        <li>bookit Classes and Courses</li>
        <li>bookit Events and Activities</li>
      </ol>
    </div>
  </div>

  <section class="brand-logos">
    <div class="container">
      <ul>
        <li><img src="<?php echo get_template_directory_uri(); ?>/dist/images/logo-edf.png" alt="" title="EDF"></li>
        <li><img src="<?php echo get_template_directory_uri(); ?>/dist/images/logo-nike.png" alt="" title="Nike"></li>
        <li><img src="<?php echo get_template_directory_uri(); ?>/dist/images/logo-twitter.png" alt="" title="Twitter"></li>
        <li><img src="<?php echo get_template_directory_uri(); ?>/dist/images/logo-orange.png" alt="" title="Orange"></li>
        <li>EDF</li>
        <li>Nike</li>
      </ul>
    </div>
  </section>

  <section class="hm-features">
    <div class="container">
      <div class="hm-features__bd">
        <p class="subhead">Make Your Bookings Easy</p>
        <h2>Let our powerful booking software do the work</h2>
        <p>Your time is valuable. Let us do the work for you.</p>
        <p>BookitLive is a hands-off booking solution that does the work for
          you. With powerful booking, reminder and scheduling features,
          BookitLive fits seamlessly into your business, allowing you to get
          back to what you do best—whatever that may be.</p>

        <ul class="icon-feature-list">
          <li>
            <span class="icon-feature-list__icon">
              <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-bell.svg'); ?>
            </span>
            <h3>Appointment Reminders</h3>
            <p>Automate reminders and reduce costly cancellations. </p>
          </li>
          <li>
            <span class="icon-feature-list__icon">
              <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-people.svg'); ?>
            </span>
            <h3>Individual or group bookings</h3>
            <p>Allows individual or multiple clients to book and expand your revenue. </p>
          </li>
          <li>
            <span class="icon-feature-list__icon">
              <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-rocket.svg'); ?>
            </span>
            <h3>Set up</h3>
            <p>Have no time to do it yourself. Pay a once-off set up fee and we’ll get BookitLive ready to go.</p>
          </li>
          <li>
            <span class="icon-feature-list__icon">
              <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-person-phone.svg'); ?>
            </span>
            <h3>Support &amp; Training </h3>
            <p>Get priority support and staff training specific to your complex needs.</p>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="hm-who-uses">
    <div class="container">
      <div class="hm-who-uses__bd">
        <h2 class="subhead">Who uses BookitLive?</h2>
        <p class="lead">Perfect for a range of service industries, such as Eductation & Training, Health & Wellbeing, Accounting & Finance, Tours & Activities, Sport & Fitness, Installations & Maintenance, BookitLive is your partnet to streamline your bookings.</p>
        <p>A business growth engine, we give entrepreneurs in every field the
          tools to convert and delight their leads.</p>
        <p>The powerful software can be customised and branded to your business
          needs so you can achieve your goals turn interested leads into satisfied
          customers.</p>
        <p>Perfect for a range of service industries, such as fitness and sport,
          finance, beauty, cleaning and healthcare, BookitLive is your partner to
          streamline your bookings.</p>
        <p><a class="btn solid green" href="#">View Our Features</a></p>
      </div>
    </div>
  </section>

  <section class="hm-categories">
    <div class="container">
      <?php get_template_part('templates/blocks/category-slider'); ?>
    </div>
  </section>

  <section class="case-studies">
    <header class="case-studies__hd">
      <div class="container">
        <h2>Take the time back in your day and concentrate<br>on what you do best</h2>
      </div>
    </header>
    <div class="case-studies__bd">
      <div class="container">
        <div class="case-study-content">
          <div class="case-study-slider">
            <div class="swiper-wrapper">
              <!-- Slides -->
              <div class="swiper-slide">
                <h3 class="subhead">Case Studies</h3>
                <p class="lead">Read about our clients who have used BookitLive
                  to get time back in their day and made their customer
                  relations simple. </p>
              </div>
              <div class="swiper-slide">
                <h3 class="subhead">Case Studies</h3>
                <p class="lead">Read about our clients who have used BookitLive
                  to get time back in their day and made their customer
                  relations simple. </p>
              </div>
            </div>
            <div class="case-swiper-pagination swiper-pagination"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="hm-news">
    <div class="container">
      <h2>Latest News</h2>
      <?php
        $news_args = array(
          'post_type' => 'post',
        );

        $news_query = new WP_Query( $news_args );
      ?>
      <div class="latest-news">
        <?php while ($news_query->have_posts()): $news_query->the_post(); ?>
          <article <?php post_class(); ?>>
            <header>
              <?php get_template_part('templates/entry-meta'); ?>
              <h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            </header>
            <div class="entry-summary">
              <?php the_excerpt(); ?>
            </div>
            <?php if( has_post_thumbnail() ): ?>
              <div class="entry-summary-feature">
                <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('summary-feature'); ?>
                </a>
              </div>
            <?php endif; ?>
          </article>
        <?php endwhile; ?>
      </div>
      <?php wp_reset_query(); ?>
    </div>
  </section>
<?php endwhile; ?>

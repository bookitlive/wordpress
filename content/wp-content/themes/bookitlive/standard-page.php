<?php
/**
 * Template Name: Standard page
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php echo get_template_part('templates/blocks/hero-block'); ?>

  <?php if (get_the_content()): ?>
  <div class="main-content">
    <div class="container">
      <div class="content-block">
        <?php the_content(); ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ( is_page(189) ): // FAQ page ?>
    <?php if( have_rows('faqs') ): ?>
      <div class="faqs">
        <div class="container faqs__container">
          <?php while( have_rows('faqs') ): the_row();
            // vars
            $question = get_sub_field('faqs_question');
            $answer = get_sub_field('faqs_answer');
            ?>
            <div class="faq js-collapsible">
              <h3 class="faq__heading js-collapsible-heading"><?php echo $question; ?></h3>
              <div class="faq__answer">
                <?php echo $answer; ?>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    <?php endif; ?>

    <section class="faq-support">
      <?php if( have_rows('faq_support') ): ?>
        <?php while( have_rows('faq_support') ): the_row();
          // vars
          $full_content = get_sub_field('faq_support_full_content');
          $support_types = get_sub_field('faq_support_support_types');
          ?>
            <div class="container">
              <div class="faq-support__full">
                <?php echo $full_content; ?>
              </div>
            </div>
          <?php get_template_part('templates/blocks/three_column_content_block'); ?>
        <?php endwhile; ?>
      <?php endif; ?>
    </section>
  <?php endif; ?>
<?php endwhile; ?>

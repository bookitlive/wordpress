<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>

<section class="industry-features">
  <div class="container">
    <div class="industry-features__bd">
    <?php echo get_template_part('templates/blocks/content-stacked-image-content'); ?>
    </div>
  </div>
</section>

<?php
  while ( the_flexible_field('content_blocks') ) {
    get_template_part( 'templates/blocks/'. get_row_layout() );
  }
?>

<?php
$industry_type = get_field('industry_type');

$business_args = array(
  'post_type' => 'businesses',
  'tax_query' => array(
    array(
      'taxonomy' => 'business_type',
      'field'    => 'slug',
      'terms'    => $industry_type->slug,
    ),
  ),
);

$business_loop = new WP_Query($business_args);
?>

<?php if ($business_loop->have_posts()) {
  $cat_icon = get_field('business_category_icon', $industry_type); ?>

  <section class="industry-businesses">
    <div class="container">
      <div class="industry-businesses__hd">
        <?php echo inline_svg($cat_icon); ?>
        <h2 class="subhead"><?php echo $industry_type->name; ?> businesses</h2>
      </div>
      <div class="industry-businesses__bd">
        <ul class="category-list">
        <?php while($business_loop->have_posts()) : $business_loop->the_post(); ?>
          <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
        <?php endwhile; ?>
        </ul>
      </div>
    </div>
  </section>

<?php } wp_reset_query(); ?>

<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>

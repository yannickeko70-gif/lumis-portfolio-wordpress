<?php get_header(); ?>
<main style="padding:120px 3.5rem 5rem;min-height:100vh;background:var(--noir);">
  <?php if(have_posts()):while(have_posts()):the_post(); ?>
    <h1 style="font-family:'Cormorant Garamond',serif;color:var(--white);font-size:3rem;"><?php the_title(); ?></h1>
    <div style="color:var(--sable-muted);margin-top:2rem;line-height:1.8;"><?php the_content(); ?></div>
  <?php endwhile;endif; ?>
</main>
<?php get_footer(); ?>

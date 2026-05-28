<?php get_header(); ?>

<section id="portfolio" style="min-height:100vh;padding-top:120px;">
  <div class="port-top">
    <div>
      <div class="s-tag reveal">Réalisations</div>
      <h2 class="s-title reveal d1">Notre <em>portfolio</em></h2>
    </div>
    <div class="port-filters reveal">
      <button class="f-btn active" data-f="all">Tous</button>
      <button class="f-btn" data-f="web">Web</button>
      <button class="f-btn" data-f="print">Print</button>
      <button class="f-btn" data-f="identity">Identité</button>
      <button class="f-btn" data-f="ux">UX/UI</button>
    </div>
  </div>

  <div class="port-grid" id="pgrid">
    <?php
    $projets = new WP_Query(['post_type'=>'projet','posts_per_page'=>12,'post_status'=>'publish']);
    if ($projets->have_posts()) :
        $first = true;
        while ($projets->have_posts()) : $projets->the_post();
            $terms = get_the_terms(get_the_ID(), 'categorie_projet');
            $cat_slug = ($terms && !is_wp_error($terms)) ? $terms[0]->slug : 'web';
            $cat_name = ($terms && !is_wp_error($terms)) ? $terms[0]->name : 'Web';
            $featured = $first ? 'featured' : '';
            $first = false;
    ?>
    <div class="pcard <?php echo $featured; ?> reveal" data-cat="<?php echo esc_attr($cat_slug); ?>">
      <div class="pcard-thumb" style="background:linear-gradient(135deg,#1a0e06,#2d1508);">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('medium_large'); else : echo '🎨'; endif; ?>
        <div class="pcard-overlay"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;">Voir le projet ↗</a></div>
      </div>
      <div class="pcard-info">
        <div class="pcard-cat"><?php echo esc_html($cat_name); ?></div>
        <div class="pcard-title"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></div>
        <div class="pcard-tags">
          <?php if ($terms && !is_wp_error($terms)) foreach($terms as $t) : ?>
            <span class="ptag"><?php echo esc_html($t->name); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endwhile; wp_reset_postdata();
    else : ?>
    <div class="pcard featured reveal" data-cat="web">
      <div class="pcard-thumb" style="background:linear-gradient(135deg,#1a0e06,#2d1508);">🛍️<div class="pcard-overlay">Voir le projet ↗</div></div>
      <div class="pcard-info"><div class="pcard-cat">Web · E-commerce</div><div class="pcard-title">Maison Élise</div><div class="pcard-tags"><span class="ptag">WooCommerce</span></div></div>
    </div>
    <?php endif; ?>
  </div>
</section>

<script>
document.querySelectorAll('.f-btn').forEach(b=>{
  b.addEventListener('click',()=>{
    document.querySelectorAll('.f-btn').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');
    const f=b.dataset.f;
    document.querySelectorAll('.pcard').forEach(c=>{
      const show=f==='all'||c.dataset.cat===f;
      c.style.transition='opacity .45s, transform .45s';
      c.style.opacity=show?'1':'0.15';
      c.style.transform=show?'scale(1)':'scale(.96)';
      c.style.pointerEvents=show?'auto':'none';
    });
  });
});
</script>

<!-- LUMIS Portfolio v1.0 -->

<?php get_footer(); ?>

<?php
/* Template Name: Boutique LUMIS */
get_header();
?>

<section id="shop" style="min-height:100vh;padding-top:120px;">
  <div class="shop-top">
    <div>
      <div class="s-tag reveal">Notre collection</div>
      <h2 class="s-title reveal d1">Produits &amp; <em>créations</em></h2>
    </div>
    <div class="shop-filters reveal d1">
      <button class="sf-btn active" data-cat="all">Tous</button>
      <button class="sf-btn" data-cat="print">Print &amp; Édition</button>
      <button class="sf-btn" data-cat="branding">Branding</button>
      <button class="sf-btn" data-cat="digital">Digital</button>
    </div>
  </div>

  <div class="shop-grid" id="shopGrid">
    <!-- Produits de démonstration -->
    <div class="scard reveal" data-cat="print">
      <div class="scard-thumb"><div style="font-size:4rem;">📘</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Print &amp; Édition</div>
        <div class="scard-title">Carnet LUMIS Édition Limitée</div>
        <div class="scard-price">12 500 FCFA</div>
        <div class="scard-excerpt">Carnet de croquis 100% papier recyclé, couverture grainée, 96 pages.</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
    <div class="scard reveal d1" data-cat="branding">
      <div class="scard-thumb"><div style="font-size:4rem;">🎨</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Branding</div>
        <div class="scard-title">Kit Identité Visuelle Pro</div>
        <div class="scard-price">45 000 FCFA</div>
        <div class="scard-excerpt">Logo + charte + 10 templates réseaux sociaux — modifiable sans limite.</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
    <div class="scard reveal d2" data-cat="digital">
      <div class="scard-thumb"><div style="font-size:4rem;">🖥️</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Digital</div>
        <div class="scard-title">Template WordPress — LUMIS Studio</div>
        <div class="scard-price">89 000 FCFA</div>
        <div class="scard-excerpt">Thème prêt à l'emploi avec Elementor, responsive et optimisé SEO.</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
    <div class="scard reveal d3" data-cat="print">
      <div class="scard-thumb"><div style="font-size:4rem;">🖼️</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Print &amp; Édition</div>
        <div class="scard-title">Affiche "Création Sauvage"</div>
        <div class="scard-price">7 500 FCFA</div>
        <div class="scard-excerpt">Sérigraphie 50x70 cm, tirage limité à 50 exemplaires numérotés.</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
    <div class="scard reveal d1" data-cat="branding">
      <div class="scard-thumb"><div style="font-size:4rem;">📦</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Branding</div>
        <div class="scard-title">Pack Packaging Premium</div>
        <div class="scard-price">32 000 FCFA</div>
        <div class="scard-excerpt">Design d'emballage complet (boîte, sac, sticker, papier de soie).</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
    <div class="scard reveal d2" data-cat="digital">
      <div class="scard-thumb"><div style="font-size:4rem;">📱</div><div class="scard-overlay"><a href="#" class="scard-btn">Détails →</a></div></div>
      <div class="scard-info">
        <div class="scard-cat">Digital</div>
        <div class="scard-title">UI Kit — Dashboard Pro</div>
        <div class="scard-price">25 000 FCFA</div>
        <div class="scard-excerpt">180+ composants Figma, dark/light mode, prêt pour dev.</div>
        <a href="#" class="scard-link">Commander →</a>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.sf-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.sf-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const filter=btn.dataset.cat;
    document.querySelectorAll('.scard').forEach(card=>{
      const show=filter==='all'||card.dataset.cat===filter;
      card.style.transition='opacity 0.45s, transform 0.45s';
      card.style.opacity=show?'1':'0.15';
      card.style.transform=show?'scale(1)':'scale(0.96)';
      card.style.pointerEvents=show?'auto':'none';
    });
  });
});
</script>

<!-- LUMIS Boutique v1.0 -->

<?php get_footer(); ?>

<?php get_header(); ?>

<section id="contact" style="min-height:100vh;padding-top:120px;">
  <div>
    <div class="s-tag reveal">Parlons-en</div>
    <h2 class="s-title reveal d1">Un projet<br>en <em>tête ?</em></h2>
    <div class="c-info-items">
      <div class="c-info-item reveal d1"><div class="c-icon">📧</div><div><div class="c-info-lbl">Email</div><div class="c-info-val">hello@lumis.cm</div></div></div>
      <div class="c-info-item reveal d2"><div class="c-icon">📞</div><div><div class="c-info-lbl">Téléphone</div><div class="c-info-val">+237 6XX XX XX XX</div></div></div>
      <div class="c-info-item reveal d3"><div class="c-icon">📍</div><div><div class="c-info-lbl">Localisation</div><div class="c-info-val">Yaoundé, Cameroun</div></div></div>
    </div>
    <div class="avail-badge reveal"><div class="avail-dot"></div>Disponible pour nouveaux projets</div>
  </div>
  <div class="form-box reveal">
    <div class="f-title">Envoyer un message</div>
    <?php if (function_exists('wpcf7')) : ?>
      <?php echo do_shortcode('[contact-form-7 id="votre-id" title="Contact LUMIS"]'); ?>
    <?php else : ?>
    <div class="fg-row fg">
      <div><label>Prénom</label><input type="text" placeholder="Jean" id="fp"></div>
      <div><label>Nom</label><input type="text" placeholder="Dupont" id="fn"></div>
    </div>
    <div class="fg"><label>Email</label><input type="email" placeholder="jean@exemple.com" id="fe"></div>
    <div class="fg">
      <label>Type de projet</label>
      <select id="ft">
        <option value="">— Sélectionner —</option>
        <option>Site vitrine</option>
        <option>E-commerce WooCommerce</option>
        <option>Identité visuelle</option>
        <option>UX/UI Design</option>
        <option>SEO &amp; Performance</option>
        <option>Autre</option>
      </select>
    </div>
    <div class="fg"><label>Message</label><textarea placeholder="Décrivez votre projet..." id="fm"></textarea></div>
    <button class="f-submit" id="fsub">Envoyer le message ↗</button>
    <p class="f-note">Réponse garantie sous 24h · Vos données restent confidentielles</p>
    <?php endif; ?>
  </div>
</section>

<script>
const fsubBtn=document.getElementById('fsub');
if(fsubBtn){fsubBtn.addEventListener('click',()=>{
  const fp=document.getElementById('fp').value.trim();
  const fe=document.getElementById('fe').value.trim();
  const fm=document.getElementById('fm').value.trim();
  if(!fp||!fe||!fm){fsubBtn.style.background='var(--red)';fsubBtn.textContent='⚠ Veuillez remplir les champs requis';setTimeout(()=>{fsubBtn.style.background='';fsubBtn.textContent='Envoyer le message ↗';},2500);return;}
  fsubBtn.textContent='Envoi en cours...';fsubBtn.style.opacity='.7';
  setTimeout(()=>{fsubBtn.textContent='Envoyer le message ↗';fsubBtn.style.opacity='1';['fp','fn','fe','ft','fm'].forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});const t=document.getElementById('toast');if(t){t.classList.add('show');setTimeout(()=>t.classList.remove('show'),4000);}},1400);
});}
</script>

<!-- LUMIS Contact v1.0 -->

<?php get_footer(); ?>

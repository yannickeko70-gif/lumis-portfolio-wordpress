<footer>
  <div class="f-logo">LU<span>M</span>IS</div>
  <div class="f-copy">© <?php echo date('Y'); ?> LUMIS Studio · Tous droits réservés</div>
  <div class="f-links">
    <?php
    wp_nav_menu([
        'menu'       => 'Menu Principal',
        'container'  => false,
        'items_wrap' => '%3$s',
        'walker'     => new LUMIS_Footer_Walker(),
    ]);
    ?>
  </div>
</footer>

<?php
class LUMIS_Footer_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
    }
}
?>

<script>
/* LOADER */
const bar=document.getElementById('loader-bar'),pct=document.getElementById('loader-pct'),loader=document.getElementById('loader');
let p=0;
const iv=setInterval(()=>{p+=Math.random()*12;if(p>=100){p=100;clearInterval(iv);setTimeout(()=>loader.classList.add('done'),300);}bar.style.width=p+'%';pct.textContent=Math.floor(p)+'%';},80);

/* CURSOR */
const cdot=document.getElementById('cdot'),cring=document.getElementById('cring');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;});
(function anim(){cdot.style.left=mx+'px';cdot.style.top=my+'px';rx+=(mx-rx)*.1;ry+=(my-ry)*.1;cring.style.left=rx+'px';cring.style.top=ry+'px';requestAnimationFrame(anim);})();
document.querySelectorAll('a,button,.pcard,.svc-item,.aval,.c-info-item,.metric-box,.scard').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cdot.classList.add('big');cring.classList.add('big');});
  el.addEventListener('mouseleave',()=>{cdot.classList.remove('big');cring.classList.remove('big');});
});

/* NAV SCROLL */
window.addEventListener('scroll',()=>{
  document.getElementById('nav').classList.toggle('scrolled',scrollY>60);
});

/* HAMBURGER */
document.getElementById('hbg').addEventListener('click',()=>{
  document.getElementById('navlinks').classList.toggle('open');
});
document.querySelectorAll('#navlinks a').forEach(a=>a.addEventListener('click',()=>{
  document.getElementById('navlinks').classList.remove('open');
}));

/* SCROLL REVEAL */
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('in');});
},{threshold:0.1});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
</script>

<?php wp_footer(); ?>
</body>
</html>
<!-- LUMIS Footer v1.0 -->

<?php
/**
 * Single Product Page — Barn Dog Theme
 * Overrides: woocommerce/single-product.php
 *
 * Changes vs default:
 *  - Custom gallery: click-to-zoom lightbox (no magnifier icon)
 *  - Thumbnail strip: no numbers, carousel arrows, max 4 visible
 *  - Size label font matches dropdown size
 *  - Horizontal accessible tabs for Description / Additional Info / Reviews
 *  - Related products removed (duplicate was showing via hook + template)
 */
defined( 'ABSPATH' ) || exit;

// Remove WC's related products hook — we are not showing them (avoids duplicate)
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
// Disable WC zoom/flexslider (replaced by custom gallery)
add_filter( 'woocommerce_single_product_zoom_enabled', '__return_false' );

get_header();
while ( have_posts() ) : the_post();
global $product;
$main_image_id = $product->get_image_id();
$gallery_ids   = $product->get_gallery_image_ids();
$all_ids       = array_unique( array_filter( array_merge( $main_image_id ? [ $main_image_id ] : [], $gallery_ids ) ) );
?>

<!-- Shop Page Hero -->
<div class="shop-header-bar">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
             <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>">Shop</a>
            <span aria-hidden="true">›</span>
            <span><?php the_title(); ?></span>
        </nav>
        <h1 style="color:#fff;font-size:clamp(2rem,4vw,3rem);margin-bottom:8px;"><?php woocommerce_page_title(); ?></h1>
        <p style="color:rgba(255,255,255,0.65);">Lifetime Mini Pole Barn Dog Houses — Built to last a lifetime.</p>
    </div>
</div>

<!-- ── Main layout ────────────────────────── -->
<div class="single-product-wrap">
 <div class="container">
  <div class="product-layout">

   <!-- ── Gallery column ─────────────────── -->
   <div class="bd-gallery" id="bd-gallery">

    <!-- Primary image -->
    <div class="bd-gallery__main" id="bd-gallery-main" tabindex="0" role="button"
         aria-label="Click to zoom image">
     <?php if ( $main_image_id ) :
       $src  = wp_get_attachment_image_url( $main_image_id, 'woocommerce_single' );
       $full = wp_get_attachment_image_url( $main_image_id, 'full' );
       $alt  = get_post_meta( $main_image_id, '_wp_attachment_image_alt', true ) ?: get_the_title();
     ?>
      <img id="bd-main-img"
           class="bd-gallery__main-img"
           src="<?php echo esc_url($src); ?>"
           data-full="<?php echo esc_url($full); ?>"
           alt="<?php echo esc_attr($alt); ?>"
           loading="eager">
      <div class="bd-gallery__zoom-hint" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
        </svg>
        Zoom
      </div>
     <?php else : ?>
      <div class="bd-gallery__placeholder">
        <svg width="72" height="72" viewBox="0 0 44 44" fill="none" opacity="0.25">
          <path d="M4 24L22 8L40 24V42H30V32H14V42H4V24Z" fill="#7A5C3A"/>
          <path d="M14 8H30V18L22 8L14 18V8Z" fill="#C8922A"/>
        </svg>
      </div>
     <?php endif; ?>
    </div>

    <!-- Thumbnail carousel -->
    <?php if ( count($all_ids) > 1 ) : ?>
    <div class="bd-thumbs" id="bd-thumbs">
      <button class="bd-thumbs__arrow bd-thumbs__arrow--prev" id="bd-thumb-prev" aria-label="Previous thumbnails">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <div class="bd-thumbs__viewport">
        <div class="bd-thumbs__track" id="bd-thumbs-track">
         <?php foreach ( $all_ids as $i => $img_id ) :
           $tsrc  = wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' );
           $fsrc  = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
           $zsrc  = wp_get_attachment_image_url( $img_id, 'full' );
           $talt  = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: '';
         ?>
          <button class="bd-thumbs__item <?php echo $i === 0 ? 'is-active' : ''; ?>"
                  data-full="<?php echo esc_url($fsrc); ?>"
                  data-zoom="<?php echo esc_url($zsrc); ?>"
                  data-alt="<?php echo esc_attr($talt); ?>"
                  aria-label="<?php echo esc_attr('Image '.($i+1)); ?>"
                  aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>">
            <img src="<?php echo esc_url($tsrc); ?>" alt="" aria-hidden="true" loading="lazy">
          </button>
         <?php endforeach; ?>
        </div>
      </div>
      <button class="bd-thumbs__arrow bd-thumbs__arrow--next" id="bd-thumb-next" aria-label="Next thumbnails">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    </div>
    <?php endif; ?>

   </div><!-- .bd-gallery -->


   <!-- ── Summary column ─────────────────── -->
   <div class="product-summary" id="bd-product-summary">

    <?php
    // Print WooCommerce notices here (add-to-cart confirmation, errors, etc.)
    wc_print_notices();

    // Flag on so the price filter shows the full range here (not "Starting at:")
    $GLOBALS['bd_in_product_summary'] = true;
    
    // Hook to wrap buttons together
    add_action( 'woocommerce_after_single_product_summary', function() {
      echo '<div class="button-row-wrapper">';
    }, 9 );
    
    do_action( 'woocommerce_single_product_summary' );
    
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
    
    $GLOBALS['bd_in_product_summary'] = false;
    ?>

    <div class="button-row-wrapper">
    <!-- Buy Now button — submits the add-to-cart form then redirects to checkout -->
    <div class="bd-buy-now-wrap">
      <button type="button" class="btn bd-buy-now-btn" id="bd-buy-now" aria-label="Buy now — go directly to checkout">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
        Buy Now
      </button>
    </div>
    </div>

    <!-- Badges -->
    <?php $warranty = get_post_meta( get_the_ID(), '_barn_dog_warranty', true ) ?: 'Lifetime Warranty Included'; ?>
    <div class="warranty-badge">
      <div class="badge-icon" aria-hidden="true">🛡️</div>
      <div class="badge-text">
        <strong><?php echo esc_html($warranty); ?></strong>
        <span>This Barn Dog house is built to last a lifetime — guaranteed.</span>
      </div>
    </div>
    <div class="warranty-badge" style="margin-top:12px;">
      <div class="badge-icon" aria-hidden="true">🚚</div>
      <div class="badge-text">
        <strong>Ships Assembled to Your Door</strong>
        <span>Get a custom shipping quote by emailing us at
          <a href="mailto:support@thebarndog.org">support@thebarndog.org</a>.</span>
      </div>
    </div>

   </div><!-- .product-summary -->

  </div><!-- .product-layout -->


  <!-- ── Horizontal Tabs ──────────────────── -->
  <div class="bd-tabs" id="bd-tabs">
    <div class="bd-tabs__nav" role="tablist" aria-label="Product details">
      <button class="bd-tabs__btn is-active" role="tab" aria-selected="true"
              aria-controls="bd-tab-desc" id="btn-desc" tabindex="0">Description</button>
      <button class="bd-tabs__btn" role="tab" aria-selected="false"
              aria-controls="bd-tab-attr" id="btn-attr" tabindex="-1">Additional Info</button>
      <button class="bd-tabs__btn" role="tab" aria-selected="false"
              aria-controls="bd-tab-rev"  id="btn-rev"  tabindex="-1">
        Reviews
        <?php $rc = $product->get_review_count(); if ($rc) echo '<span class="bd-tabs__count">'.esc_html($rc).'</span>'; ?>
      </button>
    </div>

    <div class="bd-tabs__panel is-active" id="bd-tab-desc" role="tabpanel" aria-labelledby="btn-desc" tabindex="0">
      <?php
        $desc = $product->get_description();
        echo $desc ? wp_kses_post( apply_filters('the_content',$desc) )
                   : '<p style="color:var(--bd-steel);font-style:italic;">No description available.</p>';
      ?>
    </div>

    <div class="bd-tabs__panel" id="bd-tab-attr" role="tabpanel" aria-labelledby="btn-attr" tabindex="0" hidden>
      <?php
        $attrs = $product->get_attributes();
        $rows  = [];
        foreach ( $attrs as $attr ) {
          if ( ! $attr->get_visible() ) continue;
          $label = wc_attribute_label( $attr->get_name() );
          if ( $attr->is_taxonomy() ) {
            $vals = wc_get_product_terms( $product->get_id(), $attr->get_name(), ['fields'=>'names'] );
            $val  = implode(', ', $vals);
          } else {
            $val = implode(', ', $attr->get_options());
          }
          $rows[] = ['label'=>$label,'val'=>$val];
        }
        if ( $rows ) {
          echo '<table class="bd-attr-table"><tbody>';
          foreach ($rows as $r) {
            echo '<tr><th>'.esc_html($r['label']).'</th><td>'.wp_kses_post($r['val']).'</td></tr>';
          }
          echo '</tbody></table>';
        } else {
          echo '<p style="color:var(--bd-steel);font-style:italic;">No additional information available.</p>';
        }
      ?>
    </div>

    <div class="bd-tabs__panel" id="bd-tab-rev" role="tabpanel" aria-labelledby="btn-rev" tabindex="0" hidden>
      <?php comments_open() ? comments_template() : print('<p style="color:var(--bd-steel);font-style:italic;">Reviews are closed for this product.</p>'); ?>
    </div>
  </div><!-- .bd-tabs -->

  <!-- ── Related Products ─────────────────── -->
  <?php
  $related_ids = wc_get_related_products( $product->get_id(), 4 );
  if ( $related_ids ) :
    $related_args = [
      'post_type'      => 'product',
      'post__in'       => $related_ids,
      'posts_per_page' => 4,
      'orderby'        => 'rand',
    ];
    $related_query = new WP_Query( $related_args );
  ?>
  <div class="bd-related">
    <div class="section-header" style="text-align:left;margin-bottom:28px;">
      <span class="section-eyebrow">Also Available</span>
      <h2 class="section-title" style="font-size:clamp(1.4rem,2.5vw,2rem);">You Might Also Like</h2>
      <div class="section-line" style="margin:0 0 0;"></div>
    </div>
    <ul class="products">
      <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
        <?php wc_get_template_part( 'content', 'product' ); ?>
      <?php endwhile; wp_reset_postdata(); ?>
    </ul>
  </div>
  <?php endif; ?>

  <div class="text-center" style="margin-top:48px;">
      <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary">
          View All Products
      </a>
  </div>

 </div><!-- .container -->
</div><!-- .single-product-wrap -->


<!-- ── Lightbox ──────────────────────────── -->
<div class="bd-lightbox" id="bd-lightbox" role="dialog" aria-modal="true" aria-label="Zoomed image" hidden>
  <button class="bd-lightbox__close" id="bd-lightbox-close" aria-label="Close zoom">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
    </svg>
  </button>
  <div class="bd-lightbox__backdrop" id="bd-lightbox-back"></div>
  <div class="bd-lightbox__inner">
    <img id="bd-lightbox-img" src="" alt="" class="bd-lightbox__img">
  </div>
</div>


<script>
(function(){
'use strict';

/* ── Thumbnail carousel ──────────────────── */
var track    = document.getElementById('bd-thumbs-track');
var mainImg  = document.getElementById('bd-main-img');
var btnPrev  = document.getElementById('bd-thumb-prev');
var btnNext  = document.getElementById('bd-thumb-next');
var thumbs   = track ? Array.from(track.querySelectorAll('.bd-thumbs__item')) : [];
var offset   = 0;
var VISIBLE  = 4;

function itemWidth() {
  if (!track || !thumbs[0]) return 0;
  var r = thumbs[0].getBoundingClientRect();
  return r.width + 8; // 8px gap
}

function renderCarousel() {
  if (!track) return;
  track.style.transform = 'translateX(-' + (offset * itemWidth()) + 'px)';
  var max = Math.max(0, thumbs.length - VISIBLE);
  if (btnPrev) btnPrev.disabled = offset <= 0;
  if (btnNext) btnNext.disabled = offset >= max;
}

function selectThumb(btn) {
  thumbs.forEach(function(b){ b.classList.remove('is-active'); b.setAttribute('aria-pressed','false'); });
  btn.classList.add('is-active');
  btn.setAttribute('aria-pressed','true');
  if (mainImg) {
    mainImg.src            = btn.getAttribute('data-full');
    mainImg.dataset.full   = btn.getAttribute('data-zoom');
    mainImg.alt            = btn.getAttribute('data-alt') || '';
  }
}

thumbs.forEach(function(btn){ btn.addEventListener('click', function(){ selectThumb(btn); }); });

if (btnPrev) btnPrev.addEventListener('click', function(){ if (offset>0){offset--;renderCarousel();} });
if (btnNext) btnNext.addEventListener('click', function(){ var max=Math.max(0,thumbs.length-VISIBLE); if(offset<max){offset++;renderCarousel();} });

window.addEventListener('resize', renderCarousel);
setTimeout(renderCarousel, 120);


/* ── Lightbox ────────────────────────────── */
var lightbox = document.getElementById('bd-lightbox');
var lbImg    = document.getElementById('bd-lightbox-img');
var lbClose  = document.getElementById('bd-lightbox-close');
var lbBack   = document.getElementById('bd-lightbox-back');
var gallMain = document.getElementById('bd-gallery-main');

function openLB(src, alt) {
  if (!lightbox||!lbImg) return;
  lbImg.src = src; lbImg.alt = alt||'';
  lightbox.removeAttribute('hidden');
  document.body.style.overflow='hidden';
  if(lbClose) lbClose.focus();
}
function closeLB() {
  if(!lightbox) return;
  lightbox.setAttribute('hidden','');
  document.body.style.overflow='';
}

if (gallMain) {
  gallMain.addEventListener('click', function(){
    if(!mainImg) return;
    openLB(mainImg.dataset.full||mainImg.src, mainImg.alt);
  });
  gallMain.addEventListener('keydown', function(e){
    if(e.key==='Enter'||e.key===' '){ e.preventDefault(); gallMain.click(); }
  });
}

if(lbClose) lbClose.addEventListener('click', closeLB);
if(lbBack)  lbBack.addEventListener('click', closeLB);
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeLB(); });


/* ── Tabs ────────────────────────────────── */
var tabBtns   = Array.from(document.querySelectorAll('.bd-tabs__btn'));
var tabPanels = Array.from(document.querySelectorAll('.bd-tabs__panel'));

function activateTab(btn) {
  var target = btn.getAttribute('aria-controls');
  tabBtns.forEach(function(b){
    var on = b===btn;
    b.classList.toggle('is-active',on);
    b.setAttribute('aria-selected',String(on));
    b.setAttribute('tabindex',on?'0':'-1');
  });
  tabPanels.forEach(function(p){
    var on = p.id===target;
    p.classList.toggle('is-active',on);
    on ? p.removeAttribute('hidden') : p.setAttribute('hidden','');
  });
}

tabBtns.forEach(function(btn,i){
  btn.addEventListener('click', function(){ activateTab(btn); });
  btn.addEventListener('keydown', function(e){
    if(e.key==='ArrowRight'){ e.preventDefault(); var n=tabBtns[(i+1)%tabBtns.length]; activateTab(n); n.focus(); }
    if(e.key==='ArrowLeft'){  e.preventDefault(); var n=tabBtns[(i-1+tabBtns.length)%tabBtns.length]; activateTab(n); n.focus(); }
  });
});

if(window.location.hash==='#reviews'){
  var rb=document.getElementById('btn-rev'); if(rb) activateTab(rb);
}

/* ── Buy Now ─────────────────────────────── */
var buyNowBtn = document.getElementById('bd-buy-now');
if (buyNowBtn) {
  buyNowBtn.addEventListener('click', function() {
    // Find the add-to-cart form on the page
    var form = document.querySelector('form.cart');
    if (!form) return;

    // If a variation product, make sure a variation is selected
    var variationInput = form.querySelector('input[name="variation_id"]');
    if (variationInput && (!variationInput.value || variationInput.value === '0')) {
      // Highlight the size selector if nothing chosen
      var sel = form.querySelector('.variations select');
      if (sel) {
        sel.style.borderColor = '#8B2020';
        sel.focus();
        sel.style.boxShadow = '0 0 0 3px rgba(139,32,32,0.2)';
        setTimeout(function(){ sel.style.borderColor=''; sel.style.boxShadow=''; }, 2500);
      }
      return;
    }

    // Set a hidden redirect field so WC sends to checkout after adding
    var redirect = form.querySelector('input[name="_wp_http_referer"]');
    // Use WC's built-in mechanism: set the add-to-cart redirect via hidden field
    var rField = document.createElement('input');
    rField.type  = 'hidden';
    rField.name  = '_redirect';
    rField.value = (typeof barnDogData !== 'undefined' && barnDogData.checkout_url)
                    ? barnDogData.checkout_url
                    : window.location.origin + '/checkout/';
    form.appendChild(rField);

    // Submit the form
    var submitBtn = form.querySelector('[type="submit"]');
    if (submitBtn) {
      submitBtn.click();
    } else {
      form.submit();
    }
  });
}

})();
</script>

<?php endwhile; get_footer(); ?>
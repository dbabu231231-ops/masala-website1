<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>VAIRAM MASALA</title>
  <!-- This HTML is a STRUCTURE GUIDE for building pages in Elementor.
       Create sections/columns/widgets in Elementor matching this layout. -->
  <style>
    :root{
      --primary:#8B0000; --gold:#E6AA37; --bg:#FFF9F0; --text:#2B2B2B;
    }
    body{margin:0;font-family:Poppins, Arial, sans-serif;color:var(--text);background:var(--bg)}
    .section{padding:72px 24px}
    .container{max-width:1200px;margin:0 auto}
    .btn{display:inline-block;padding:14px 22px;border-radius:6px;background:var(--primary);color:#fff;text-decoration:none}
    .btn.alt{background:var(--gold);color:#1c1c1c}
    .grid{display:grid;gap:24px}
    .grid-2{grid-template-columns:repeat(2,1fr)}
    .grid-3{grid-template-columns:repeat(3,1fr)}
    .grid-4{grid-template-columns:repeat(4,1fr)}
    .card{background:#fff;border-radius:14px;padding:24px;box-shadow:0 10px 30px rgba(0,0,0,.08)}
    .center{text-align:center}
    .hero{min-height:80vh;display:flex;align-items:center;background:linear-gradient(180deg,rgba(0,0,0,.55),rgba(0,0,0,.35)),url('https://images.unsplash.com/photo-1604908177225-6c9c52a4a3c4?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;color:#fff}
    .muted{opacity:.85}
  </style>
</head>
<body>

<!-- ================= HOME PAGE ================= -->

<!-- HERO SECTION -->
<section class="hero section">
  <div class="container">
    <h1>Pure. Fresh. Authentic.<br/>VAIRAM MASALA</h1>
    <p class="muted">Traditional stone-ground spices crafted for real Indian flavour.</p>
    <a class="btn" href="#products">Explore Products</a>
    <a class="btn alt" href="contact.html">Contact Us</a>
  </div>
</section>

<!-- HIGHLIGHTS -->
<section class="section">
  <div class="container grid grid-3">
    <div class="card center">100% Pure Ingredients</div>
    <div class="card center">Traditional Stone Grinding</div>
    <div class="card center">Fresh Daily Production</div>
  </div>
</section>

<!-- ABOUT PREVIEW -->
<section class="section">
  <div class="container grid grid-2">
    <div>
      <h2>About Vairam Masala</h2>
      <p>We follow age-old methods of spice selection, sun drying, and grinding to preserve aroma and colour.</p>
      <a class="btn" href="about.html">Read More</a>
    </div>
    <div class="card"><img src="https://images.unsplash.com/photo-1615485925600-97237c4fc1ec?auto=format&fit=crop&w=900&q=80" alt="Vairam Masala Spices" style="width:100%;border-radius:14px;" /></div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section id="products" class="section">
  <div class="container">
    <h2 class="center">Featured Products</h2>
    <div class="grid grid-4">
      <div class="card"><img src="https://images.unsplash.com/photo-1615484477778-ca3b77940c25?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:10px" /><h3>Turmeric Powder</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:10px" /><h3>Chilli Powder</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1627308595186-e6b28f96f0e3?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:10px" /><h3>Coriander Powder</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1631515243349-e0cb75fb8d3a?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:10px" /><h3>Sambar Powder</h3></div>
    </div>
  </div>
</section>

<!-- COUNTERS -->
<section class="section">
  <div class="container grid grid-3 center">
    <div class="card">10+ Years Experience</div>
    <div class="card">1000+ Happy Customers</div>
    <div class="card">25+ Masala Varieties</div>
  </div>
</section>

<!-- ================= ABOUT PAGE ================= -->
<section class="section">
  <div class="container">
    <h1>Our Journey in Delivering Pure Flavours</h1>
    <p>Started with a small mill and a big dream — uncompromised purity.</p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-4">
    <div class="card">Farm Fresh</div>
    <div class="card">No Preservatives</div>
    <div class="card">Hygienic Processing</div>
    <div class="card">Consistent Quality</div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-5">
    <div class="card">Handpick</div>
    <div class="card">Clean</div>
    <div class="card">Sun Dry</div>
    <div class="card">Grind</div>
    <div class="card">Pack</div>
  </div>
</section>

<!-- ================= PRODUCTS PAGE ================= -->
<section class="section">
  <div class="container">
    <h1>Our Premium Masala Range</h1>
    <div class="grid grid-4">
      <div class="card">Product Card</div>
      <div class="card">Product Card</div>
      <div class="card">Product Card</div>
      <div class="card">Product Card</div>
    </div>
  </div>
</section>

<!-- ================= GALLERY PAGE ================= -->
<section class="section">
  <div class="container">
    <h1>Inside Vairam Masala</h1>
    <div class="grid grid-4">
      <div class="card"><img src="https://images.unsplash.com/photo-1604908554026-2e4f5f7d98ae?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:12px" /></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1604908554026-2e4f5f7d98ae?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:12px" /></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1604908554026-2e4f5f7d98ae?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:12px" /></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1604908554026-2e4f5f7d98ae?auto=format&fit=crop&w=600&q=80" style="width:100%;border-radius:12px" /></div>
    </div>
  </div>
</section>

<!-- ================= CONTACT PAGE ================= -->
<section class="section">
  <div class="container grid grid-2">
    <div class="card">GOOGLE MAP</div>
    <div class="card">
      <h2>Contact Us</h2>
      <form>
        <input placeholder="Name"/><br/><br/>
        <input placeholder="Phone"/><br/><br/>
        <input placeholder="Email"/><br/><br/>
        <textarea placeholder="Message"></textarea><br/><br/>
        <button class="btn">Send</button>
      </form>
    </div>
  </div>
</section>

</body>
</html>

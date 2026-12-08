@extends('layouts.nav')

@section('content')

<!--<div class="banner-header" data-overlay-dark="4" style="background:url(<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>);" data-background="<?= (isset($contant->banner))?asset("contant_images/$contant->banner"):asset('images/inner_banner.jpg') ?>"  >-->

<!--<div class="container">-->

<!--<div class="row">-->

<!--<div class="col-md-12 text-left caption">-->

<!--<h5>The Woods </h5>-->

<!--<h1>New Arrival</h1>-->

<!--</div>-->

<!--</div>-->

<!--</div>-->

<!--</div>		 -->

<!--<div class="bread">-->
<!--<div class="container">-->
<!--<ul>-->
<!--<li><a href="{{route('index')}}"><i class="fa fa-home"></i></a></li> /-->
<!--<li class="active">Order With Uthsavi</li></ul>-->
<!--</div>-->
<!--</div>-->


<header class="hero">
  <div class="container">
    <p class="eyebrow mb-3">Order With Uthsavi &middot; Jaipur, India</p>
    <h1 class="font-display">From your first idea to your doorstep - <em>every step, in the open.</em></h1>
    <p class="lead mt-3 mb-4">No showroom guesswork, no vague timelines. Just a design specialist, a 50/50 payment you can trust, and a piece of solid wood furniture built to outlast the trend it started in.</p>
    <div class="d-flex flex-wrap" style="gap:1rem;">
      <a href="#process" class="btn btn-red">See How Ordering Works</a>
      <a href="tel:+919910971463" class="btn btn-outline-brass">Talk to a Design Specialist</a>
    </div>

    <div class="row hero-strip">
      <div class="col-6 col-md-3 item mb-3 mb-md-0"><strong>4&ndash;6 wks</strong>Handcrafted, not rushed</div>
      <div class="col-6 col-md-3 item mb-3 mb-md-0"><strong>50% / 50%</strong>Advance &amp; delivery split</div>
      <div class="col-6 col-md-3 item"><strong>100%</strong>Solid wood, no shortcuts</div>
      <div class="col-6 col-md-3 item"><strong>Pan-India</strong>Secure, tracked shipping</div>
    </div>
  </div>
</header>

<!-- ============================= WHY STRIP ============================= -->
<section class="why-strip">
  <div class="container">
    <div class="row">
      <div class="col-md-4 why-item mb-4 mb-md-0">
        <svg class="why-icon" viewBox="0 0 48 48" fill="none" stroke="#8a2f2a" stroke-width="1.6"><path d="M8 40 L28 20 M28 20 L24 16 L34 6 L42 14 L32 24 L28 20"/><circle cx="10" cy="38" r="3"/></svg>
        <h3>Design Freedom</h3>
        <p>Bring a sketch, a photo, or just a vague feeling - our team turns it into a piece that's exactly yours, down to the wood type and finish.</p>
      </div>
      <div class="col-md-4 why-item mb-4 mb-md-0">
        <svg class="why-icon" viewBox="0 0 48 48" fill="none" stroke="#a07a3d" stroke-width="1.6"><rect x="8" y="8" width="32" height="32" rx="2"/><path d="M8 20h32M20 8v32"/></svg>
        <h3>Every Stage, Visible</h3>
        <p>Original drawings, cut-wood photos, joinery progress - you see your piece being born, not just a delivery date on a screen.</p>
      </div>
      <div class="col-md-4 why-item">
        <svg class="why-icon" viewBox="0 0 48 48" fill="none" stroke="#3c5240" stroke-width="1.6"><path d="M6 30h20l-4-14H10z"/><circle cx="14" cy="36" r="3"/><circle cx="30" cy="36" r="3"/><path d="M26 30h8l6-8h-8z"/></svg>
        <h3>We Don't Ship Until You Love It</h3>
        <p>Final approval sits with you. If something's not right, we fix it before it ever leaves the Jaipur workshop.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================= PROCESS ============================= -->
<section class="process" id="process">
  <div class="container">
    <p class="eyebrow mb-2">The Process</p>
    <div class="process-head">
      <h2 class="font-display">Six steps between your idea and the piece in your living room.</h2>
    </div>

    <div class="timeline mt-4">

      <div class="step">
        <div class="step-num">01</div>
        <div class="step-body">
          <h3>Tell Us Your Vision</h3>
          <p>Browse the collection or start from scratch. Add your chosen piece to the cart with every dimension, wood preference and finish note you can think of - this is where it starts becoming yours.</p>
          <a class="step-link" href="https://www.uthsavi.com/products">Browse the Collection &rarr;</a>
        </div>
      </div>

      <div class="step">
        <div class="step-num">02</div>
        <div class="step-body">
          <h3>Speak With a Design Specialist</h3>
          <p>Our team calls you personally to walk through the brief, suggest refinements, and confirm what's genuinely possible in solid wood - no surprises once cutting begins.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-num">03</div>
        <div class="step-body">
          <h3>Get It In Writing</h3>
          <p>A confirmation email locks in your sketch, wood type, finish, dimensions, price and timeline - before a single plank is touched.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-num">04</div>
        <div class="step-body">
          <h3>Secure Your Bench Time with 50%</h3>
          <p>A 50% advance reserves your artisan's time on the workshop floor. The remaining half is due only once you've seen and approved the finished piece.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-num">05</div>
        <div class="step-body">
          <h3>Watch It Take Shape</h3>
          <p>Over roughly six weeks, we send real progress - cut wood, joinery, first coat of finish - so you're never left guessing where your piece is.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-num">06</div>
        <div class="step-body">
          <h3>Approve, Pay, Receive</h3>
          <p>Give the final go-ahead, settle the balance, and we ship it to your door by the safest route available - sometimes hand-carried in by our own team.</p>
          <a class="step-link" href="tel:+919910971463">Start Step One Today &rarr;</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================= PAYMENT / TRUST ============================= -->
<section class="trust-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <p class="eyebrow mb-2">Payment, Without the Fine Print</p>
        <h2 class="font-display">Two payments. Zero surprises.</h2>
        <p class="mt-3" style="max-width:520px;color:#5c5044;">Half to begin, half once you're happy - that's the entire structure. No hidden add-ons for "premium" wood you already asked for, no final invoice that doesn't match the quote.</p>

        <div class="pay-bar">
          <div class="half advance">50% Advance</div>
          <div class="half balance">50% On Approval</div>
        </div>

        <div class="pledge-chip">
          <svg viewBox="0 0 24 24" fill="none" stroke="#241b14" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
          We hold delivery until you sign off - not before.
        </div>
      </div>
      <div class="col-lg-5 text-center mt-5 mt-lg-0">
        <div class="seal">
          <div class="font-display">6&nbsp;Weeks</div>
          <small>Avg. Crafting Time</small>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================= FAQ ============================= -->
<section class="faq-section">
  <div class="container">
    <p class="eyebrow mb-2">Before You Order</p>
    <h2 class="font-display mb-4">Questions people ask us before their first piece.</h2>

    <div id="faqAccordion">

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f1" aria-expanded="true"><span>How long does it take to make a custom piece?</span><span class="plus">+</span></div>
        <div id="f1" class="collapse show" data-parent="#faqAccordion"><p class="faq-a">Most bespoke pieces take four to six weeks from confirmed design to dispatch, depending on complexity, wood and finish.</p></div>
      </div>

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f2" aria-expanded="false"><span>How much do I pay upfront?</span><span class="plus">+</span></div>
        <div id="f2" class="collapse" data-parent="#faqAccordion"><p class="faq-a">A 50% advance confirms your order and reserves workshop time. The remaining 50% is due only after you've approved the finished piece.</p></div>
      </div>

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f3" aria-expanded="false"><span>Can I request changes after ordering?</span><span class="plus">+</span></div>
        <div id="f3" class="collapse" data-parent="#faqAccordion"><p class="faq-a">Yes - your design specialist reviews every detail with you before production begins, which is exactly when refinements are easiest to make.</p></div>
      </div>

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f4" aria-expanded="false"><span>Do you deliver across India?</span><span class="plus">+</span></div>
        <div id="f4" class="collapse" data-parent="#faqAccordion"><p class="faq-a">Yes, we ship securely pan-India, using the most reliable method for each piece - including personal hand-delivery when the piece calls for it.</p></div>
      </div>

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f5" aria-expanded="false"><span>What if I'm not satisfied with the final piece?</span><span class="plus">+</span></div>
        <div id="f5" class="collapse" data-parent="#faqAccordion"><p class="faq-a">We don't ship until you are. Every stage is shared for your approval, and adjustments happen before your piece ever leaves the workshop.</p></div>
      </div>

      <div class="card-faq">
        <div class="faq-q" data-toggle="collapse" data-target="#f6" aria-expanded="false"><span>Can I visit the Jaipur workshop?</span><span class="plus">+</span></div>
        <div id="f6" class="collapse" data-parent="#faqAccordion"><p class="faq-a">Absolutely - visit us by appointment and watch your piece being handcrafted in person.</p></div>
      </div>

    </div>
  </div>
</section>

<!-- ============================= FINAL CTA ============================= -->
<section class="final-cta">
  <div class="container">
    <p class="eyebrow mb-2" style="color:#c9a35f;">Ready When You Are</p>
    <h2 class="font-display">Your artisan's bench is open in Jaipur.</h2>
    <p>Every day you wait is a day added to your six weeks. Tell us what you're imagining - we'll tell you exactly what it takes to build it.</p>
    <div class="d-flex flex-wrap justify-content-center" style="gap:1rem;">
      <a href="tel:+919910971463" class="btn btn-red">Call +91-9910971463</a>
      <a href="https://wa.me/919910971463" class="btn btn-outline-brass">Message on WhatsApp</a>
      <a href="mailto:uthsavifurniture@gmail.com" class="btn btn-outline-brass">Email uthsavifurniture@gmail.com</a>
    </div>
  </div>
</section>


<div class="inner">
<div class="container">
 @include('frontend.includes.commonform')
</div>
</div> 

 @endsection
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


<header class="hero" id="top">
  <div class="container">
    <div class="hero-grid row">
      <div class="stack col-lg-7 u1">
        <div class="eyebrow mb-3 on-dark">Inside the workshop · Jaipur, Rajasthan</div>
        <h1>Every piece we export leaves <em>this floor.</em></h1>
        <p class="lead mt-3">No trading office, no sourcing agent, no warehouse of finished stock bought from a market. Uthsavi cuts, joints, carves, finishes and packs in its own Jaipur workshop, with artisan partners whose families have worked this craft for generations. This page shows you exactly how, because an importer should not have to take that on faith.</p>
        <div class="btns">
          <a class="btn btn-red" href="https://www.uthsavi.com/wholesale-export#catalogue"><i class="fa fa-file"></i> Request Export Catalogue</a>
          <a class="btn btn-outline-brass" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> WhatsApp the Export Desk</a>
        </div>
      </div>
      <dl class="facts col-lg-5">
        <div class="fact"><dt>Location</dt><dd>Jaipur, Rajasthan, India’s hardwood furniture belt</dd></div>
        <div class="fact"><dt>Owned by</dt><dd>Ms Sonika Singh, founder</dd></div>
        <div class="fact"><dt>In-house</dt><dd>Cutting, joinery, assembly, finishing, QC, packing</dd></div>
        <div class="fact"><dt>Artisan partners</dt><dd>Carving, turning, cane weaving, upholstery</dd></div>
        <div class="fact"><dt>Timber</dt><dd>Sheesham, Mango, Babul, air-dried, then kilned</dd></div>
        <div class="fact"><dt>Buyer access</dt><dd>Visit, video walkthrough or third-party audit</dd></div>
      </dl>
    </div>
  </div>
</header>


<div class="bleed">
  <div class="ph"><span>Wide shot of the workshop floor, benches, part-built frames, timber stacked at the back</span></div>
</div>

<div class="strip">
  <div class="container">
    <div class="grid g4 keep row">
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">One roof</div><div class="l">Timber in, packed cartons out</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">4 checkpoints</div><div class="l">Frame, pre-finish, final, packing</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">8–10%</div><div class="l">Moisture content for heated homes</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">Open floor</div><div class="l">Visit, video call or independent audit</div></div>
    </div>
  </div>
</div>

<section class="sec">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Why Jaipur</div>
      <h2>The one place this furniture can still be made by hand at a commercial price.</h2>
      <p class="lead">Jaipur has been a woodworking city for centuries. Carving, turning, jaali work, cane weaving, skills that pass down inside families and cannot be reproduced by a machine line at any price. What the city does not have much of is suppliers who can talk to an overseas buyer in the language of moisture content, CBM, carton marking and inspection reports. Uthsavi was built to sit in both places at once.</p>
    </div>
    <div class="grid g3 row">
      <div class="col-lg-4 col-md-6 col-12">
          <div class="card">
        <div class="ic"><i class="fa fa-handshake"></i></div>
        <h3>Skill that is inherited, not trained</h3>
        <p>Our carvers and weavers learned from their fathers and grandfathers. A carved headboard panel is not a CNC pattern repeated, it is cut by a person reading the grain in front of them, which is why two pieces are never mechanically identical.</p>
      </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12">
          <div class="card">
        <div class="ic"><i class="fa fa-tree"></i></div>
        <h3>Hardwood, close to source</h3>
        <p>Sheesham, Mango and Babul come from established regional timber markets, not from an importer’s container. Short supply lines mean we can reject a lot and re-select instead of building with whatever arrived.</p>
      </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12">
          <div class="card">
        <div class="ic"><i class="fa fa-globe"></i></div>
        <h3>Built to export standards, not local ones</h3>
        <p>Seasoning, hardware, packing and documentation are set to what your market clears, not to what sells in an Indian showroom. Those are two different specifications and we quote the export one.</p>
      </div>
      </div>
    </div>
  </div>
</section>

<section class="sec cream">
  <div class="container">
    <div class="head">
      <div class="eyebrow">How a piece is made</div>
      <h2>Nine stages between a timber log and a marked carton.</h2>
      <p class="lead">This is the actual sequence on our floor. If you visit, or join a video walkthrough, this is the order you will see it in.</p>
    </div>

    <div class="grid g2 gap-wide row u2">
      <div class="stack col-lg-6 col-12">
        <div class="stage"><div class="num">01</div><div class="body"><h4>Timber selection</h4><p>Logs and sawn stock are chosen by hand at the timber market. We look at grain, knots, sapwood and straightness. Anything with a crack that will open in a heated home is left behind, not planed over.</p></div></div>
        <div class="stage"><div class="num">02</div><div class="body"><h4>Air drying, then kiln</h4><p>Stock is air-dried in stacks, then kiln-treated to bring moisture content to the range your market needs, typically 8–10% for centrally heated homes in the USA, UK and Europe, higher for humid coastal markets. Measured before cutting, and again before finishing.</p></div></div>
        <div class="stage"><div class="num">03</div><div class="body"><h4>Cutting and sizing</h4><p>Components are cut to the approved sample’s dimensions, in millimetres or inches as your drawing specifies. Every batch is cut against the signed-off sample, never against a previous order.</p></div></div>
        <div class="stage"><div class="num">04</div><div class="body"><h4>Joinery</h4><p>Mortise-and-tenon and dowelled joints, cut and fitted rather than screwed and filled. This is the stage that decides whether a piece survives a sea container and twenty years in a home, so it is also our first QC checkpoint.</p></div></div>
        <div class="stage"><div class="num">05</div><div class="body"><h4>Hand carving and turning</h4><p>Carved panels, jaali fronts, turned legs and posts go to artisan partners who do only that work. Depth and pattern are matched to the approved sample, and adjustable, if your market wants the detail softened or deepened.</p></div></div>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="stage"><div class="num">06</div><div class="body"><h4>Cane and rattan weaving</h4><p>Medallion backs, cane fronts and woven panels are hand-woven onto the frame. Weave tension is checked by hand, because a loose weave will sag in transit long before a customer sees it.</p></div></div>
        <div class="stage"><div class="num">07</div><div class="body"><h4>Assembly and dry fit</h4><p>The piece is assembled complete before finishing, checked for square, wobble and drawer or door alignment, and then taken apart again where the design ships knock-down.</p></div></div>
        <div class="stage"><div class="num">08</div><div class="body"><h4>Sanding and finishing</h4><p>Progressive sanding, then stain and lacquer in a dedicated finishing area. Natural, honey, walnut, teak, dark chocolate, whitewash, distressed, matte, satin or gloss, matched against your swatch or Pantone reference and recorded so repeat orders match.</p></div></div>
        <div class="stage"><div class="num">09</div><div class="body"><h4>Final QC and export packing</h4><p>Piece-by-piece check against the approved sample, then knock-down where possible, foam and corner protection, moisture barrier, five-ply cartons, your labels and carton marking, palletised or loose-loaded for your freight mode.</p></div></div>
        <div class="stage u3"><div class="num">•</div><div class="body"><h4>And then it is photographed</h4><p>Packed and marked cartons are photographed before dispatch, so what left the workshop is on record before it enters the freight chain.</p></div></div>
      </div>
    </div>
  </div>
</section>

<section class="sec dark">
  <div class="container">
    <div class="head">
      <div class="eyebrow on-dark u4">The artisans</div>
      <h2>The people this company was built around.</h2>
      <p class="lead">Uthsavi did not start with a factory and then look for workers. It started with the craft. Ms Sonika Singh moved to Jaipur, found woodworking families making extraordinary pieces for a market that paid them very little, and built a company that sends their work to homes on the other side of the world, with their name still attached to it.</p>
    </div>

    <div class="grid g2 gap-wide row u2">
      <div class="stack col-lg-6 col-12 u5">
        <p>Most of India’s carved and cane furniture reaches an overseas showroom through three or four hands. The artisan is the first and the worst paid. By the time the piece is on a container, nobody can tell you who made it, and the maker has no idea where it went.</p>
        <p>We work the other way round. Our artisan partners are long-standing units and families, each specialising in one thing: carving, turning, cane and rattan weaving, upholstery. They get year-round work rather than seasonal spikes, they are paid per piece at rates agreed before the job starts, and their work is credited.</p>
        <p>That matters commercially, not just morally. A carver who has built the same bed for you eleven times knows your tolerances. An artisan unit with steady work does not disappear mid-order to take a better-paying job elsewhere. Continuity of people is what makes a repeat order actually match the first one.</p>
        <div class="note u6">
          <div class="eyebrow">For your own marketing</div>
          <p class="u7">We provide artisan photographs, craft notes, workshop footage and the story behind each technique at no cost, cleared for use in your catalogue, website, product tags and retail displays. If provenance is part of how you sell, take ours, it is real and it is documentable.</p>
          <div class="btns"><a class="btn btn-line" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> Ask for the Craft Media Kit</a></div>
        </div>
      </div>

      <figure class="fig col-lg-6 col-12 u8">
        <div class="box u9"><div class="ph"><span>One artisan at work, a carver at the bench or a weaver on a cane panel</span></div></div>
        <figcaption>Carving, turning, cane weaving and upholstery are done by artisan partners across Rajasthan.</figcaption>
      </figure>
      </div>
    </div>
  
</section>

<section class="sec">
  <div class="container">
    <div class="grid g2 gap-wide row u10">
      <div class="stack col-lg-6 col-12 u1">
        <div class="eyebrow">The founder</div>
        <blockquote class="quote u8">“The craft was never the problem. Getting it to the people who would value it, that was the problem worth solving.”</blockquote>
        <p>Ms Sonika Singh founded Uthsavi and runs it. Kolkata-born, Delhi-trained, she moved to Jaipur and found a woodworking tradition capable of making what the metros could not: real hardwood furniture, made to order, without a luxury import’s price tag.</p>
        <p>Uthsavi is a women-led business in a trade that is almost entirely not. For buyers with supplier diversity mandates that is a reportable, documentable fact, we provide ownership and registration paperwork for vendor onboarding. For everyone else it simply means the person who decides is the person you are talking to.</p>
        <div class="btns"><a class="btn btn-line" href="https://www.uthsavi.com/wholesale-export#catalogue">Request the Export Catalogue</a></div>
      </div>
      <figure class="fig col-lg-6 col-12 u8">
        <div class="box u11"><div class="ph"><span>Portrait of Ms Sonika Singh on the workshop floor</span></div></div>
        <figcaption>Ms Sonika Singh, founder, at the Jaipur workshop.</figcaption>
      </figure>
    </div>
  </div>
</section>

<section class="sec dark">
  <div class="container">
    <div class="head u12">
      <div class="eyebrow on-dark">Built for your market, not ours</div>
      <h2>What changes on the floor when a piece is made for export.</h2>
      <p class="u13">A bed built for a Jaipur customer and the same bed built for a retailer in Manchester are not the same product. These are the things we change, and the reasons importers ask us to.</p>
    </div>
    <div class="grid g2 gap-wide row">
      <div class="stack col-lg-6 col-12">
        <div class="u14"><h4>Moisture content for heated homes</h4><p class="u15">Kilned to 8–10% for the USA, UK and northern Europe. A piece seasoned for Indian humidity will shrink and split in a centrally heated room, this is the single most common failure in Indian furniture exports and it is entirely avoidable.</p></div>
        <div class="u14"><h4>Your market’s sizing</h4><p class="u15">US King and Queen, UK Super King and Double, EU 160×200, built to the mattress your customer actually owns. Seat heights and table heights adjusted to local convention, not copied from an Indian drawing.</p></div>
        <div class="u14"><h4>Knock-down where it counts</h4><p class="u15">Designed to come apart for the container and for your customer’s staircase, with fittings, hardware bags and assembly instructions in your language.</p></div>
        <div class="u14"><h4>Finish safety and disclosure</h4><p class="u15">Lacquers and stains named on the spec sheet so your compliance team can check them against your market’s rules before the order, not after the shipment.</p></div>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="u14"><h4>Fumigation and biosecurity paperwork</h4><p class="u15">Treatment, fumigation and phytosanitary certification prepared for strict-clearance markets such as Australia and New Zealand, arranged before dispatch, not scrambled at the port.</p></div>
        <div class="u14"><h4>Packing engineered for the route</h4><p class="u15">Sea, air or courier, each gets different protection. Five-ply cartons, moisture barrier, edge and corner armour, palletised or loose-loaded to your loading plan and CBM target.</p></div>
        <div class="u14"><h4>Your brand on the carton</h4><p class="u15">Private label carton artwork, barcodes, SKU marking, care cards and country-of-origin labelling, printed here so your warehouse can receive and scan it directly.</p></div>
        <div class="u14"><h4>Replacement parts held back</h4><p class="u15">On a container order we keep spare hardware, touch-up finish and a small stock of vulnerable components, so a transit scuff does not cost you a whole unit.</p></div>
      </div>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Quality control</div>
      <h2>Four checkpoints, and what fails at each one.</h2>
      <p class="lead">Every importer asks what our QC actually consists of. Here it is, checkpoint by checkpoint, including what we reject, because a QC list that never rejects anything is not a QC list.</p>
    </div>
    <div class="table-responsive"><table class="tbl table">
      <tbody>
        <tr><th scope="row">Incoming timber</th><td>Grain, knots, sapwood, straightness and moisture content. <strong>Rejected:</strong> stock with checks or shakes, live sapwood, and anything above the moisture band for the destination market.</td></tr>
        <tr><th scope="row">Checkpoint 1, Frame</th><td>Joint fit, squareness, dimensions against the approved sample. <strong>Rejected:</strong> loose or gapped joints, out-of-square frames, dimensional drift beyond tolerance. Corrected at this stage or the component is remade.</td></tr>
        <tr><th scope="row">Checkpoint 2, Pre-finish</th><td>Sanding quality, carving depth and symmetry, cane tension, drawer and door alignment, hardware fit, second moisture reading. <strong>Rejected:</strong> tool marks, uneven carving, slack weave, binding drawers.</td></tr>
        <tr><th scope="row">Checkpoint 3, Final</th><td>Finish colour and sheen against the recorded reference, coverage in recesses and undersides, stability, function of every moving part. <strong>Rejected:</strong> colour drift between pieces of the same batch, thin coverage, blotching, wobble.</td></tr>
        <tr><th scope="row">Checkpoint 4, Packing</th><td>Component count against the packing list, hardware bags, instructions, protection at corners and edges, carton marking and labelling. Cartons photographed before dispatch.</td></tr>
        <tr><th scope="row">Your inspection</th><td>Third-party agencies (SGS, Bureau Veritas, TÜV) or your own agent, at any checkpoint you choose. Production is scheduled around their visit and the report is shared with you.</td></tr>
      </tbody>
    </table></div>
  </div>
</section>


<section class="sec cream">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Capacity and equipment</div>
      <h2>What the floor can take on.</h2>
    </div>
    <div class="table-responsive"><table class="tbl table">
      <tbody>
        <tr><th scope="row">In-house operations</th><td>Cutting and sizing, joinery, assembly, sanding, staining and lacquering, quality control, export packing and carton marking.</td></tr>
        <tr><th scope="row">Artisan partner operations</th><td>Hand carving, wood turning, jaali work, cane and rattan weaving, upholstery and buttoning, inspected by us at every handover.</td></tr>
        <tr><th scope="row">Equipment</th><td>Sawing and planing line, mortiser and dowelling machines, spindle and lathe work, sanding stations, and a separated finishing area to keep dust out of wet coats.</td></tr>
        <tr><th scope="row">Seasoning</th><td>Air-drying stacks plus kiln treatment, with moisture readings logged before cutting and before finishing.</td></tr>
        <tr><th scope="row">Order sizes handled</th><td>Sample pieces, part-load trials, 20ft and 40ft container programmes, and repeat replenishment runs of proven models.</td></tr>
        <tr><th scope="row">Production lead time</th><td>4–6 weeks after sample approval for a standard first order; heavily carved or large programmes quoted with their own timeline.</td></tr>
        <tr><th scope="row">Scaling a programme</th><td>Volume beyond our own floor is absorbed through partner units on our own drawings and under our own QC, disclosed to you, never quietly subcontracted.</td></tr>
      </tbody>
    </table></div>
  </div>
</section>

<section class="sec dark" id="visit">
  <div class="container">
    <div class="grid g2 gap-wide row u2">
      <div class="stack col-lg-6 col-12 u16">
        <div class="eyebrow on-dark">Come and look</div>
        <h2>Do not take our word for any of this.</h2>
        <p>Everything on this page is checkable, and we would rather you checked it before you place an order than after. Three ways to do that, all of them free, none of them requiring a commitment from you.</p>
        <div class="btns u17">
          <a class="btn btn-rust" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> Book a Video Walkthrough</a>
          <a class="btn btn-cream" href="https://www.uthsavi.com/wholesale-export#catalogue"><i class="fa-solid fa-file-lines"></i> Request Export Catalogue</a>
        </div>
        <p class="u18">Export desk · <a href="tel:+919910971463" class="u19">+91-9910971463</a> · <a href="mailto:uthsavifurniture@gmail.com" class="u19">uthsavifurniture@gmail.com</a> · 9:30 AM – 6:00 PM IST, Mon–Sat</p>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="u14"><h4>Visit us in Jaipur</h4><p class="u15">Any working day. We will show you the floor mid-production, not a cleaned-up showroom, and you can talk to the people at the benches. Jaipur has an international airport and we will help with the logistics.</p></div>
        <div class="u14"><h4>Live video walkthrough</h4><p class="u15">Forty minutes on a call, camera on the floor, at a time that works in your zone. Ask us to point the camera anywhere. If your order is already in production, we will walk you to it.</p></div>
        <div class="u14"><h4>Send an independent auditor</h4><p class="u15">SGS, Bureau Veritas, TÜV or your own agent, at any stage you choose. Full floor access, and the report goes straight to you.</p></div>
        <div class="u20"><h4>Or just start with a sample</h4><p class="u15">One piece, built to your spec, shipped to you. It tells you more about a workshop than any certificate can.</p></div>
      </div>
    </div>
  </div>
</section>

 
<!-- ============================= FAQ ============================= -->
<section class="sec">
  <div class="container">
    <div class="head u21">
      <div class="eyebrow">Frequently asked questions</div>
      <h2>What buyers ask about the workshop.</h2>
    </div>
    <div class="grid g2 gap-wide row">
      <div class="stack col-lg-6 col-12">
        <details open=""><summary>Is the furniture really made in your own workshop?</summary><div class="a">Cutting, joinery, assembly, finishing, quality control and export packing all happen in our own Jaipur unit. Specialist hand work, carving, turning, cane and rattan weaving, upholstery, goes to long-standing artisan partners in Rajasthan, and we inspect their work at every handover. We would rather tell you that plainly than claim a single building does everything.</div></details>
        <details><summary>Can I visit the workshop?</summary><div class="a">Yes, on any working day. Trade buyers see the production floor mid-order, not a showroom. Tell us roughly when you are travelling and we will make sure there is real production running while you are there.</div></details>
        <details><summary>What if I cannot travel to India?</summary><div class="a">We run a live video walkthrough of about forty minutes at a time that suits your zone. You direct the camera. If your order is in production, we walk you to it and you see your own pieces.</div></details>
        <details><summary>How do you season timber, and why does it matter?</summary><div class="a">Air-dried in stacks, then kiln-treated to bring moisture content into the destination market’s range, typically 8–10% for centrally heated homes in the USA, UK and Europe. Furniture seasoned for Indian humidity shrinks and splits in a heated room. It is the most common reason Indian furniture exports fail, and it is entirely preventable.</div></details>
        <details><summary>Do you use particle board, MDF or veneer anywhere?</summary><div class="a">Our pieces are solid hardwood. Where a design includes cane, rattan, metal, glass, plywood backing panels or upholstery, it is named on the spec sheet. You will never find a component on your invoice described as solid wood when it is not.</div></details>
      </div>
      <div class="stack col-lg-6 col-12">
        <details><summary>Can we appoint a third-party inspection agency?</summary><div class="a">Yes, and we encourage it. SGS, Bureau Veritas, TÜV or your own agent, at whichever checkpoint you choose. We schedule production around their visit, give full floor access and share the report.</div></details>
        <details><summary>Who are the artisans, and can we tell their story?</summary><div class="a">Artisan families and small specialist units across Rajasthan. We can tell you who worked on your order, and we provide photographs, craft notes and workshop footage cleared for your catalogue, website, product tags and retail displays at no cost.</div></details>
        <details><summary>What happens if a piece fails QC?</summary><div class="a">It is corrected at that checkpoint or the component is remade. It does not move to the next stage and it does not ship. If a fault is found at final QC on a batch, we tell you and give you a revised date rather than shipping to protect a deadline.</div></details>
        <details><summary>How do you handle a repeat order matching the first one?</summary><div class="a">The approved sample, the finish reference and the artisan unit that built it are all recorded against the model. Continuity of people is what actually makes a repeat match, which is why we keep our partners on year-round work.</div></details>
        <details><summary>Can you scale if my orders grow?</summary><div class="a">Yes, through partner units working on our drawings and under our QC. We disclose that in writing rather than quietly subcontracting, and the inspection and sample-approval process stays identical.</div></details>
      </div>
    </div>
  </div>
</section>

<!-- ============================= FINAL CTA ============================= -->
<section class="sec-sm u22">
  <div class="container">
    <div class="u23">
      <div class="stack u24">
        <h2 class="u25">You have seen the floor. Now see the range.</h2>
        <p class="u26">The export catalogue has model-wise specifications, carton and CBM data and indicative wholesale pricing. Sent within one working day.</p>
      </div>
      <div class="btns">
        <a class="btn u27" href="https://www.uthsavi.com/wholesale-export#catalogue">Request Export Catalogue</a>
        <a class="btn btn-cream" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

<section class="sec u28">
  <div class="container">
    <div class="prose">
      <div class="eyebrow">About our manufacturing</div>
      <h2>Solid wood furniture manufacturing unit in Jaipur, India</h2>
      <p>Uthsavi is a women-led solid wood furniture manufacturer with its own workshop in Jaipur, Rajasthan, supplying importers, distributors, retailers, interior studios and hospitality buyers overseas. Production runs from timber selection and seasoning through joinery, hand carving, cane weaving, assembly, finishing and quality control to export packing and carton marking, on one floor, with specialist hand work carried out by artisan partners across Rajasthan whose output we inspect at every handover.</p>
      <p>Jaipur is one of the last places in the world where carved and woven hardwood furniture is still made by hand at prices a retailer can build a margin on. What has historically been missing is a manufacturer who can hold that craft to export standards and answer an importer’s technical questions properly. That is the work Uthsavi does: Indian hand craftsmanship, specified, documented and packed for the market it is going to.</p>

      <h3>Furniture factory transparency for importers</h3>
      <p>Buyers sourcing furniture from India carry real risk, a supplier they have not met, a floor they have not seen, materials they cannot verify. We answer that with access rather than assurances: workshop visits on any working day, live video walkthroughs on request, third-party inspection by SGS, Bureau Veritas, TÜV or your own agent at any checkpoint, and photographic records at frame, pre-finish, final and packing stage.</p>
      <ul>
        <li>Four documented QC checkpoints on every order, with defined reject criteria</li>
        <li>Moisture content controlled to the destination market, logged twice per piece</li>
        <li>Approved physical sample as the reference for the whole batch</li>
        <li>Export packing engineered per freight route, with cartons photographed before dispatch</li>
        <li>Fumigation, phytosanitary and origin documentation prepared ahead of dispatch</li>
      </ul>

      <h3>Handcrafted by Rajasthan’s artisan communities</h3>
      <p>Hand carving, wood turning, jaali work and cane weaving are inherited skills in Rajasthan, held inside families rather than taught in schools. Uthsavi works with those artisan units directly, on agreed per-piece rates and year-round volume rather than seasonal work. That continuity is why a repeat order matches the first one, and it gives our overseas partners a provenance story they can actually document, artisan photographs, craft notes and workshop footage are provided for your catalogue and retail use at no cost.</p>

      <h3>Built to export specification</h3>
      <p>Furniture made for export is a different specification from furniture made for the Indian market: kiln seasoning to 8–10% moisture for centrally heated homes, mattress and seat sizing to local convention, knock-down construction for containers and staircases, disclosed finishes for compliance review, biosecurity paperwork for Australia and New Zealand, and private label carton artwork, barcoding and country-of-origin marking. We quote the export specification, not the domestic one.</p>
      <p><a href="{{ route('wholesale-export') }}">Visit the wholesale and export page</a> for order terms, capabilities and the catalogue request form, or book a workshop walkthrough and see the floor for yourself before you commit to anything.</p>
      <p class="u29">Uthsavi, solid wood furniture manufacturing workshop in Jaipur, India. Handcrafted beds, dining, seating, cabinets and storage in Sheesham, Mango and Babul hardwood, exported to the United States, United Kingdom, Europe, Australia, New Zealand, Canada and the United Arab Emirates.</p>
    </div>
  </div>
</section>


<div class="inner">
<div class="container">
 @include('frontend.includes.commonform')
</div>
</div> 

 @endsection
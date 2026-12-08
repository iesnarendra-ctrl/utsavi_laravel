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
        <div class="eyebrow on-dark">Wholesale &amp; Export · Jaipur, India</div>
        <h1>A solid wood furniture manufacturer in India, <em>built for importers.</em></h1>
        <p class="lead">Uthsavi handcrafts custom solid wood furniture in Jaipur and supplies it to importers, distributors, retailers, interior studios and hospitality projects overseas. Sheesham, Mango and Babul hardwood. Your designs or ours. Wholesale, OEM and private label.</p>
        <div class="btns">
          <a class="btn btn-rust" href="#catalogue"><i class="fa fa-file"></i> Request Export Catalogue</a>
          <a class="btn btn-cream" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> Talk to the Export Desk</a>
        </div>
      </div>
      <dl class="facts col-lg-5">
        <div class="fact"><dt>Manufacturing</dt><dd>Own workshop, Jaipur, Rajasthan</dd></div>
        <div class="fact"><dt>Ownership</dt><dd>Women-led, founded by Ms Sonika Singh</dd></div>
        <div class="fact"><dt>Material</dt><dd>100% solid hardwood, no particle board</dd></div>
        <div class="fact"><dt>Order types</dt><dd>Wholesale · OEM · Private label · Project</dd></div>
        <div class="fact"><dt>Lead time</dt><dd>4–6 weeks production, per order</dd></div>
        <div class="fact"><dt>Enquiries from</dt><dd>USA, UK, EU, Australia, UAE, Canada</dd></div>
      </dl>
    </div>
  </div>
</header>

<div class="strip">
  <div class="container">
    <div class="grid g4 keep row">
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">Sample first</div><div class="l">Approved by you before bulk production</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">Live inspection</div><div class="l">Video walkthrough or third-party QC welcome</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">In-house design</div><div class="l">Your drawings engineered for solid wood</div></div>
      <div class="col-lg-3 col-sm-6 col-12"><div class="n">Direct from maker</div><div class="l">No trading house margin in between</div></div>
    </div>
  </div>
</div>

<section class="sec">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Why import from Uthsavi</div>
      <h2>Six reasons a buyer picks a Jaipur workshop over a catalogue supplier.</h2>
      <p class="lead">Most importers sourcing Indian wooden furniture end up talking to trading agents who never touch the product. You would be talking to the people who cut, joint and finish it. Here is what that changes for your order.</p>
    </div>
    <div class="grid g3 row">
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-tree"></i></div>
        <h3>Real solid wood, stated honestly</h3>
        <p>Sheesham, Mango and Babul hardwood, kiln-treated and selected piece by piece. Where a design uses cane, rattan, metal or upholstery, we say so on the spec sheet rather than describing everything as “solid wood”.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-pen"></i></div>
        <h3>Your drawings, engineered to build</h3>
        <p>Send spec sheets, CAD files or reference photographs. Our in-house design team returns what is genuinely buildable in hardwood at your price point, with dimensions in millimetres or inches, before anyone quotes you.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-tag"></i></div>
        <h3>OEM and private label</h3>
        <p>Ship under your own brand. Your labels, care cards, barcodes, cartons and assembly instructions. We do not put our mark on a piece you are selling as yours.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-eye"></i></div>
        <h3>Production you can actually watch</h3>
        <p>Photographs from the floor at frame, pre-finish and packing stage, plus a live video walkthrough on request. You are welcome to appoint a third-party inspection agency, or to visit the workshop yourself.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-boxes"></i></div>
        <h3>Mixed loads, not one dead model</h3>
        <p>A first order can combine beds, dining, sofas and case goods across finishes, so you test a range in your market instead of committing a full container to a single SKU.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="ic"><i class="fa fa-handshake"></i></div>
        <h3>One point of contact</h3>
        <p>One export desk from first enquiry to documents, working 9:30–18:00 IST, Monday to Saturday, and available on WhatsApp and email outside those hours for time-zone overlap.</p>
      </div>
    </div>
  </div>
</section>

<section class="sec cream">
  <div class="container">
    <div class="grid g2 gap-wide row w2">
      <div class="stack col-lg-6 col-12 w3">
        <div class="eyebrow">Women-led manufacturing</div>
        <h2>Founded, owned and run by Ms Sonika Singh.</h2>
        <p>Uthsavi is a women-led furniture manufacturer, not a family trading firm with a woman’s name on the paperwork. Ms Sonika Singh founded the company, sets the design direction and signs off on what leaves the workshop.</p>
        <p>Kolkata-born and Delhi-trained, she moved to Jaipur and found a woodworking tradition that could make what the metros could not: real hardwood furniture, made to order, without the price of a luxury import. Uthsavi grew out of that, a company partnering directly with Rajasthan’s regional artisans instead of buying finished stock from a market.</p>
        <p>For buyers with supplier diversity mandates, that ownership is documentable. We can provide company registration, ownership proof and the standard vendor onboarding paperwork your procurement team needs to register Uthsavi as a women-owned supplier.</p>
        <div class="btns w4">
          <a class="btn btn-line" href="#catalogue">Request Supplier Documentation</a>
        </div>
      </div>
      <div class="stack col-lg-6 col-12 w5">
        <div class="w6">
          <div class="eyebrow w7">What this means for your order</div>
        </div>
        <div class="stack w5">
          <div class="w8">
            <h4>Decisions without a chain of command</h4>
            <p class="w9">A finish change or a dimension query is answered by the person who can authorise it, usually the same day.</p>
          </div>
          <div class="w8">
            <h4>Diverse-supplier reporting</h4>
            <p class="w9">If you report on women-owned sourcing to a board, a retailer group or a certification body, Uthsavi counts, and we will give you the documents to prove it.</p>
          </div>
          <div class="w8">
            <h4>Artisan partnerships, on record</h4>
            <p class="w9">We work with named regional artisan units in Rajasthan and can tell you who built your order, useful if your own marketing is built on provenance.</p>
          </div>
          <div class="w10">
            <h4>A story your customers can be told</h4>
            <p class="w9">Founder photographs, workshop footage and artisan credits are available for your catalogue, website and retail displays at no cost.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Product categories</div>
      <h2>What we manufacture for export.</h2>
      <p class="lead">Each category below links to that collection on our main site. Every piece can be re-sized, re-finished or re-designed for your market, nothing here is a fixed SKU.</p>
    </div>
    <div class="grid g2 gap-wide row">
      <div class="stack col-lg-6 col-12">
        <div class="cat">
          <a href="https://www.uthsavi.com/products/premium-solid-custom-wooden-bed">Solid Wood Beds &amp; Poster Beds <span>View →</span></a>
          <p>Four-poster, rattan medallion and low-profile platform beds in Sheesham and Mango. King, queen, US, UK and EU mattress sizes.</p>
        </div>
        <div class="cat">
          <a href="https://www.uthsavi.com/products/solid-wood-dining-table-sets">Dining Tables &amp; Sets <span>View →</span></a>
          <p>Four to ten seater tables with matching chairs and benches, in fixed and extendable formats.</p>
        </div>
        <div class="cat">
          <a href="https://www.uthsavi.com/products/premium-wooden-custom-sofa-sets">Wooden Sofa Sets &amp; Seating <span>View →</span></a>
          <p>Cabriole, camelback, settee and wicker-back frames. Upholstery in your own fabric, COM or ours.</p>
        </div>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="cat">
          <a href="https://www.uthsavi.com/products/solid-wood-tv-units-and-cabinets">TV Units, Sideboards &amp; Cabinets <span>View →</span></a>
          <p>Case goods with hand-carved, cane or plain fronts, sized to your room depths and cable routing.</p>
        </div>
        <div class="cat">
          <a href="https://www.uthsavi.com/products/solid-wood-study-table-with-chairs">Study Tables, Desks &amp; Chairs <span>View →</span></a>
          <p>Home-office and hospitality desks with drawer banks, plus companion chairs.</p>
        </div>
        <div class="cat">
          <a href="https://www.uthsavi.com/products/wooden-shoe-rack">Storage, Shoe Racks &amp; Accents <span>View →</span></a>
          <p>Shoe cabinets, chests, consoles, mirror frames and occasional tables, useful volume fillers in a mixed container.</p>
        </div>
        <div class="cat w11">
          <a href="https://www.uthsavi.com/products">Full Collection <span>Browse all →</span></a>
          <p>Everything currently published, including new arrivals.</p>
        </div>
      </div>
    </div>

    <div class="note w12">
      <div class="eyebrow">Please read before you shortlist</div>
      <h3>The pieces on this website are samples of our work, not our export range.</h3>
      <p class="w13">What is published online is a small selection made for Indian retail customers. Our export catalogue is a separate, detailed document, model-wise specifications, wood and finish options, dimensions, carton sizes, CBM per piece and indicative wholesale pricing. We share it directly with verified trade buyers rather than publishing it, because pricing is set per market and per volume.</p>
      <p class="w13">To receive it, fill in the catalogue request form below. It takes a minute, and it tells us which sections of the catalogue are worth sending you.</p>
      <div class="btns"><a class="btn btn-rust" href="#catalogue">Request the Detailed Catalogue</a></div>
    </div>
  </div>
</section>

<section class="sec rule">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Manufacturing capability</div>
      <h2>The specifications buyers ask for on the first call.</h2>
    </div>
    <div class="table-responsive"><table class="tbl table">
      <tbody>
        <tr><th scope="row">Woods</th><td>Sheesham (Indian rosewood), Mango, Babul. Reclaimed and FSC-sourced timber available on request, subject to confirmation at the time of order.</td></tr>
        <tr><th scope="row">Finishes</th><td>Natural, honey, walnut, teak, dark chocolate, whitewash and distressed. Matte, satin or gloss lacquer. Custom colour matching against your swatch or Pantone reference.</td></tr>
        <tr><th scope="row">Construction</th><td>Mortise-and-tenon and dowelled joinery, hand carving, turned legs, cane and rattan weaving, brass and iron accents.</td></tr>
        <tr><th scope="row">Customisation</th><td>Dimensions, mattress sizes, seat heights, hardware, upholstery, finish and carving depth. Full OEM builds from your drawings.</td></tr>
        <tr><th scope="row">Sampling</th><td>One approved sample per new model before bulk production. Sample cost and freight are quoted separately and can be adjusted against a confirmed order.</td></tr>
        <tr><th scope="row">Lead time</th><td>4–6 weeks production for a standard first order after sample approval; larger or heavily carved programmes are quoted individually.</td></tr>
        <tr><th scope="row">Packing</th><td>Knock-down where the design allows, foam and corner protection, moisture barrier, five-ply cartons, palletised or loose-loaded to suit your freight mode. Your own carton artwork accepted.</td></tr>
        <tr><th scope="row">Shipping terms</th><td>Ex-works, FOB Indian port or CIF, quoted with your forwarder or ours. Air freight for samples and urgent replenishment.</td></tr>
        <tr><th scope="row">Documentation</th><td>Commercial invoice, packing list, bill of lading, certificate of origin, fumigation and phytosanitary certificates where required, and any market-specific paperwork you name at order stage.</td></tr>
        <tr><th scope="row">Payment</th><td>Advance to begin production and balance against approval before dispatch on a first order. Letters of credit and revised terms for repeat and larger programmes.</td></tr>
      </tbody>
    </table></div>
  </div>
</section>

<section class="sec cream">
  <div class="container">
    <div class="head">
      <div class="eyebrow">How your first order works</div>
      <h2>Seven steps from enquiry to the container leaving port.</h2>
      <p class="lead">Nothing here is unusual, but importers ask us to spell it out, so here it is, in order, with what you owe us and what we owe you at each stage.</p>
    </div>
    <div class="grid g2 gap-wide row">
      <div class="stack col-lg-6 col-12">
        <div class="w14">
          <div class="num">01</div>
          <div class="stack u15"><h4>Enquiry and catalogue</h4><p class="u16">You send your market, product interest and rough volume. We send the export catalogue and set up a call.</p></div>
        </div>
        <div class="w14">
          <div class="num">02</div>
          <div class="stack u15"><h4>Technical call</h4><p class="u16">Wood, finish, sizing, hardware and packing confirmed against your market’s expectations before any price is written.</p></div>
        </div>
        <div class="w14">
          <div class="num">03</div>
          <div class="stack u15"><h4>Written quotation</h4><p class="u16">Per-model pricing, MOQ, CBM, lead time and your chosen incoterm, in one document you can take to your own costing.</p></div>
        </div>
        <div class="w14">
          <div class="num">04</div>
          <div class="stack u15"><h4>Sample and sign-off</h4><p class="u16">We build one piece per new model. You approve wood, joinery, dimensions and finish in writing. Only then do we cut for the order.</p></div>
        </div>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="w14">
          <div class="num">05</div>
          <div class="stack u15"><h4>Production with updates</h4><p class="u16">Photographs at frame, pre-finish and packing stage. Video walkthrough or third-party inspection whenever you want one.</p></div>
        </div>
        <div class="w14">
          <div class="num">06</div>
          <div class="stack u15"><h4>Final QC and packing</h4><p class="u16">Piece-by-piece check against the approved sample, then packed and marked to your carton and labelling instructions.</p></div>
        </div>
        <div class="w14">
          <div class="num">07</div>
          <div class="stack u15"><h4>Documents and dispatch</h4><p class="u16">Handover to your forwarder or ours, with the full document set issued to your customs broker.</p></div>
        </div>
        <div class="w17">
          <div class="num">•</div>
          <div class="stack u15"><h4>After arrival</h4><p class="u16">Assembly guidance, care instructions, touch-up materials and replacement parts for anything that travels badly.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="sec">
  <div class="container">
    <div class="head">
      <div class="eyebrow">Markets we supply</div>
      <h2>What tends to sell, market by market.</h2>
      <p class="lead">Handcrafted Indian hardwood furniture does not sell the same way everywhere. These are the markets our enquiries come from, and what buyers there usually shortlist first.</p>
    </div>
    <div class="grid g3 row">
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="eyebrow">United States &amp; Canada</div>
        <h3>Visible grain, honest joinery</h3>
        <p>Rustic and transitional dining, bedroom and console pieces in Sheesham and Mango, with US mattress sizing and knock-down packing for last-mile delivery.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="eyebrow">United Kingdom</div>
        <h3>Heritage silhouettes</h3>
        <p>Poster beds, cabriole and camelback seating and carved case goods, sized for UK rooms and doorways rather than scaled-down showroom samples.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="eyebrow">Germany, Netherlands &amp; EU</div>
        <h3>Sourcing and finish first</h3>
        <p>European buyers open on timber sourcing, moisture content and finish safety. We are set up to answer those before design, and to document what we answer.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="eyebrow">Australia &amp; New Zealand</div>
        <h3>Warm natural tones</h3>
        <p>Mango and Babul in light and honey finishes, with fumigation and treatment paperwork prepared for strict biosecurity clearance.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12">
        <div class="eyebrow">UAE &amp; Middle East</div>
        <h3>Richer, more ornate work</h3>
        <p>Hand-carved and rattan-medallion pieces in deeper finishes, plus villa and hospitality project quantities on a fixed handover date.</p>
      </div>
      <div class="card01 col-lg-4 col-md-6 col-12 w18">
        <h3 class="w19">Somewhere else?</h3>
        <p class="w20">We read every enquiry that comes in, from any country. Tell us what your market buys and we will tell you honestly whether we are the right workshop for it.</p>
        <div class="btns w21"><a class="btn btn-rust" href="#catalogue">Send an Enquiry</a></div>
      </div>
    </div>
  </div>
</section>

<section class="sec dark">
  <div class="container">
    <div class="grid g2 gap-wide row w2">
      <div class="stack col-lg-6 col-12 w22">
        <div class="eyebrow on-dark">Buying from a new supplier</div>
        <h2>How we take the risk out of a first order.</h2>
        <p>Importing from a workshop you have never visited, in a country you may never have bought from, is a real risk. We would rather name it than pretend it away. Every one of these is standard on a first Uthsavi order, you do not have to negotiate for it.</p>
        <div class="btns w23">
          <a class="btn btn-rust" href="#catalogue">Start with the Catalogue</a>
          <a class="btn btn-cream" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> WhatsApp the Export Desk</a>
        </div>
      </div>
      <div class="stack col-lg-6 col-12">
        <div class="w24"><h4 class="w19">Nothing is built before you approve a sample</h4><p class="w25">Your written sign-off on the sample is the reference for the whole batch. Anything that does not match it does not ship.</p></div>
        <div class="w24"><h4 class="w19">Independent inspection is welcome</h4><p class="w25">Appoint SGS, Bureau Veritas, TÜV or your own agent. We will schedule production around their visit and share the report with you.</p></div>
        <div class="w24"><h4 class="w19">Come and see the workshop</h4><p class="w25">In person in Jaipur, or on a live video walkthrough if you cannot travel. We will show you the floor, not a showroom.</p></div>
        <div class="w24"><h4 class="w19">Verifiable company, verifiable owner</h4><p class="w25">Registration and export documents, GST details and ownership proof are shared for your vendor onboarding and due diligence.</p></div>
        <div class="w24"><h4 class="w19">A quotation that does not move</h4><p class="w25">Prices, CBM and lead time are fixed for the validity stated on the quotation. No revision after you have committed a purchase order.</p></div>
        <div class="w26"><h4 class="w19">A trial order before a container</h4><p class="w25">If you would rather test the market first, ask about a part-load trial. We would rather earn the container than push you into one.</p></div>
      </div>
    </div>
  </div>
</section>

<section class="sec" id="catalogue">
  <div class="container">
    <div class="grid g2 gap-wide row w2">
      <div class="stack col-lg-12 col-12 w22">
        <div class="eyebrow">Catalogue request</div>
        <h2>Request the detailed export catalogue.</h2>
        <p>Fill this in and our export desk sends you the catalogue sections relevant to your market, with specifications, carton and CBM data and indicative wholesale pricing. We reply within one working day, Monday to Saturday.</p>
        <div class="stack w27">
          <div class="stack w28"><div class="eyebrow">Direct lines</div></div>
          <p class="w29"><a href="tel:+919910971463">+91-9910971463</a> &nbsp;·&nbsp; <a href="https://wa.me/919910971463">WhatsApp</a><br><a href="mailto:uthsavifurniture@gmail.com">uthsavifurniture@gmail.com</a><br>9:30 AM - 6:00 PM (IST) , Monday to Saturday</p>
          <p class="w30">We only use these details to answer your enquiry. No lists, no resale, no marketing you did not ask for.</p>
        </div>
      </div>

       
    </div>
  </div>
</section>

<section class="sec-sm u22">
  <div class="container">
    <div class="u23">
      <div class="stack u24">
        <h2 class="u25">Tell us your market. We will tell you what it takes to supply it.</h2>
        <p class="u26">Product list, volumes, destination country. That is enough for us to come back with something useful.</p>
      </div>
      <div class="btns">
        <a class="btn u27" href="https://www.uthsavi.com/wholesale-export#catalogue">Request Export Catalogue</a>
        <a class="btn btn-cream" href="https://wa.me/919910971463"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>
 

<section class="sec">
  <div class="container">
    <div class="head w40">
      <div class="eyebrow">Frequently asked questions</div>
      <h2>What trade buyers ask before they enquire.</h2>
    </div>
    <div class="grid g2 gap-wide row">
      <div class="stack col-lg-6 col-12">
        <details open=""><summary>Do you export solid wood furniture from India?</summary><div class="a">Yes. We manufacture in Jaipur and accept wholesale and export orders from importers, distributors, retailers, e-commerce sellers, interior studios and hospitality buyers outside India. Tell us your market and requirement and our export desk will confirm timelines, terms and what is realistic to build first.</div></details>
        <details><summary>What is your minimum order quantity?</summary><div class="a">MOQ depends on the piece, the wood and the finish. We normally set it against a mixed container or a per-model quantity rather than a blanket number, and confirm it in writing with your quotation. If you want to test the market first, ask about a part-load trial order.</div></details>
        <details><summary>Can you manufacture to our own designs?</summary><div class="a">Yes. Send spec sheets, CAD drawings or reference photographs. Our in-house design team confirms what is achievable in solid hardwood at your price point, flags anything that will not survive the joinery or the freight, and then we quote.</div></details>
        <details><summary>Do you offer OEM and private label supply?</summary><div class="a">Yes. Your brand, labels, care cards, barcodes, cartons and assembly instructions. We do not mark a piece you are selling as your own.</div></details>
        <details><summary>Which woods and finishes do you work with?</summary><div class="a">Primarily Sheesham (Indian rosewood), Mango and Babul. Finishes include natural, honey, walnut, teak, dark chocolate, whitewash and distressed, in matte, satin or gloss lacquer, with custom colour matching against your swatch. Cane and rattan detailing, hand carving and metal accents are all in-house capabilities.</div></details>
        <details><summary>How do I get the full catalogue and price list?</summary><div class="a">The pieces published on this website are a sample of our work. The detailed export catalogue, model-wise specifications, dimensions, carton sizes, CBM and indicative wholesale pricing, is shared on request with verified trade buyers. Fill in the catalogue request form on this page and we will email it to you.</div></details>
        <details><summary>Why is pricing not published on the website?</summary><div class="a">Because a real wholesale price depends on volume, wood, finish, packing and destination. Publishing one number would mean quoting you a worse price than we can actually give you. Send the form and you get pricing built around your order.</div></details>
      </div>
      <div class="stack col-lg-6 col-12">
        <details><summary>Is Uthsavi a women-owned business?</summary><div class="a">Yes. Uthsavi was founded and is led by Ms Sonika Singh, and works in partnership with regional artisan units in Rajasthan. If your sourcing policy or retailer group requires women-owned or diverse supplier documentation, we will provide our ownership paperwork for your vendor onboarding.</div></details>
        <details><summary>Will you send a sample before a bulk order?</summary><div class="a">For every new partner, yes. We build one confirmed sample per new model and you sign off on wood, joinery, dimensions and finish before we cut for the full order. Sample cost and freight are quoted separately and can be adjusted against a confirmed order.</div></details>
        <details><summary>Can we inspect the order before it ships?</summary><div class="a">Yes, and we recommend it. Visit the workshop, join a live video walkthrough, or appoint a third-party inspection agency such as SGS or Bureau Veritas. We schedule production around their visit and share the report.</div></details>
        <details><summary>What are your payment terms?</summary><div class="a">On a first order, an advance to begin production and the balance against approval before dispatch. For repeat partners and larger programmes we are open to letters of credit and revised terms, agreed case by case.</div></details>
        <details><summary>How is the furniture packed for sea freight?</summary><div class="a">Knock-down where the design allows, with foam and corner protection, a moisture barrier and five-ply cartons, palletised or loose-loaded depending on your freight mode. Your own carton artwork and labelling are accepted. Packing is confirmed with you before dispatch.</div></details>
        <details><summary>What documents do you provide with a shipment?</summary><div class="a">Commercial invoice, packing list, bill of lading, certificate of origin, and fumigation or phytosanitary certificates where the destination requires them. Name any additional market-specific paperwork at order stage and we will prepare it.</div></details>
        <details><summary>How long does an order take?</summary><div class="a">4–6 weeks production for a standard first order after sample approval, plus sampling time before it and sea transit after it. Heavily carved or large programmes are quoted with their own timeline. We give you a date and tell you early if anything threatens it.</div></details>
      </div>
    </div>
  </div>
</section>

<section class="sec w41">
  <div class="container">
    <div class="prose">
      <div class="eyebrow">About our export operation</div>
      <h2>Solid wood furniture manufacturer and exporter in Jaipur, India</h2>
      <p>Uthsavi is a women-led manufacturer and exporter of custom solid wood furniture, based in Jaipur, Rajasthan, the centre of India’s hardwood furniture trade. We handcraft beds, dining sets, sofas, cabinets, desks and storage in Sheesham, Mango and Babul hardwood, and supply them wholesale to importers, distributors, furniture retailers, online sellers, interior design studios and hospitality projects overseas. Every piece is made to order, which means an export buyer is not choosing from a fixed range but specifying one.</p>
      <p>Founded by Ms Sonika Singh, the company was built on direct partnerships with Rajasthan’s regional artisans rather than on buying finished stock from a wholesale market. That is why an importer dealing with us is dealing with the workshop, the same people who select the timber, cut the joinery and sign off the finish. It is a shorter chain than the trading-house route, and it shows up in the quality of the answers you get on a technical call.</p>

      <h3>Wholesale furniture supply for importers and distributors</h3>
      <p>Our wholesale programme is built for buyers importing furniture into the USA, United Kingdom, Germany, the Netherlands, France, Australia, New Zealand, the UAE and Canada. A typical first order is a mixed load across categories and finishes, so you can test several designs in your market before committing to volume on any one of them. We quote ex-works, FOB Indian port or CIF, work with your freight forwarder or ours, and prepare the full export document set for your customs broker.</p>
      <ul>
        <li>Wholesale supply of handcrafted Indian solid wood furniture for retail and online resale</li>
        <li>OEM manufacturing from your own CAD drawings, spec sheets or reference samples</li>
        <li>Private label supply under your brand, with your labelling, packaging and barcodes</li>
        <li>Contract and project supply for hotels, restaurants, serviced apartments and villas</li>
        <li>Replenishment programmes for models you have already proved in your market</li>
      </ul>

      <h3>Why importers source solid wood furniture from India</h3>
      <p>India remains one of the few places where genuine hand-built hardwood furniture is made at commercially sensible prices. Jaipur in particular has generations of woodworking skill in carving, turning, cane weaving and joinery, work that cannot be reproduced by a machine line at any price. For a retailer whose customers want visible grain, real joinery and pieces that read as made rather than manufactured, that skill is the product. What buyers tell us they struggle to find is not the craft but a supplier who is transparent about materials, honest about timelines and reachable when something needs deciding. That is the gap Uthsavi is built to fill.</p>

      <h3>Custom furniture manufacturing to your specification</h3>
      <p>Customisation is the default here, not a premium service. Dimensions and mattress sizes for your market, seat heights and depths for your customers, hardware and upholstery from your suppliers, finishes matched to your existing range, carving depth adjusted to your price point. Send us a photograph of something you cannot source any more and we will tell you what it takes to build it. Send us a drawing and we will tell you what needs to change before it survives a sea container.</p>

      <h3>Request the export catalogue</h3>
      <p>The furniture shown on this website is a sample of our work, published for Indian retail customers. Our export catalogue is a separate document with model-wise specifications, wood and finish options, carton dimensions, CBM per piece and indicative wholesale pricing, and it is shared directly with verified trade buyers. Use the <a href="#catalogue">catalogue request form</a> on this page and our export desk will send you the sections that suit your market, usually within one working day.</p>
      <p class="w42">Uthsavi, custom solid wood furniture manufacturer, wholesaler and exporter in Jaipur, India. Serving importers, distributors, retailers, interior firms and hospitality buyers in the United States, United Kingdom, Europe, Australia, New Zealand, Canada and the United Arab Emirates.</p>
    </div>
  </div>
</section>


<div class="inner">
<div class="container">
 @include('frontend.includes.commonform')
</div>
</div> 

 @endsection
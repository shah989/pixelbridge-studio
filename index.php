<?php
require 'core.php';
$live=array_filter($offers,fn($o)=>$o['active']);
$version=hash('sha256',json_encode($live));
if($post){
 limitHits('contact',6);
 if(field('website',150,false)!=='')exit;
 if(field('version')!==$version)exit('Our prices have changed. Reload the website to check your estimate.');
 $email=field('email',150);
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))exit('Please enter a valid email address.');
 $lines=[];$month=$once=0;
 if(isset($_POST['include'])){
 foreach($live as $o){
 $k=$o['kind'];$n=$o['id'];
 if($k==='plan'?(int)field('plan',10)!==$n:!isset($_POST['add'][$n]))continue;
 $price=(int)$o['cost'];
 if($k==='plan'||$k==='monthly')$month+=$price;else $once+=$price;
 $lines[]=$o['title'].' — '.($price?'£'.$price.' '.$kinds[$k]:'price on request');
 }
 if($lines)$lines[]="Estimate: £$month monthly, £$once one-off. Unpriced items excluded.";
 }
 $body=field('message',4000)."\n\n".implode("\n",$lines);
 sql("INSERT INTO inbox(created,person,email,business,body,delivery,stage) VALUES(?,?,?,?,?,'Pending','New')",gmdate('Y-m-d H:i:s'),field('person',110),$email,field('business',170),$body);
 $ref=$db->lastInsertId();
 $_SESSION['received']=$ref;
 sendNotice($ref);
 header('Location: index.php#contact',true,303);exit;
}
function optionsFor($group){
 global $live;
 foreach($live as $o){
 $k=$o['kind'];if(!in_array($k,$group))continue;
 $label=$o['cost']?'£'.$o['cost'].(in_array($k,['plan','monthly'])?' / mo':' once'):'On request';
 $n=$o['id'];
 echo '<label class="row"><input class="pick" data-term="'.$k.'" data-cost="'.$o['cost'].'" '.($k==='plan'?'type="radio" name="plan"':'type="checkbox" name="add['.$n.']"').' value="'.$n.'"><span><b>'.h($o['title']).'</b><br>'.h($o['details']).'</span><strong>'.$label.'</strong></label>';
 }
}
?>
<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pixelbridge Studio — Social media, photography & EPOS</title>
<meta name="description" content="Our team visits independent UK businesses to film, photograph and manage social media. Explore websites and EPOS setup and build an estimate.">
<link rel="stylesheet" href="style.css">
<link rel="icon" href="assets/icon.png">
<script defer src="app.js"></script>
<script defer src="engine.js"></script>
<script defer src="studio.js"></script>
<script defer src="motion.js"></script>
</head>
<body>
<header class="wrap">
<a href="#home"><img src="assets/logo.png" alt="Pixelbridge Studio" width="100"></a>
<nav id="links"><a href="#work">Work</a><a href="#services">Services</a><a href="#epos">EPOS</a><a href="#about">About us</a><a href="#contact">Contact</a></nav>
<a class="btn" href="#quote">Get a quote</a>
<button id="menu" aria-controls="links" aria-expanded="false">Menu</button>
</header>
<main id="home"><img hidden id="campaign" src="assets/shoot.jpg" alt="">
<section id="showcase" aria-label="Interactive studio showcase">
<div class="wrap">
<div class="stage">
<div id="copy" aria-live="polite"><small><i></i><span id="eyebrow">Independent creative studio · UK</span></small>
<h1 id="headline">We shoot.<br>We post.<br><em>You grow.</em></h1>
<p id="intro">Photography & film, social media and digital tools for independent businesses across the UK.</p>
<div class="actions"><a class="btn orange" href="#quote">Build my quote ↗</a><a id="explore" class="line" href="#work">See 3D work ↓</a></div></div>
<div class="art">
<div class="orbit"></div><div class="orbit second"></div>
<img id="still" src="assets/scene0.png" alt="Pixelbridge Studio bridge monogram">
<img hidden alt="" id="fallback0" src="assets/scene0.png"><img hidden alt="" id="fallback1" src="assets/scene1.png"><img hidden alt="" id="fallback2" src="assets/scene2.png"><img hidden alt="" id="fallback3" src="assets/scene3.png"><img hidden alt="" id="fallback4" src="assets/scene4.png"><img hidden alt="" id="fallback5" src="assets/scene5.png"><canvas id="model" aria-label="Interactive 3D model. Drag horizontally or use arrow keys to rotate." tabindex="0"></canvas>
<div class="model-tools"><button id="rotate" type="button" hidden>↻ Reset view</button><button id="pause" type="button" hidden>Pause motion</button></div>
</div></div>
<div class="controls">
<div id="tabs" role="group" aria-label="Choose a scene">
<button aria-pressed="true">Studio</button><button>Social</button><button>Photo</button><button>Film</button><button>Web</button><button>EPOS</button>
<span id="underline"></span></div>
<div class="step"><small id="count">01 / 06</small><button aria-label="Previous scene">←</button><button aria-label="Next scene">→</button></div>
</div></div></section>
<section class="wrap block" id="services"><small>01 / Services</small><h2>What we do.</h2>
<div class="grid services">
<article><h3>Photography & film</h3><p>We plan a shot list, visit your premises and capture your products, people and process in photos and short videos.</p></article>
<article><h3>Social media</h3><p>We edit reels, write captions and schedule posts. Each month we review which posts led to enquiries.</p></article>
<article><h3>Local advertising</h3><p>Reach people nearby with campaigns for launches, special offers and quieter days. Ad spend is separate.</p></article>
<article><h3>Websites</h3><p>Mobile-friendly business sites with clear menus, contact forms and links to your booking or ordering service.</p></article>
</div></section>
<section id="work" aria-label="Creative work, scroll to explore">
<div class="screen" data-shot="0">
<div class="wrap reel">
<div class="reel-top"><small>Pixelbridge / Motion studies</small><a href="#after-work">Skip showcase ↓</a></div>
<div class="frame">
<div class="story-copy"><small id="take">01 / Photography</small><h2 id="caption">Behind<br><em>the lens.</em></h2><p id="story-text">From the first test shot to the final edit, we capture the details that make a dish yours.</p></div>
<div class="visual"><div class="halo"></div><img id="poster" alt="Camera" src="assets/scene2.png"><img id="still0" hidden alt="" src="assets/scene2.png"><img id="still1" hidden alt="" src="assets/dish1.png"><img id="still2" hidden alt="" src="assets/dish2.png"><img id="still3" hidden alt="" src="assets/dish3.png"><img id="still4" hidden alt="" src="assets/scene1.png"><img id="still5" hidden alt="" src="assets/scene4.png"><img id="still6" hidden alt="" src="assets/scene5.png"><canvas aria-hidden="true" id="food" hidden></canvas></div>
</div>
<div class="story-nav"><div id="chapters" role="group" aria-label="Jump to a scene">
<button>Camera</button><button>Bowl</button><button>Pizza</button><button>Dessert</button><button>Social</button><button>Web</button><button>EPOS</button>
</div><div class="rail"><span></span></div><div class="row-end"><small>Scroll to play · Swipe to switch</small><button aria-label="Previous shot">←</button><button aria-label="Next shot">→</button></div></div>
</div></div>
</section>
<div id="after-work"></div>
<form method="post" id="enquiry"><?php token(); ?><input type="hidden" name="version" value="<?= $version ?>"><input name="website" hidden tabindex="-1" autocomplete="off"><section class="dark" id="epos"><div class="wrap block"><small>02 / EPOS products & services</small><h2>At the till.</h2>
<p>Opening a shop or replacing a till? Tell us how you take orders and we’ll help you choose a setup.</p>
<div id="products"><?php optionsFor(['epos']); ?></div>
<p>Unpriced hardware, software licences and payment processing are quoted separately. Selecting a product adds it to your enquiry.</p>
<a class="btn orange" href="#quote">Estimate setup costs ↓</a></div></section>
<section class="wrap block grid" id="about"><div><small>03 / About us</small><h2>Meet the studio.</h2>
<p>At Pixelbridge Studio, our photographers, designers and developers work directly with independent businesses. Show us your busiest hour, your signature dish or the detail your customers love. That’s where we start filming.</p></div><a href="#work" class="watch">Explore the 3D showcase ↗</a></section>
<section id="quote"><div class="wrap block"><small>04 / Estimate</small><h2>Build your quote.</h2>
<p>Choose a monthly plan or just select the extras you need. These are indicative prices, subject to a written quote.</p>
<div class="grid"><div id="choices"><h3>Social plans</h3><label class="row"><input type="radio" name="plan" value="0" checked> No monthly plan</label><?php optionsFor(['plan']); ?><h3>Extras</h3><?php optionsFor(['once','monthly']); ?></div><article class="total"><h3>Your estimate</h3><div id="summary" aria-live="polite"></div>
<p>Excludes travel, ad spend, unpriced hardware, hosting and third-party fees. We’ll confirm any applicable VAT in your final quote.</p>
<a href="#contact" class="btn" id="attach">Request this quote ↓</a> <button type="button" id="reset">Reset</button></article></div></div></section>
<section class="wrap block grid" id="contact"><div><small>05 / Contact</small><h2>Let’s talk.</h2><p>Tell our team about your business, your town and what you’d like help with.</p><?php if(isset($_SESSION['received'])){echo '<p class="notice" role="status">Thanks! We received enquiry #'.h($_SESSION['received']).'. Our team will respond by email.</p>';unset($_SESSION['received']);} ?></div>
<div><label>Your name<input name="person" required maxlength="90" autocomplete="name"></label>
<label>Email<input name="email" type="email" required maxlength="150" autocomplete="email"></label>
<label>Business and town<input name="business" required maxlength="160"></label>
<label>Message<textarea name="message" rows="4" required maxlength="2000"></textarea></label>
<label class="row"><input type="checkbox" name="include" id="include">Include my estimate and EPOS selections</label>
<p id="preview"></p><p>We use your details to respond to your enquiry. Please leave out payment details and passwords.</p>
<button class="btn orange" id="send">Send enquiry</button>
<div id="status" role="status"></div><textarea id="draft" aria-label="Enquiry to copy" rows="9" readonly hidden></textarea></div></section></form>
</main><footer class="wrap"><img src="assets/icon.png" alt="" width="40"> © Pixelbridge Studio <a href="#home">Back to top ↑</a></footer></body></html>

<?php 
// if the url field is empty 
if(isset($_POST['url']) && $_POST['url'] == ''){
     // then send the form to your email
    $fName = $_POST['ContactSystemV2Form$ITM0$FirstName'];
    $lName = $_POST['ContactSystemV2Form$ITM0$LastName'];
    $email = $_POST['ContactSystemV2Form$ITM0$EmailAddress'];
    $phone = $_POST['ContactSystemV2Form$ITM0$Phone'];
    $formMessage = $_POST['ContactSystemV2Form$ITM0$Message'];
    $existingCustomer = $_POST['ContactSystemV2Form$ITM0$LeadTypeID'];
    $to      = 'office@mypipeworx.com';
    $subject = 'Pipeworx Contact Form';

if ($existingCustomer == 1)
    $message = "A POTENTIAL NEW  CUSTOMER is trying to reach you.";
if ($existingCustomer == 11)
    $message = "An EXISTING CUSTOMER is trying to reach you.";
if ($existingCustomer == 13)
    $message = "Someone is trying to reach you.";

    $message .= " \n\n $fName $lName \n$email\n$phone \n\n$formMessage";
    $headers = 'From: webmaster@mypipworx.com' . "\r\n" .
    'Reply-To: noreply@mypipeworx.com' . "\r\n" .
    'Bcc: jmlaudate@gmail.com' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();

    $arr = array(
        "SEO",
        "horny",
        "fuck",
        "cum",
        "take-off",
        "click here",
        "estimator",
        "DMCA",
        "google rank"
    );

    $to      = 'office@mypipeworx.com';

    foreach($arr as $a) {
        if (stripos($formMessage,$a) !== false) {
            $to      = 'jmlaudate@gmail.com';
        }
    }
mail($to, $subject, $message, $headers);
} 
// otherwise, let the spammer think that they got their message through
?>
<!DOCTYPE html>
<html lang="en" data-anim="1" data-prlx="1" data-i="x37dc20xp4z" data-is="3t2mnl1dhpq" data-gmap="AIzaSyBCw69Xz9NPqWROO4efGbR0BNMXjppAM8o" data-sa="%2B0uUKEQXdIB3mea7xkUsyv8w4le%2FWDgqs%2BPNSMjiJjKHeIfu0Z3u3tu%2ByJSkJ1D9AM2%2FPiXg7c3Uu0mdb%2F5Vp6W36R9evYfr46UrXIQyNkyo3rhG%2BSAWzgQu5qNU4sWFC%2Ff%2FKjL0FwRVuxHJwxiEHSD22CZ9Adg5U1KkvrgyhiP8OIWs">

<!-- Mirrored from www.mypipeworx.com/contact-us/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 28 Jan 2022 22:36:40 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
	<title>Contact Us | Pipeworx Plumbing in Sanford</title>
	<link rel="canonical" href="index.html"/>
	<meta content="text/html; charset=utf-8" http-equiv="Content-Type"/>
	<meta content="initial-scale=1" name="viewport"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
	<meta name="description" content="When you need help with your residential or commercial plumbing system, call Sanford’s resident plumbing experts at Pipeworx Plumbing We’re available 24/7!"/>
	<meta property="og:type" content="website"/>
	<meta property="og:site_name" content="Pipeworx Plumbing Inc."/>
	<meta property="og:url" content="index.html"/>
	<meta property="og:image" content="../assets/Social-Share.jpg"/>
	<meta name="twitter:card" content="summary_large_image"/>
	<meta name="twitter:image" content="../assets/Social-Share.jpg"/>
	<meta property="article:publisher" content="https://www.facebook.com/PipeworxPlumbing/"/>
	<meta name="google-site-verification" content="gZ0lttjHeGk4rdQtnnxMcTADe3ekk0odg82FbY7hnbw"/>
	<meta name="msvalidate.01" content="7AE12AD97D223B2E0F2F1C55CCB68BBC"/>
	<link rel="stylesheet" type="text/css" href="../cms/includes/olodb9j_11n.2110181655284.css" data-require='["cms","cms-behave"]'/>
</head>
<body data-config="ism212kk.j3b">
	<header id="HeaderZone"><nav class="accessibility-options v1 dark-bg transparent-bg bg-box-like" id="AccessibilityOptionsV1" data-action="panel" data-showhide="true">
	
	
	
	<style>
		.accessibility-options {
			display: none;
		}
	</style>
	<svg viewBox="0 0 36 36" class="floater" title="Open the accessibility options menu" tabindex="0" data-action="open" data-role="btn" data-type="open"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility"></use></svg>
	<ul class="accessibility-menu bg-box" data-accessibility-menu="true" data-role="panel">
		<li>
			<button class="full flex-middle btn-color-hover" title="Close the accessibility options menu" data-role="btn" data-type="close">
				<svg viewBox="0 0 36 36" class="accessibility-icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility_hide"></use></svg> 
				Close
			</button>
		</li>
		<li>
			<button class="full flex-middle btn-color-hover" data-action="content">
				<svg viewBox="0 0 36 36" class="accessibility-icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility_skip_to_co"></use></svg> 
				Skip to Content
			</button>
		</li>
		<li>
			<button class="full flex-middle btn-color-hover" data-action="highContrast">
				<svg viewBox="0 0 36 36" class="accessibility-icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility_high_contr"></use></svg>
				High Contrast
			</button>
		</li>
		<li>
			<button class="full flex-middle btn-color-hover" data-action="largeText">
				<svg viewBox="0 0 36 36" class="accessibility-icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility_text_size"></use></svg> 
				Increase Text Size
			</button>
		</li>
		<li>
			<button class="full flex-middle btn-color-hover" data-action="clear">
				<svg viewBox="0 0 36 36" class="accessibility-icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.36.svg#accessibility_clear_all"></use></svg> 
				Clear All
			</button>
		</li>
	</ul>
</nav><div class="header v6 show light-bg transparent-bg bg-box-none" id="HeaderV6" universal_="true">
	
	
	
	
	<a name="SiteTop"></a>
	<div class="nav-bar flex-middle-between-block-800 center-800" id="HeaderV6TopNavigation">
		<a class="top-logo fit side-padding-small vertical-padding-tiny flex-middle-center center-800 max-logo" href="../index.html">
			<img class="dark-logo" alt="Pipeworx Plumbing" title="Pipeworx Plumbing" src="../images/logos/Logo.png">
			<img class="light-logo" alt="Pipeworx Plumbing" title="Pipeworx Plumbing" src="../images/logos/Logo2.png">
		</a>
		<a class="ninja phone-link phone-number-style vertical-padding-tiny" href="tel:9199308083" id="HeaderV6_1" data-replace-href="tel:{F:Tel:Cookie:PPCP1/9199308083}"><span id="HeaderV6_2" data-process="replace" >919-775-1019</span></a>
		<button class="menu-btn desktop hide-800 btn-colors" title="Main Menu" aria-label="Main Menu" data-role="btn">
			<span></span>
			<span></span>
			<span></span>
		</button>
		<nav class="top-nav no-shadow side-padding-small vertical-padding auto stretch hide-1024 flex-">
			<ul class="flex- auto" role="menubar" aria-label="Top Navigation">
				<li class=" flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="../index.html" target="">
						Home
					</a>
					
				</li><li class=" flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="../about/index.html" target="">
						About
					</a>
					
						<ul class="fly-nav ui-scroll bg-box unlike-bg" role="menu">
							<li class="" role="menuitem">
								<a class="btn-color-hover" href="../about/the-pipeworx-difference/index.html" target="">The Pipeworx Difference</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../about/coupons/index.html" target="">Coupons</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../about/careers/index.html" target="">Careers</a>
							</li>
						</ul>
					
				</li><li class=" flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="../plumbing-services/index.html" target="">
						Plumbing Services
					</a>
					
						<ul class="fly-nav ui-scroll bg-box unlike-bg" role="menu">
							<li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/water-drain-line-repairs-replacements/index.html" target="">Water Drain Line Repairs & Replacements</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/fixture-faucet-repairs-replacements/index.html" target="">Fixture Faucet Repairs & Replacements</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/drain-cleaning-repairs/index.html" target="">Drain Cleaning & Repairs</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/remodeling-service/index.html" target="">Remodeling Service</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/sewer-line-services/index.html" target="">Sewer Line Services</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/water-treatment-system/index.html" target="">Water Treatment System</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/sewer-camera-inspection/index.html" target="">Sewer Camera Inspection</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/backflow-testing-repair-installation/index.html" target="">Backflow Testing Repair Installation</a>
							</li><li class="" role="menuitem">
								<a class="btn-color-hover" href="../plumbing-services/tankless-water-heaters/index.html" target="">Tankless Water Heaters</a>
							</li>
						</ul>
					
				</li><li class=" flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="../commercial-plumbing/index.html" target="">
						Commercial Plumbing
					</a>
					
				</li><li class=" flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="../reviews/index.html" target="">
						Reviews
					</a>
					
				</li><li class="selected flex-block-1024 auto relative" role="menuitem">
					<a class="flex-middle-center-block-1024 auto center-1024" href="index.html" target="">
						Contact Us
					</a>
					
				</li>
			</ul>
			<a class="search-link btn-colors flex-center-middle-inline hide-1280" href="../site-search/index.html" title="Search Our Site" aria-label="Search Our Site"><svg viewBox="0 0 24 24" title="Search Icon"><use data-href="/cms/svg/site/3t2mnl1dhpq.24.svg#search"></use></svg></a>
		</nav>
		<div class="side-padding-small hide-1024 text-center" id="HeaderV6Content">
			
				<strong class="phone-tagline title-font title-color-5 hide-1440">Call Our Team Today!</strong>
			
			<a class="phone-link phone-number-style" href="tel:9199308083" id="HeaderV6_3" data-replace-href="tel:{F:Tel:Cookie:PPCP1/9199308083}"><span id="HeaderV6_4" data-process="replace" >919-775-1019</span></a>
		</div>
	</div>
	<div class="nav-box bg-box flex-block-800" data-role="panel">
		<nav class="half flex- auto side-padding-medium vertical-padding-large">
			<div class="auto nav relative ui-scroll el-tab-box">
				<ul role="menubar" aria-label="Top Navigation" id="HeaderV6MobileNavigation">
					<li class="    relative" role="menuitem">
						<a href="../index.html" class="title-style-4 title-color-4" target="">
							Home
						</a>
						
					</li><li class="top-margin-small   flex-middle-wrap relative" role="menuitem">
						<a href="../about/index.html" class="title-style-4 title-color-4" target="">
							About
						</a>
						
							<svg class="site-arrow el-tab relative" title="Open child menu of About">
								<use href="../includes/flair.svg#arrow-down"></use>
							</svg>
							<ul class="full bg-box like-bg no-shadow vertical-padding-tiny top-margin-tiny el-panel sliding" style="display: none;" role="menu">
								<li class="" role="menuitem">
									<a class="btn-color-hover" href="../about/the-pipeworx-difference/index.html" target="">The Pipeworx Difference</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../about/coupons/index.html" target="">Coupons</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../about/careers/index.html" target="">Careers</a>
								</li>
							</ul>
						
					</li><li class="top-margin-small   flex-middle-wrap relative" role="menuitem">
						<a href="../plumbing-services/index.html" class="title-style-4 title-color-4" target="">
							Plumbing Services
						</a>
						
							<svg class="site-arrow el-tab relative" title="Open child menu of Plumbing Services">
								<use href="../includes/flair.svg#arrow-down"></use>
							</svg>
							<ul class="full bg-box like-bg no-shadow vertical-padding-tiny top-margin-tiny el-panel sliding" style="display: none;" role="menu">
								<li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/water-drain-line-repairs-replacements/index.html" target="">Water Drain Line Repairs & Replacements</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/fixture-faucet-repairs-replacements/index.html" target="">Fixture Faucet Repairs & Replacements</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/drain-cleaning-repairs/index.html" target="">Drain Cleaning & Repairs</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/remodeling-service/index.html" target="">Remodeling Service</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/sewer-line-services/index.html" target="">Sewer Line Services</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/water-treatment-system/index.html" target="">Water Treatment System</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/sewer-camera-inspection/index.html" target="">Sewer Camera Inspection</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/backflow-testing-repair-installation/index.html" target="">Backflow Testing Repair Installation</a>
								</li><li class="" role="menuitem">
									<a class="btn-color-hover" href="../plumbing-services/tankless-water-heaters/index.html" target="">Tankless Water Heaters</a>
								</li>
							</ul>
						
					</li><li class="top-margin-small    relative" role="menuitem">
						<a href="../commercial-plumbing/index.html" class="title-style-4 title-color-4" target="">
							Commercial Plumbing
						</a>
						
					</li><li class="top-margin-small    relative" role="menuitem">
						<a href="../reviews/index.html" class="title-style-4 title-color-4" target="">
							Reviews
						</a>
						
					</li><li class="top-margin-small  selected  relative" role="menuitem">
						<a href="index.html" class="title-style-4 title-color-4" target="">
							Contact Us
						</a>
						
					</li>
				</ul>
			</div>
		</nav>
		<div class="half bg-box like-bg side-padding-medium vertical-padding-large business-info">
			<div id="HeaderV6LocationInfo" class="ui-repeater">
				
				<div data-item="nr" data-key="">
					<span class="title-style-4">Address</span>
					
						<p class="no-top-margin no-bottom-margin">
							104 McNeill Rd
							<br> Sanford, NC 27330
						</p>
						
							<a class="flex-middle color-swap" rel="nofollow noopener" target="_blank" href="https://www.google.com/maps?cid=8318856417672629797"><svg viewBox="0 0 24 24" class="blk margin-right-small" title="Map pin" aria-label="Map pin"><use data-href="../cms/svg/site/3t2mnl1dhpq.24.svg#location_pin"></use></svg> <span>Map & Directions</span></a>
						
						
					
					<span id="HeaderV6LocationInfo_NUL0_HeaderV6_5" data-process="if" style="display:none" field="{Cookie:PPCP1/9199308083}">
						<a class="flex-middle" href="tel:919-775-1019" id="HeaderV6_6" <svg viewBox="0 0 24 24" class="blk margin-right-small" title="Phone" aria-label="Phone"><use data-href="../cms/svg/site/3t2mnl1dhpq.24.svg#phone"></use></svg><span id="HeaderV6_7" data-process="replace" >919-775-1019</span></a>
					</span>
					<span id="HeaderV6LocationInfo_NUL0_HeaderV6_8" data-process="if" style="display:none" field="{Cookie:PPCP2/}">
						<a class="flex-middle" href="tel:" id="HeaderV6_9" data-replace-href="tel:{F:P3:Cookie:PPCP2/}"><svg viewBox="0 0 24 24" class="blk margin-right-small" title="Phone" aria-label="Phone"><use data-href="../cms/svg/site/3t2mnl1dhpq.24.svg#phone"></use></svg><span id="HeaderV6_10" data-process="replace" data-replace="{F:P3:Cookie:PPCP2/}"></span></a>
					</span>
				</div>
			</div>
			<nav class="social-media top-margin-large ui-repeater" id="HeaderV6Social">
				<strong class="title-style-4 bottom-margin-tiny">Follow Us</strong>
				<ul class="flex-grid-small-wrap">
					<li class="fit" data-item="i" data-key="63724">
						<a class="btn-colors social-link" href="https://www.facebook.com/PipeworxPlumbing/" title="Facebook" target="_blank" rel="nofollow noopener">
							
							<svg viewBox="0 0 36 36"><use data-href="../cms/svg/admin/uz818i8pmh7.36.svg#facebook"></use></svg>
						</a>
					</li><li class="fit" data-item="i" data-key="63725">
						<a class="btn-colors social-link" href="https://www.yelp.com/biz/pipeworx-plumbing-sanford" title="Yelp" target="_blank" rel="nofollow noopener">
							
							<svg viewBox="0 0 36 36"><use data-href="../cms/svg/admin/uz818i8pmh7.36.svg#yelp"></use></svg>
						</a>
					</li>
				</ul>
			</nav>
			<div class="top-margin-large">
				<a class="btn v1" href="../site-search/index.html">Search Our Site</a>
			</div>
		</div>
	</div>
	<button class="menu-btn mobile btn-colors" title="Main Menu" aria-label="Main Menu" data-role="btn">
		<span></span>
		<span></span>
		<span></span>
	</button>
</div>
<script id="Process_HeaderV6" type="text/javascript" style="display:none;">window.Process&&Process.Page(['Process_HeaderV6','HeaderV6_1','HeaderV6_2','HeaderV6_3','HeaderV6_4','HeaderV6LocationInfo_NUL0_HeaderV6_5','HeaderV6_6','HeaderV6_7','HeaderV6LocationInfo_NUL0_HeaderV6_8','HeaderV6_9','HeaderV6_10']);</script>
</header>
	<main id="MainZone">
<form id="Form_ContactSystemV2" method="post" enctype="multipart/form-data" action="contact.php">
<input type="hidden" name="_m_" value="ContactSystemV2">
<section class="contact-system v1 light-bg text-center col-50-50 items-touching bg-box-unlike svg-deco-bottom-wave-2 svg-deco-bottom-wave-2" id="ContactSystemV2" data-onvisible="show">
	
	
	
	
		
	<div class="main thin text-align">
		<header class="no-pad bottom-margin-tiny center-800" id="ContactSystemV2Header">
			<h1>THANK YOU</h1>
			<svg class="header-flair" role="presentation"><use href="../includes/flair.svg#header"></use></svg>
		</header>
		
	</div>	
	<div class="main top-margin-small">
		<div class="flex-auto-responsive-margined flex-direction align-items item-widths item-spacing"> 
			<div class="bg-box side-padding-small vertical-padding-small under-item border-radius ui-repeater" id="ContactSystemV2Form">
					<div class="flair-border" data-item="i" data-key="">
						<span class="flair-1"></span>
						<span class="flair-2"></span>
						<div class="overlap-padding">
<fieldset>One of our team members will contact you as quickly as possible!</fieldset
	
							<input id="ContactSystemV2Form_ITM0_FFD6" type="hidden" class="ui-cms-input" name="ContactSystemV2Form$ITM0$FFD6" value>
						</div>
					</div>	
				</div>
			<div class="map-container over-item relative border-radius">
				<div class="imap" data-zoom="14" data-map='{"draggable":false,"scrollwheel":false,"zoomControl":false}' data-autopin="true" data-icon="/images/brand/map-pin.png" data-address="104 McNeill Rd, , Sanford, NC 27330"></div>
				<span>
					<div class="location-pop bg-box unlike-bg pseudo-before flex-column-center active">
						<p>
							104 McNeill Rd
							<br> Sanford, NC 27330
						</p>
						<ul class="relative">
							<span id="ContactSystemV2_1" data-process="if" style="display:none" field="{Cookie:PPCP1/9199308083}">
								<li class="flex-middle">
									<svg viewBox="0 0 36 36" class="fit" title="Phone Icon" role="presentation"><use data-href="../cms/svg/site/3t2mnl1dhpq.36.svg#phone"></use></svg>
									<span><span id="ContactSystemV2_2" >919-775-1019</span></span>
								</li>
							</span>
							
								<li class="flex-middle">
									<svg viewBox="0 0 36 36" class="fit" title="Directions Arrow Icon" role="presentation"><use data-href="../cms/svg/site/3t2mnl1dhpq.36.svg#directions"></use></svg>
									<a rel="nofollow noopener" target="_blank" href="https://www.google.com/maps?cid=8318856417672629797">Map &amp; Directions [+]</a>
								</li>
							
							
						</ul>
					</div>
				</span>
			</div>
		</div>
	</div>
</section>
</form>
<script id="Process_ContactSystemV2" type="text/javascript" style="display:none;">window.Process&&Process.Page(['Process_ContactSystemV2','ContactSystemV2_1','ContactSystemV2_2']);</script>
</main>
	<footer id="FooterZone"><section class="footer v3 dark-bg bg-image" id="FooterV3" universal_="true">
	
	
	<picture class="img-bg bg-position" role="presentation" data-role="picture">
		<source media="(max-width: 500px)" srcset="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAAAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" data-src="/assets/footers/footer-v3-bg-mobile.jpg"/>
		<img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAAAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" loading="lazy" alt="" title="" data-src="/assets/footers/footer-v3-bg.jpg">
	</picture>
	<div class="main">
		<div class="footer-info flex-block-1024-margined-auto-responsive">
			<div class="three-fifths flex-spaced-between-margined-auto-responsive" itemscope="" itemtype="http://schema.org/Plumber">
				<div class="schema-info text-center two-fifths">
					<div class="business-info bottom-margin-tiny">
						<img class="dark-logo bottom-logo" loading="lazy" style="margin-left: auto; margin-right: auto;" alt="Pipeworx Plumbing" title="Pipeworx Plumbing" data-src="../images/logos/Logo.png">
						<img class="light-logo bottom-logo" loading="lazy" style="margin-left: auto; margin-right: auto;" alt="Pipeworx Plumbing" title="Pipeworx Plumbing" data-src="../images/logos/Logo2.png">
						<meta itemprop="name" content="Pipeworx Plumbing"/>
						<meta itemprop="description" content="Sanford Plumbers"/>
						<meta itemprop="url" content="../index.html"/>
						
							<meta itemprop="image" content="../images/logos/Logo.png"/>
						
						
					</div>
					<div id="FooterV3SitePhoneHeader">
						<strong class="title-style-5 title-color-5"></strong>
					</div>
					<a class="phone-link phone-number-style" href="tel:919-775-1019" id="FooterV3_1" ><span itemprop="telephone"><span id="FooterV3_2" >919-775-1019</span></span></a>
					<span id="FooterV3_3" data-process="if" style="display:none" field="{Cookie:PPCP2/}">
						<br>
						<div id="FooterV3LocalPhoneHeader">
							<strong class="title-style-5 title-color-5"></strong>
						</div>
						<a class="phone-link phone-number-style" href="tel:" id="FooterV3_4" data-replace-href="tel:{F:P3:Cookie:PPCP2/}"><span itemprop="telephone"><span id="FooterV3_5" data-process="replace" data-replace="{F:P3:Cookie:PPCP2/}"></span></span></a>
					</span>
					<div id="FooterV3OptionalBadge">
						
					</div>
				</div>
				<div class="location-info two-fifths center-800">
					<div id="FooterV3LocationHeader">
						<strong class="title-style-5 title-color-5 bottom-margin-tiny">Local Office</strong>
					</div>
					<p class="no-top-margin no-bottom-margin" itemprop="address" itemscope="" itemtype="http://schema.org/PostalAddress">
						<span itemprop="streetAddress">
							104 McNeill Rd
							
						</span>
						<br>
						<span itemprop="addressLocality">Sanford</span>,
						<span itemprop="addressRegion">NC </span>
						<span itemprop="postalCode">27330</span><br>
						
							<a rel="nofollow noopener" target="_blank" href="https://www.google.com/maps?cid=8318856417672629797">Map &amp; Directions [+]</a>	
							
						
					</p>
				</div>
			</div>
			<div class="two-fifths flex-spaced-between-margined-auto-responsive">
				<nav class="footer-nav center-1024 half" id="FooterV3Links">
					<div class="bottom-margin-tiny" id="FooterV3LinksHeader">
						<strong class="title-style-5 title-color-5">Quick Links</strong>
					</div>
					<ul role="menu" aria-label="Footer Navigation">
						<li role="menuitem">
							<a href="../index.html" target="">Home</a>
						</li><li role="menuitem">
							<a href="../our-service-areas/index.html" target="">Our Service Areas</a>
						</li><li role="menuitem">
							<a href="index.html" target="">Contact Us</a>
						</li><li role="menuitem">
							<a href="../site-map/index.html" target="">Site Map</a>
						</li><li role="menuitem">
							<a href="../privacy-policy/index.html" target="">Privacy Policy</a>
						</li>
					</ul>
				</nav>
				<div class="half center-800">
					<div class="center-800 ui-repeater" maxresults="8" id="FooterV3Social">	
						<div id="FooterV3SocialHeader">
							<strong class="title-style-5 title-color-5 bottom-margin-tiny">Follow Us</strong>
						</div>
						<ul class="flex-grid-small-wrap text-align">
							<li class="fit" data-item="i" data-key="63724">
								<a class="btn-colors social-link" href="https://www.facebook.com/PipeworxPlumbing/" title="Facebook" aria-label="Facebook" target="_blank" rel="noopener">
									
									<svg viewBox="0 0 36 36"><use data-href="../cms/svg/admin/uz818i8pmh7.36.svg#facebook"></use></svg>
								</a>
							</li><li class="fit" data-item="i" data-key="63725">
								<a class="btn-colors social-link" href="https://www.yelp.com/biz/pipeworx-plumbing-sanford" title="Yelp" aria-label="Yelp" target="_blank" rel="noopener">
									
									<svg viewBox="0 0 36 36"><use data-href="../cms/svg/admin/uz818i8pmh7.36.svg#yelp"></use></svg>
								</a>
							</li>
						</ul>
					</div>	
					
				</div>
			</div>
		</div>
	</div>
</section>
<script id="Process_FooterV3" type="text/javascript" style="display:none;">window.Process&&Process.Page(['Process_FooterV3','FooterV3_1','FooterV3_2','FooterV3_3','FooterV3_4','FooterV3_5']);</script>
<section class="scorpion-footer light-bg tiny-padding" id="HSScorpionFooter" universal_="true">
	
	<div class="main">
		<div class="flex-middle-spaced-between">
			<small class="info" id="HSScorpionFooterDisclaimer">
				
					<div>License #31056</div>
				
				<p>&copy; 2022 All Rights Reserved.</p>
			</small>
		</div>
	</div>
</section></footer>

<script type="text/javascript">rrequire('m/site-header',function(){$('#HeaderV6TopNavigation').siteHeader();});</script>
<script type="text/javascript">rrequire('form',function(){$('#Form_ContactSystemV2').html5form();});</script>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KLKSMTW" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<script type="text/javascript" src="../cms/includes/8ca648qgm4e.2110041216451.js" defer data-require='["sa"]'></script>
</body>

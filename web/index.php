<?php
header('Content-Type: text/html; charset=utf-8');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; script-src 'none'; connect-src 'none'; form-action 'none'; frame-ancestors 'none'; base-uri 'none'");
header('X-Content-Type-Options: nosniff');
foreach (['path', 'file', 'page', 'include'] as $traversalParameter) {
    if (!array_key_exists($traversalParameter, $_GET)) {
        continue;
    }

    header('Content-Type: text/plain; charset=utf-8');
    header('X-Lab-Only: synthetic-fixture');
    http_response_code(403);
    header('X-Lab-Protection: sensitive-demo-data-global-deny');
    echo "LAB_ONLY=TRUE\nSynthetic fixture access is disabled on this VM.\n";
    exit;
}
?>
<!DOCTYPE html>

<!--[if IE 9 ]> <html lang="en-US" class="ie9 loading-site no-js"> <![endif]-->
<!--[if IE 8 ]> <html lang="en-US" class="ie8 loading-site no-js"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="loading-site no-js" lang="en-US"> <!--<![endif]-->
<head>
<meta charset="utf-8"/>



<meta content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" name="robots"/>
<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport"/>
<!-- This site is optimized with the Yoast SEO plugin v19.13 - https://yoast.com/wordpress/plugins/seo/ -->
<title>Ph.D. Tran Hoang Hai - SOICT</title>

<meta content="en_US" property="og:locale"/>
<meta content="article" property="og:type"/>
<meta content="Ph.D. Tran Hoang Hai - SOICT" property="og:title"/>
<meta content="     " property="og:description"/>
<meta content="https://soict.hust.edu.vn/en/ph-d-tran-hoang-hai.html" property="og:url"/>
<meta content="SOICT" property="og:site_name"/>
<meta content="2022-03-14T17:46:20+00:00" property="article:modified_time"/>
<meta content="https://soict.hust.edu.vn/en/wp-content/uploads/2017/03/000380.jpg" property="og:image"/>
<meta content="450" property="og:image:width"/>
<meta content="674" property="og:image:height"/>
<meta content="image/jpeg" property="og:image:type"/>
<meta content="summary_large_image" name="twitter:card"/>
<meta content="Est. reading time" name="twitter:label1"/>
<meta content="2 minutes" name="twitter:data1"/>

<!-- / Yoast SEO plugin. -->





<style type="text/css">
img.wp-smiley,
img.emoji {
	display: inline !important;
	border: none !important;
	box-shadow: none !important;
	height: 1em !important;
	width: 1em !important;
	margin: 0 0.07em !important;
	vertical-align: -0.1em !important;
	background: none !important;
	padding: 0 !important;
}
</style>
<style id="wp-block-library-inline-css" type="text/css">
:root{--wp-admin-theme-color:#007cba;--wp-admin-theme-color--rgb:0,124,186;--wp-admin-theme-color-darker-10:#006ba1;--wp-admin-theme-color-darker-10--rgb:0,107,161;--wp-admin-theme-color-darker-20:#005a87;--wp-admin-theme-color-darker-20--rgb:0,90,135;--wp-admin-border-width-focus:2px}@media (-webkit-min-device-pixel-ratio:2),(min-resolution:192dpi){:root{--wp-admin-border-width-focus:1.5px}}:root{--wp--preset--font-size--normal:16px;--wp--preset--font-size--huge:42px}:root .has-very-light-gray-background-color{background-color:#eee}:root .has-very-dark-gray-background-color{background-color:#313131}:root .has-very-light-gray-color{color:#eee}:root .has-very-dark-gray-color{color:#313131}:root .has-vivid-green-cyan-to-vivid-cyan-blue-gradient-background{background:linear-gradient(135deg,#00d084,#0693e3)}:root .has-purple-crush-gradient-background{background:linear-gradient(135deg,#34e2e4,#4721fb 50%,#ab1dfe)}:root .has-hazy-dawn-gradient-background{background:linear-gradient(135deg,#faaca8,#dad0ec)}:root .has-subdued-olive-gradient-background{background:linear-gradient(135deg,#fafae1,#67a671)}:root .has-atomic-cream-gradient-background{background:linear-gradient(135deg,#fdd79a,#004a59)}:root .has-nightshade-gradient-background{background:linear-gradient(135deg,#330968,#31cdcf)}:root .has-midnight-gradient-background{background:linear-gradient(135deg,#020381,#2874fc)}.has-regular-font-size{font-size:1em}.has-larger-font-size{font-size:2.625em}.has-normal-font-size{font-size:var(--wp--preset--font-size--normal)}.has-huge-font-size{font-size:var(--wp--preset--font-size--huge)}.has-text-align-center{text-align:center}.has-text-align-left{text-align:left}.has-text-align-right{text-align:right}#end-resizable-editor-section{display:none}.aligncenter{clear:both}.items-justified-left{justify-content:flex-start}.items-justified-center{justify-content:center}.items-justified-right{justify-content:flex-end}.items-justified-space-between{justify-content:space-between}.screen-reader-text{border:0;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}.screen-reader-text:focus{background-color:#ddd;clip:auto!important;-webkit-clip-path:none;clip-path:none;color:#444;display:block;font-size:1em;height:auto;left:5px;line-height:normal;padding:15px 23px 14px;text-decoration:none;top:5px;width:auto;z-index:100000}html :where(img[class*=wp-image-]){height:auto;max-width:100%}
</style>
<link href="/assets/soict/a656dcf3063b6e6f.css" id="contact-form-7-css" media="all" rel="stylesheet" type="text/css"/>
<link href="/assets/soict/1fb0e0ec441a2f4e.css" id="flatsome-main-css" media="all" rel="stylesheet" type="text/css"/>
<style id="flatsome-main-inline-css" type="text/css">
@font-face {
				font-family: "fl-icons";
				font-display: block;
				src: url("/assets/soict/598efe32371b6074.eot");
				src:
					url("/assets/soict/5548313328693135.eot") format("embedded-opentype"),
					url("/assets/soict/27fd7041d5c76e12.woff2") format("woff2"),
					url("/assets/soict/1cdacd0db93a0704.ttf") format("truetype"),
					url("/assets/soict/4e10906a09ea5308.woff") format("woff"),
					url("/assets/soict/2e5c18a0c257e53f.svg") format("svg");
			}
</style>
<link href="/assets/soict/5669f502bb5b9a75.css" id="flatsome-style-css" media="all" rel="stylesheet" type="text/css"/>





<meta content="WordPress 5.9.21" name="generator"/>



<style>.bg{opacity: 0; transition: opacity 1s; -webkit-transition: opacity 1s;} .bg-loaded{opacity: 1;}</style><!--[if IE]><link rel="stylesheet" type="text/css" href="https://soict.hust.edu.vn/en/wp-content/themes/flatsome/assets/css/ie-fallback.css"><script src="//cdnjs.cloudflare.com/ajax/libs/html5shiv/3.6.1/html5shiv.js"></script><script>var head = document.getElementsByTagName('head')[0],style = document.createElement('style');style.type = 'text/css';style.styleSheet.cssText = ':before,:after{content:none !important';head.appendChild(style);setTimeout(function(){head.removeChild(style);}, 0);</script><script src="https://soict.hust.edu.vn/en/wp-content/themes/flatsome/assets/libs/ie-flexibility.js"></script><![endif]--><meta content="lpSvS2om85_DqFe7xgBMV-TvBFbuNGWvXNWeLtncZjM" name="google-site-verification"/>
<!-- Global site tag (gtag.js) - Google Analytics -->




<meta content="https://soict.hust.edu.vn/en/wp-content/uploads/SoICT-red-fav.png" name="msapplication-TileImage"/>
<style id="custom-css" type="text/css">:root {--primary-color: #283891;}html{background-color:#f7f7f7!important;}.full-width .ubermenu-nav, .container, .row{max-width: 1260px}.row.row-collapse{max-width: 1230px}.row.row-small{max-width: 1252.5px}.row.row-large{max-width: 1290px}body.framed, body.framed header, body.framed .header-wrapper, body.boxed, body.boxed header, body.boxed .header-wrapper, body.boxed .is-sticky-section{ max-width: 1920px}.header-main{height: 100px}#logo img{max-height: 100px}#logo{width:226px;}#logo img{padding:5px 0;}.header-bottom{min-height: 46px}.header-top{min-height: 30px}.transparent .header-main{height: 90px}.transparent #logo img{max-height: 90px}.has-transparent + .page-title:first-of-type,.has-transparent + #main > .page-title,.has-transparent + #main > div > .page-title,.has-transparent + #main .page-header-wrapper:first-of-type .page-title{padding-top: 140px;}.header.show-on-scroll,.stuck .header-main{height:70px!important}.stuck #logo img{max-height: 70px!important}.header-bottom {background-color: #363636}.stuck .header-main .nav > li > a{line-height: 50px }.header-bottom-nav > li > a{line-height: 18px }@media (max-width: 549px) {.header-main{height: 70px}#logo img{max-height: 70px}}.nav-dropdown{font-size:100%}/* Color */.accordion-title.active, .has-icon-bg .icon .icon-inner,.logo a, .primary.is-underline, .primary.is-link, .badge-outline .badge-inner, .nav-outline > li.active> a,.nav-outline >li.active > a, .cart-icon strong,[data-color='primary'], .is-outline.primary{color: #283891;}/* Color !important */[data-text-color="primary"]{color: #283891!important;}/* Background Color */[data-text-bg="primary"]{background-color: #283891;}/* Background */.scroll-to-bullets a,.featured-title, .label-new.menu-item > a:after, .nav-pagination > li > .current,.nav-pagination > li > span:hover,.nav-pagination > li > a:hover,.has-hover:hover .badge-outline .badge-inner,button[type="submit"], .button.wc-forward:not(.checkout):not(.checkout-button), .button.submit-button, .button.primary:not(.is-outline),.featured-table .title,.is-outline:hover, .has-icon:hover .icon-label,.nav-dropdown-bold .nav-column li > a:hover, .nav-dropdown.nav-dropdown-bold > li > a:hover, .nav-dropdown-bold.dark .nav-column li > a:hover, .nav-dropdown.nav-dropdown-bold.dark > li > a:hover, .is-outline:hover, .tagcloud a:hover,.grid-tools a, input[type='submit']:not(.is-form), .box-badge:hover .box-text, input.button.alt,.nav-box > li > a:hover,.nav-box > li.active > a,.nav-pills > li.active > a ,.current-dropdown .cart-icon strong, .cart-icon:hover strong, .nav-line-bottom > li > a:before, .nav-line-grow > li > a:before, .nav-line > li > a:before,.banner, .header-top, .slider-nav-circle .flickity-prev-next-button:hover svg, .slider-nav-circle .flickity-prev-next-button:hover .arrow, .primary.is-outline:hover, .button.primary:not(.is-outline), input[type='submit'].primary, input[type='submit'].primary, input[type='reset'].button, input[type='button'].primary, .badge-inner{background-color: #283891;}/* Border */.nav-vertical.nav-tabs > li.active > a,.scroll-to-bullets a.active,.nav-pagination > li > .current,.nav-pagination > li > span:hover,.nav-pagination > li > a:hover,.has-hover:hover .badge-outline .badge-inner,.accordion-title.active,.featured-table,.is-outline:hover, .tagcloud a:hover,blockquote, .has-border, .cart-icon strong:after,.cart-icon strong,.blockUI:before, .processing:before,.loading-spin, .slider-nav-circle .flickity-prev-next-button:hover svg, .slider-nav-circle .flickity-prev-next-button:hover .arrow, .primary.is-outline:hover{border-color: #283891}.nav-tabs > li.active > a{border-top-color: #283891}.widget_shopping_cart_content .blockUI.blockOverlay:before { border-left-color: #283891 }.woocommerce-checkout-review-order .blockUI.blockOverlay:before { border-left-color: #283891 }/* Fill */.slider .flickity-prev-next-button:hover svg,.slider .flickity-prev-next-button:hover .arrow{fill: #283891;}body{font-size: 100%;}@media screen and (max-width: 549px){body{font-size: 100%;}}body{font-family:"Roboto", sans-serif}body{font-weight: 0}body{color: #0a0a0a}.nav > li > a {font-family:"Roboto", sans-serif;}.mobile-sidebar-levels-2 .nav > li > ul > li > a {font-family:"Roboto", sans-serif;}.nav > li > a {font-weight: 0;}.mobile-sidebar-levels-2 .nav > li > ul > li > a {font-weight: 0;}h1,h2,h3,h4,h5,h6,.heading-font, .off-canvas-center .nav-sidebar.nav-vertical > li > a{font-family: "Roboto", sans-serif;}h1,h2,h3,h4,h5,h6,.heading-font,.banner h1,.banner h2{font-weight: 0;}h1,h2,h3,h4,h5,h6,.heading-font{color: #0a0909;}.alt-font{font-family: "Dancing Script", sans-serif;}.alt-font{font-weight: 400!important;}a{color: #0a0a0a;}.footer-2{background-color: rgba(54,54,54,0.77)}.absolute-footer, html{background-color: #353535}/* Custom CSS */ul.text-xsa li {list-style: none;margin-left: 0;}.embed-responsive {position: relative;display: block;width: 100%;padding: 0;overflow: hidden;}.embed-responsive .embed-responsive-item {position: absolute;top: 0;bottom: 0;left: 0;width: 100%;height: 100%;border: 0;}.embed-responsive-9by16::before {padding-top: 149.5%;}.embed-responsive::before {display: block;content: "";}.breadcrumbs span {display: inline-block;}img.tet {position: fixed;right: -10px;top: 30px;width: 500px;max-width: 50%;z-index: 9999;pointer-events: none;transform: rotateY(180deg);-webkit-transform: rotateY(180deg);-moz-transform: rotateY(180deg);-ms-transform: rotateY(180deg);-o-transform: rotateY(180deg);}.language-top img {height: 20px;width: auto;}.label-new.menu-item > a:after{content:"New";}.label-hot.menu-item > a:after{content:"Hot";}.label-sale.menu-item > a:after{content:"Sale";}.label-popular.menu-item > a:after{content:"Popular";}</style></head>
<body class="officer-template-default single single-officer postid-6694 boxed lightbox nav-dropdown-has-shadow"><div style="background:#fff3cd;color:#222;padding:10px;text-align:center">Bản sao dùng trong lab.</div>
<div id="fb-root"></div>
<svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-dark-grayscale"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0 0.49803921568627" type="table"></fefuncr><fefuncg tablevalues="0 0.49803921568627" type="table"></fefuncg><fefuncb tablevalues="0 0.49803921568627" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-grayscale"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0 1" type="table"></fefuncr><fefuncg tablevalues="0 1" type="table"></fefuncg><fefuncb tablevalues="0 1" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-purple-yellow"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0.54901960784314 0.98823529411765" type="table"></fefuncr><fefuncg tablevalues="0 1" type="table"></fefuncg><fefuncb tablevalues="0.71764705882353 0.25490196078431" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-blue-red"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0 1" type="table"></fefuncr><fefuncg tablevalues="0 0.27843137254902" type="table"></fefuncg><fefuncb tablevalues="0.5921568627451 0.27843137254902" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-midnight"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0 0" type="table"></fefuncr><fefuncg tablevalues="0 0.64705882352941" type="table"></fefuncg><fefuncb tablevalues="0 1" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-magenta-yellow"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0.78039215686275 1" type="table"></fefuncr><fefuncg tablevalues="0 0.94901960784314" type="table"></fefuncg><fefuncb tablevalues="0.35294117647059 0.47058823529412" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-purple-green"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0.65098039215686 0.40392156862745" type="table"></fefuncr><fefuncg tablevalues="0 1" type="table"></fefuncg><fefuncb tablevalues="0.44705882352941 0.4" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg><svg focusable="false" height="0" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;" viewbox="0 0 0 0" width="0" xmlns="http://www.w3.org/2000/svg"><defs><filter id="wp-duotone-blue-orange"><fecolormatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 "></fecolormatrix><fecomponenttransfer color-interpolation-filters="sRGB"><fefuncr tablevalues="0.098039215686275 1" type="table"></fefuncr><fefuncg tablevalues="0 0.66274509803922" type="table"></fefuncg><fefuncb tablevalues="0.84705882352941 0.41960784313725" type="table"></fefuncb><fefunca tablevalues="1 1" type="table"></fefunca></fecomponenttransfer><fecomposite in2="SourceGraphic" operator="in"></fecomposite></filter></defs></svg>
<a class="skip-link screen-reader-text" href="/index.php">Skip to content</a>
<div id="wrapper">
<header class="header has-sticky sticky-jump" id="header">
<div class="header-wrapper">
<div class="header-main hide-for-sticky" id="masthead">
<div class="header-inner flex-row container logo-left" role="navigation">
<!-- Logo -->
<div class="flex-col logo" id="logo">
<!-- Header logo -->
<a href="/index.php" rel="home" title="SOICT - School of Information and Communications Technology">
<img alt="SOICT" class="header_logo header-logo" height="100" src="/assets/soict/5b3236c7f09814ab.png" width="226"/><img alt="SOICT" class="header-logo-dark" height="100" src="/assets/soict/5b3236c7f09814ab.png" width="226"/></a>
</div>
<!-- Mobile Left Elements -->
<div class="flex-col show-for-medium flex-left">
<ul class="mobile-nav nav nav-left">
<li class="html custom html_topbar_left"><strong class="uppercase tt-2">Hanoi University of Science and Technology</strong><br/>
<strong class="uppercase tt-1 hide-for-medium">School of Information and Communications Technology</strong><strong class="uppercase tt-1 show-for-medium">School of Information and Communication Technology</strong></li> </ul>
</div>
<!-- Left Elements -->
<div class="flex-col hide-for-medium flex-left flex-grow">
<ul class="header-nav header-nav-main nav nav-left nav-uppercase">
<li class="html custom html_topbar_left"><strong class="uppercase tt-2">Hanoi University of Science and Technology</strong><br/>
<strong class="uppercase tt-1 hide-for-medium">School of Information and Communications Technology</strong><strong class="uppercase tt-1 show-for-medium">School of Information and Communication Technology</strong></li> </ul>
</div>
<!-- Right Elements -->
<div class="flex-col hide-for-medium flex-right">
<ul class="header-nav header-nav-main nav nav-right nav-uppercase">
<li class="html custom html_top_right_text"><ul class="language-top" style="">
<li><a href="/index.php" hreflang="vi"><i class="icon-image"><img alt="VN" height="40" src="/assets/soict/de02de8e7157fd59.png"/></i> </a></li>
<li><a href="/index.php" hreflang="en"><i class="icon-image"><img alt="EN" height="40" src="/assets/soict/f92188d1ed8a53a2.png"/></i></a></li>
</ul></li><li class="header-search-form search-form html relative has-icon">
<div class="header-search-form-wrapper">
<div class="searchform-wrapper ux-search-box relative form-flat is-normal">
</div> </div>
</li> </ul>
</div>
<!-- Mobile Right Elements -->
<div class="flex-col show-for-medium flex-right">
<ul class="mobile-nav nav nav-right">
<li class="nav-icon has-icon">
<a aria-controls="main-menu" aria-expanded="false" aria-label="Menu" class="is-small" data-bg="main-menu-overlay" data-color="" data-open="#main-menu" data-pos="left" href="/index.php">
<i class="icon-menu"></i>
</a>
</li> </ul>
</div>
</div>
<div class="container"><div class="top-divider full-width"></div></div>
</div><div class="header-bottom wide-nav hide-for-medium" id="wide-nav">
<div class="flex-row container">
<div class="flex-col hide-for-medium flex-left">
<ul class="nav header-nav header-bottom-nav nav-left nav-size-medium nav-spacing-medium">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17933 menu-item-design-default has-dropdown" id="menu-item-17933"><a class="nav-top-link" href="/index.php">Introduction<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17934" id="menu-item-17934"><a href="/index.php">Educational philosophy</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17936" id="menu-item-17936"><a href="/index.php">Organization</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17938" id="menu-item-17938"><a href="/index.php">School Council</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17940" id="menu-item-17940"><a href="/index.php">Board of Deans</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-15457" id="menu-item-15457"><a href="/index.php">Lecturer and Staff</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13596 menu-item-design-default has-dropdown" id="menu-item-13596"><a class="nav-top-link" href="/index.php">Department – Center<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13919 nav-dropdown-col" id="menu-item-13919"><a href="/index.php">Department</a>
<ul class="sub-menu nav-column nav-dropdown-simple">
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17949" id="menu-item-17949"><a href="/index.php">Computer Science Department</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17950" id="menu-item-17950"><a href="/index.php">Computer Engineering Department</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13920 nav-dropdown-col" id="menu-item-13920"><a href="/index.php">Center</a>
<ul class="sub-menu nav-column nav-dropdown-simple">
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17951" id="menu-item-17951"><a href="/index.php">Computer Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17952" id="menu-item-17952"><a href="/index.php">Innovation Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17953" id="menu-item-17953"><a href="/index.php">BK AI Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17954" id="menu-item-17954"><a href="/index.php">BKCS Center</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-18361" id="menu-item-18361"><a href="/index.php">EdTech Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17955" id="menu-item-17955"><a href="/index.php">NAVIS Center</a></li>
</ul>
</li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17895 menu-item-design-default has-dropdown" id="menu-item-17895"><a class="nav-top-link" href="/index.php">Academics<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17958" id="menu-item-17958"><a href="/index.php">Undergraduate Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18341" id="menu-item-18341"><a href="/index.php">Master Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18342" id="menu-item-18342"><a href="/index.php">Doctoral Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18343" id="menu-item-18343"><a href="/index.php">Short-term Training Courses</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17998 menu-item-design-default has-dropdown" id="menu-item-17998"><a class="nav-top-link" href="/index.php">Research<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18420" id="menu-item-18420"><a href="/index.php">Research Centers</a></li>
<li class="drop-simple menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18048" id="menu-item-18048"><a href="/index.php">Research Projects</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18406" id="menu-item-18406"><a href="/index.php">Publications</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-15541" id="menu-item-15541"><a href="/index.php">Find an expert?</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17988 menu-item-design-default has-dropdown" id="menu-item-17988"><a class="nav-top-link" href="/index.php">Admission<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-13913" id="menu-item-13913"><a href="/index.php">Enlightening your digital future with SoICT</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17966" id="menu-item-17966"><a href="/index.php">Admission</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17968" id="menu-item-17968"><a href="/index.php">Reference benchmarks</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17989 menu-item-design-default has-dropdown" id="menu-item-17989"><a class="nav-top-link" href="/index.php">Student<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17982" id="menu-item-17982"><a href="/index.php">Forms and regulations</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17985" id="menu-item-17985"><a href="/index.php">Consultant</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17986" id="menu-item-17986"><a href="/index.php">Student Activities</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17893 menu-item-design-default has-dropdown" id="menu-item-17893"><a class="nav-top-link" href="/index.php">International cooperation<i class="icon-angle-down"></i></a>
<ul class="sub-menu nav-dropdown nav-dropdown-simple">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17992" id="menu-item-17992"><a href="/index.php">Academic Partnerships</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17995" id="menu-item-17995"><a href="/index.php">Enterprise Partnerships</a></li>
</ul>
</li>
</ul>
</div>
<div class="flex-col hide-for-medium flex-right flex-grow">
<ul class="nav header-nav header-bottom-nav nav-right nav-size-medium nav-spacing-medium">
</ul>
</div>
</div>
</div>
<div class="header-bg-container fill"><div class="header-bg-image fill"></div><div class="header-bg-color fill"></div></div> </div>
</header>
<main class="" id="main">
<div class="page-title shop-page-title product-page-title breadcrumbs">
<div class="page-title-inner flex-row medium-flex-wrap container">
<div class="flex-col flex-grow medium-text-center">
<div class="is-small">
<span><span><a href="/index.php">Home</a></span> » <span><a href="/index.php">Officer</a></span> » <span aria-current="page" class="breadcrumb_last">Ph.D. Tran Hoang Hai</span></span> </div>
</div><!-- .flex-left -->
</div><!-- flex-row -->
</div>
<div class="officer-wrapper officer-single page-wrapper" id="content">
<div class="row">
<div class="large-12 col">
<article class="post-6694 officer type-officer status-publish has-post-thumbnail hentry" id="post-6694">
<div class="article-inner">
<div class="entry-content single-page">
<div class="row" id="row-1236113262">
<div class="col medium-5 small-12 large-5" id="col-851089168">
<div class="col-inner">
<div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1349201691">
<div class="img-inner image-cover dark" style="padding-top:150%;">
<img alt="" class="attachment-original size-original" height="674" loading="lazy" src="/assets/soict/3e2654d7b54cd4b0.jpg" width="450"/>
</div>
<style>
#image_1349201691 {
  width: 100%;
}
</style>
</div>
<p class="lead"><span style="font-size: 130%;"><strong>Tran Hoang Hai</strong></span></p>
<p><strong>Vice Director, Network and Information Center, HUST</strong><br><strong>Lecturer, Department Of Computer Engineering</strong></br></p>
<p>Ph.D. (Computer Science, INRIA Rennes, France, 2012)<br>M.S. (Computer Engineering, Kyunghee University, S. Korea, 2008)<br/>B.S. (Information Technology, Hanoi University of Science and Technology)</br></p>
<p>Email: <a href="/index.php">haith@soict.hust.edu.vn/</a> <a href="/index.php">hai.tranhoang@hust.edu.vn</a><br/>Web: https://users.soict.hust.edu.vn/haith/</p>
<div class="container section-title-container"><h3 class="section-title section-title-normal"><b></b><span class="section-title-main">Research Areas</span><b></b></h3></div>
<ul>
<li>Network Security</li>
<li>Secure Routing</li>
<li>Network Management</li>
<li>Cloud Computing and Services</li>
<li>Mobile Edge Computing &amp; 5G</li>
</ul>
<div class="container section-title-container"><h3 class="section-title section-title-normal"><b></b><span class="section-title-main">Research Interests</span><b></b></h3></div>
<ul>
<li>Intrusion Detection System</li>
<li>Secure routing</li>
<li>Optimization of resource allocation</li>
<li>Pricing, Game Theory in multiple stakeholder in network game</li>
</ul>
</div>
</div>
<div class="col medium-7 small-12 large-7" id="col-1092629282">
<div class="col-inner">
<div class="container section-title-container"><h3 class="section-title section-title-normal"><b></b><span class="section-title-main">Profile</span><b></b></h3></div>
<p>Hoang-Hai Tran received his B.S degree from Hanoi University of Science and Technology in Vienam and M.S degree in Computer Engineering from Kyunghee University, South Korea in 2008. Since then, he has worked at INRIA joint Alcatel-Lucent Bell Laboratory and got his Ph.D degree in computer science from University of Rennes 1 (France) in 2012. His interesting research areas are network security, secure routing, resource allocation mechanisms in the next generation Internet. He has published several papers on those issues. He is currently working at the Department of Data Communication &amp; Computer Networks, School of Information &amp; Communication Technology, Hanoi University of Science and Technology, Vietnam.</p>
<div class="container section-title-container"><h3 class="section-title section-title-normal"><b></b><span class="section-title-main">Publications</span><b></b></h3></div>
<ul>
<li>Olivier Marce, Hoang-Hai Tran, and Bruno Tuffin. Double-sided auctions applied to vertical handover for mobility management in wireless networks. J. Netw. Syst. Manage. 22, 4 (October 2014), 658-681. DOI=http://dx.doi.org/10.1007/s10922-013-9269-1.</li>
<li>Tran, HH. &amp; Tuffin, B. Combinatorial double-sided auctions for network bandwidth allocation: a budget-balanced and decentralized approach. Ann. Telecommun. (2013) 67: 227. https://doi.org/10.1007/s12243-011-0250-2</li>
<li>T. H. Hai and P. Nguyen, “A Pricing Model for Sharing Cloudlets in Mobile Cloud Computing,” 2017 International Conference on Advanced Computing and Applications (ACOMP), Ho Chi Minh City, 2017, pp. 149-153.</li>
<li>Sequential Multidimensional Scaling For Realtime Sensor Network Localization, LA Trinh, ND Thang, NL Nhat, TC Hung, HH Tran, International Conference on Green and Human Information Technology (ICGHIT) 2014.</li>
<li>Double-sided auctions applied to vertical handover for mobility management in wireless networks, Olivier Marce, Hoang-Hai Tran, Bruno Tuffin, Journal of Network and Systems Management, 2014, Volume 22, Number 4, Page 658.</li>
<li>Hai, T. H., Huh, E. and Jo, M. (2010), A lightweight intrusion detection framework for wireless sensor networks. Wirel. Commun. Mob. Comput., 10: 559-572. doi:10.1002/wcm.785.</li>
</ul>
<div class="container section-title-container"><h3 class="section-title section-title-normal"><b></b><span class="section-title-main">Teaching</span><b></b></h3></div>
<ul>
<li>IT4815: Network Management (BS.)</li>
<li>IT4924: Mobile Computing (BS.)</li>
<li>IT3110: Linux and Open Source Software (BS.)</li>
<li>IT6610: Distributed System and Mobile Computing (MS.)</li>
<li>IT6620: Enterprise Network Management System (MS.)</li>
</ul>
</div>
</div>
</div>
<p> </p>
<p> </p>
<p> </p>
<div class="blog-share text-center"><div class="is-divider medium"></div><div class="social-icons share-icons share-row relative"><a aria-label="Share on WhatsApp" class="icon button circle is-outline tooltip whatsapp show-for-medium" data-action="share/whatsapp/share" href="/index.php" title="Share on WhatsApp"><i class="icon-whatsapp"></i></a><a aria-label="Share on Facebook" class="icon button circle is-outline tooltip facebook" data-label="Facebook" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Share on Facebook"><i class="icon-facebook"></i></a><a aria-label="Share on Twitter" class="icon button circle is-outline tooltip twitter" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Share on Twitter"><i class="icon-twitter"></i></a><a aria-label="Email to a Friend" class="icon button circle is-outline tooltip email" href="/index.php" rel="nofollow" title="Email to a Friend"><i class="icon-envelop"></i></a><a aria-label="Pin on Pinterest" class="icon button circle is-outline tooltip pinterest" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Pin on Pinterest"><i class="icon-pinterest"></i></a><a aria-label="Share on LinkedIn" class="icon button circle is-outline tooltip linkedin" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Share on LinkedIn"><i class="icon-linkedin"></i></a></div></div></div><!-- .entry-content2 -->
</div><!-- .article-inner -->
</article><!-- #-6694 -->
</div> </div>
</div>
</main>
<footer class="footer-wrapper" id="footer">
<!-- FOOTER 1 -->
<!-- FOOTER 2 -->
<div class="footer-widgets footer footer-2 dark">
<div class="row dark large-columns-4 mb-0">
<div class="col pb-0 widget widget_nav_menu" id="nav_menu-3"><span class="widget-title">Department &amp; Center</span><div class="is-divider small"></div><div class="menu-menu-trai-department-center-container"><ul class="menu" id="menu-menu-trai-department-center"><li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17726" id="menu-item-17726"><a href="/index.php">Computer Science Department</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17727" id="menu-item-17727"><a href="/index.php">Computer Engineering Department</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17728" id="menu-item-17728"><a href="/index.php">BKCS Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17729" id="menu-item-17729"><a href="/index.php">Innovation Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17731" id="menu-item-17731"><a href="/index.php">NAVIS Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17732" id="menu-item-17732"><a href="/index.php">BK.AI Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17730" id="menu-item-17730"><a href="/index.php">Computer Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17733" id="menu-item-17733"><a href="/index.php">School Office</a></li>
</ul></div></div><div class="col pb-0 widget widget_nav_menu" id="nav_menu-4"><span class="widget-title">Education program</span><div class="is-divider small"></div><div class="menu-menu-trai-education-program-container"><ul class="menu" id="menu-menu-trai-education-program"><li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-13780" id="menu-item-13780"><a href="/index.php">Undergraduate</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-13781" id="menu-item-13781"><a href="/index.php">Master</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-13782" id="menu-item-13782"><a href="/index.php">Doctor</a></li>
</ul></div></div><div class="col pb-0 widget widget_nav_menu" id="nav_menu-5"><span class="widget-title">Systems and resources</span><div class="is-divider small"></div><div class="menu-menu-footer-systems-and-resources-container"><ul class="menu" id="menu-menu-footer-systems-and-resources"><li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-28" id="menu-item-28"><a href="/index.php" rel="noopener" target="_blank">University administration system</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-29" id="menu-item-29"><a href="/index.php" rel="noopener" target="_blank">Company and alumni management system</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-30" id="menu-item-30"><a href="/index.php">Forms and regulations</a></li>
</ul></div></div><div class="col pb-0 widget widget_text" id="text-2"> <div class="textwidget"><p><img alt="" class="alignnone wp-image-26" height="45" loading="lazy" src="/assets/soict/f68788d201dc2ae5.png" width="204"/></p>
<p class="mb-0"><i class="icon-phone"></i> (+84) 24 3869 2463</p>
<p class="mb-0"><i class="icon-envelop"></i> vp@soict.hust.edu.vn</p>
<p class="mb-0"><i class="fa fa-map-marker"></i>Room 505, B1 Building, Hanoi University of Science and Technology</p>
<p class="mb-0"><i class="fa fa-map-marker"></i>No.1, Dai Co Viet Street, Hai Ba Trung District, Hanoi City</p>
<div class="social-icons follow-icons"><a aria-label="Follow on Facebook" class="icon primary button circle facebook tooltip" data-label="Facebook" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Follow on Facebook"><i class="icon-facebook"></i></a><a aria-label="Follow on YouTube" class="icon primary button circle youtube tooltip" data-label="YouTube" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Follow on YouTube"><i class="icon-youtube"></i></a></div>
<div class="social-icons follow-icons"><a class="icon primary button circle instagram tooltip tooltipstered" href="/index.php"><i class="icon-map-pin-fill"></i></a></div>
</div>
</div>
</div>
</div>
<div class="absolute-footer dark medium-text-center small-text-center">
<div class="container clearfix">
<div class="footer-primary pull-left">
<div class="copyright-footer">
        Copyright © <strong>School of Information and Communications Technology</strong> </div>
</div>
</div>
</div>
<a aria-label="Go to top" class="back-to-top button icon invert plain fixed bottom z-1 is-outline circle" href="/index.php" id="top-link"><i class="icon-angle-up"></i></a>
</footer>
</div>
<div class="mobile-sidebar no-scrollbar mfp-hide" id="main-menu">
<div class="sidebar-menu no-scrollbar">
<ul class="nav nav-sidebar nav-vertical nav-uppercase">
<li class="header-search-form search-form html relative has-icon">
<div class="header-search-form-wrapper">
<div class="searchform-wrapper ux-search-box relative form-flat is-normal">
</div> </div>
</li><li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17933"><a href="/index.php">Introduction</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17934"><a href="/index.php">Educational philosophy</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17936"><a href="/index.php">Organization</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17938"><a href="/index.php">School Council</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17940"><a href="/index.php">Board of Deans</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-15457"><a href="/index.php">Lecturer and Staff</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13596"><a href="/index.php">Department – Center</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13919"><a href="/index.php">Department</a>
<ul class="sub-menu nav-sidebar-ul">
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17949"><a href="/index.php">Computer Science Department</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17950"><a href="/index.php">Computer Engineering Department</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13920"><a href="/index.php">Center</a>
<ul class="sub-menu nav-sidebar-ul">
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17951"><a href="/index.php">Computer Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17952"><a href="/index.php">Innovation Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17953"><a href="/index.php">BK AI Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17954"><a href="/index.php">BKCS Center</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-18361"><a href="/index.php">EdTech Center</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-department_cat menu-item-17955"><a href="/index.php">NAVIS Center</a></li>
</ul>
</li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17895"><a href="/index.php">Academics</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17958"><a href="/index.php">Undergraduate Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18341"><a href="/index.php">Master Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18342"><a href="/index.php">Doctoral Programs</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18343"><a href="/index.php">Short-term Training Courses</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17998"><a href="/index.php">Research</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18420"><a href="/index.php">Research Centers</a></li>
<li class="drop-simple menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18048"><a href="/index.php">Research Projects</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-18406"><a href="/index.php">Publications</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-15541"><a href="/index.php">Find an expert?</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17988"><a href="/index.php">Admission</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-13913"><a href="/index.php">Enlightening your digital future with SoICT</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17966"><a href="/index.php">Admission</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17968"><a href="/index.php">Reference benchmarks</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17989"><a href="/index.php">Student</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17982"><a href="/index.php">Forms and regulations</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17985"><a href="/index.php">Consultant</a></li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-17986"><a href="/index.php">Student Activities</a></li>
</ul>
</li>
<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-17893"><a href="/index.php">International cooperation</a>
<ul class="sub-menu nav-sidebar-ul children">
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17992"><a href="/index.php">Academic Partnerships</a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-17995"><a href="/index.php">Enterprise Partnerships</a></li>
</ul>
</li>
<li class="html header-social-icons ml-0">
<div class="social-icons follow-icons"><a aria-label="Follow on Facebook" class="icon plain facebook tooltip" data-label="Facebook" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Follow on Facebook"><i class="icon-facebook"></i></a><a aria-label="Follow on Instagram" class="icon plain instagram tooltip" data-label="Instagram" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Follow on Instagram"><i class="icon-instagram"></i></a><a aria-label="Follow on Twitter" class="icon plain twitter tooltip" data-label="Twitter" href="/index.php" rel="noopener noreferrer nofollow" target="_blank" title="Follow on Twitter"><i class="icon-twitter"></i></a><a aria-label="Send us an email" class="icon plain email tooltip" data-label="E-mail" href="/index.php" rel="nofollow" title="Send us an email"><i class="icon-envelop"></i></a></div></li><li class="html custom html_top_right_text"><ul class="language-top" style="">
<li><a href="/index.php" hreflang="vi"><i class="icon-image"><img alt="VN" height="40" src="/assets/soict/de02de8e7157fd59.png"/></i> </a></li>
<li><a href="/index.php" hreflang="en"><i class="icon-image"><img alt="EN" height="40" src="/assets/soict/f92188d1ed8a53a2.png"/></i></a></li>
</ul></li> </ul>
</div>
</div>
<style id="global-styles-inline-css" type="text/css">
body{--wp--preset--color--black: #000000;--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white: #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red: #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber: #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan: #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue: #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg,rgba(6,147,227,1) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg,rgba(252,185,0,1) 0%,rgba(255,105,0,1) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg,rgba(255,105,0,1) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186) 40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple: linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62) 100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112) 0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean: linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181) 100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128) 0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129) 0%,rgb(40,116,252) 100%);--wp--preset--duotone--dark-grayscale: url('#wp-duotone-dark-grayscale');--wp--preset--duotone--grayscale: url('#wp-duotone-grayscale');--wp--preset--duotone--purple-yellow: url('#wp-duotone-purple-yellow');--wp--preset--duotone--blue-red: url('#wp-duotone-blue-red');--wp--preset--duotone--midnight: url('#wp-duotone-midnight');--wp--preset--duotone--magenta-yellow: url('#wp-duotone-magenta-yellow');--wp--preset--duotone--purple-green: url('#wp-duotone-purple-green');--wp--preset--duotone--blue-orange: url('#wp-duotone-blue-orange');--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium: 20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large: 42px;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color: var(--wp--preset--color--white) !important;}.has-pale-pink-color{color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color: var(--wp--preset--color--vivid-purple) !important;}.has-black-background-color{background-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-background-color{background-color: var(--wp--preset--color--white) !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-background-color{background-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color: var(--wp--preset--color--vivid-purple) !important;}.has-black-border-color{border-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color: var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color: var(--wp--preset--color--vivid-purple) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background: var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background: var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background: var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background: var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background: var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background: var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size: var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size: var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size: var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size: var(--wp--preset--font-size--x-large) !important;}
</style>








</body>
</html>

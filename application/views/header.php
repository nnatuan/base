<!DOCTYPE html>
<html xmlns="https://www.w3.org/1999/xhtml">
   <head>
   	<meta http-equiv="pragma" content="no-cache" />
      <?php	header("Content-Type: text/html; charset=UTF-8"); ?>
      <?php
         $title_global		= '';
         $tags_global		= '';
         $description_global	= '';
         $seo_meta          = (isset($seo_meta) && is_array($seo_meta)) ? $seo_meta : array();
		 
		 $desc = get_config_byid2(4);
		 $img = get_config_byid2(7);
		
		if(isset($menu_top) && $menu_top=="product_detail") {
			$fb_cimage_url  = base_url().'upload/images_product/fb/'.(isset($cproduct_fb) ? $cproduct_fb : '');
			$fb_cdescription  = isset($fb_cdescription) ? $fb_cdescription : '';
		} elseif(isset($menu_top) && $menu_top=="news") {
			$fb_cimage_url  = base_url().'upload/image_article/'.(isset($obj_news['cimage_thumb']) ? $obj_news['cimage_thumb'] : '');
			$fb_cdescription  = isset($obj_news['cnote']) ? $obj_news['cnote'] : '';
		} else {
			$fb_cimage_url  = base_url().'upload/fb/'.(isset($img['cimage']) ? $img['cimage'] : '');
			$fb_cdescription  = isset($desc['cvalue']) ? $desc['cvalue'] : '';
		}

         // Resolve Title (ưu tiên SEO Meta riêng của từng trang -> $title -> cấu hình chung)
         $final_title = '';
         if (!empty($seo_meta['cseo_title']) && trim((string)$seo_meta['cseo_title']) !== '') {
             $final_title = trim((string)$seo_meta['cseo_title']);
         } elseif (!empty($title)) {
             $final_title = trim((string)$title);
         } else {
             $obj_data = get_config_byid(3);
             if (!empty($obj_data)) {
                 foreach($obj_data as $data_t):
                     $title_global = $data_t['cvalue'];
                 endforeach;
             }
             $final_title = $title_global;
         }

         // Resolve Meta Description (ưu tiên SEO Meta riêng của từng trang -> $description -> $fb_cdescription -> cấu hình chung)
         $final_desc = '';
         if (!empty($seo_meta['cseo_desc']) && trim((string)$seo_meta['cseo_desc']) !== '') {
             $final_desc = trim((string)$seo_meta['cseo_desc']);
         } elseif (!empty($description)) {
             $final_desc = $description;
         } elseif (!empty($fb_cdescription)) {
             $final_desc = $fb_cdescription;
         } else {
             $obj_data = get_config_byid(4);
             if (!empty($obj_data)) {
                 foreach($obj_data as $data_d):
                     $final_desc = $data_d['cvalue'];
                 endforeach;
             }
         }
         $final_desc_clean = trim(preg_replace('/\s+/', ' ', strip_tags((string)$final_desc)));

         // Resolve Meta Robots (ưu tiên SEO Meta riêng của từng trang -> cấu hình chung -> INDEX, FOLLOW)
         if (!empty($seo_meta['cseo_robots']) && trim((string)$seo_meta['cseo_robots']) !== '') {
             $seo_robots = trim((string)$seo_meta['cseo_robots']);
         } else {
             $seo_robots = function_exists('get_value_by_code') ? get_value_by_code('seo_meta_robots', 'INDEX, FOLLOW') : 'INDEX, FOLLOW';
             if (empty($seo_robots)) $seo_robots = 'INDEX, FOLLOW';
         }

         // Resolve Canonical URL (ưu tiên Canonical riêng của từng trang -> canonical_base_url cho trang listing phân trang -> Self-canonical URL hiện tại)
         if (!empty($seo_meta['cseo_canonical']) && trim((string)$seo_meta['cseo_canonical']) !== '') {
             $seo_canonical = trim((string)$seo_meta['cseo_canonical']);
         } elseif (!empty($canonical_base_url) && trim((string)$canonical_base_url) !== '') {
             $seo_canonical = trim((string)$canonical_base_url);
         } else {
             $seo_canonical = function_exists('current_url') ? str_replace('/index.php/', '/', current_url()) : base_url();
             // Trang phân trang /trang-2 trở đi tự trỏ canonical về trang chính /{slug}
             $seo_canonical = preg_replace('#/trang-\d+/?$#', '', $seo_canonical);
             if (isset($menu_top) && $menu_top === 'home' && function_exists('get_value_by_code')) {
                 $home_can = trim((string) get_value_by_code('seo_canonical_url'));
                 if ($home_can !== '') {
                     $seo_canonical = $home_can;
                 }
             }
         }
      ?>

	  <meta property="og:title"              content="<?php echo htmlspecialchars($final_title, ENT_QUOTES, 'UTF-8'); ?>" />
	  <meta property="og:description"        content="<?php echo htmlspecialchars($final_desc_clean, ENT_QUOTES, 'UTF-8'); ?>" />
      <meta property="og:image"              content="<?php echo htmlspecialchars($fb_cimage_url, ENT_QUOTES, 'UTF-8'); ?>" />
      <meta property="og:url"                content="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>" />

      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
      <meta name="mobile-web-app-capable" content="yes"/>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta http-equiv="content-language" content ="vn" />
      <title><?php echo htmlspecialchars($final_title, ENT_QUOTES, 'UTF-8'); ?></title>
      <meta name="description" content="<?php echo htmlspecialchars($final_desc_clean, ENT_QUOTES, 'UTF-8'); ?>">

      <!-- Cấu hình SEO Robots Tag (Hỗ trợ riêng từng trang + fallback toàn site) -->
      <meta name="robots" content="<?php echo htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8'); ?>"/>

      <!-- Thẻ Canonical URL (Hỗ trợ tùy chỉnh riêng từng trang hoặc self-canonical) -->
      <link rel="canonical" href="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>" />

      <!-- Cấu hình Schema / Structured Data JSON-LD (Toàn site) -->
      <?php 
         $schema_custom = function_exists('get_value_by_code') ? trim((string) get_value_by_code('seo_schema_json')) : '';
         if (!empty($schema_custom)): 
             if (stripos($schema_custom, '<script') !== false):
                 echo $schema_custom . "\n";
             else:
      ?>
         <script type="application/ld+json">
         <?php echo $schema_custom . "\n"; ?>
         </script>
      <?php 
             endif;
         else: 
      ?>
         <script type="application/ld+json">
         {
           "@context": "https://schema.org",
           "@graph": [
             {
               "@type": "Organization",
               "@id": "<?php echo base_url(); ?>#organization",
               "name": "BASE - Chuyên Vật Tư & Thi Công Ron Gạch",
               "url": "<?php echo base_url(); ?>",
               "logo": {
                 "@type": "ImageObject",
                 "url": "<?php echo base_url(); ?>images/logo.svg"
               },
               "contactPoint": {
                 "@type": "ContactPoint",
                 "telephone": "0909688810",
                 "contactType": "customer service",
                 "areaServed": "VN",
                 "availableLanguage": "Vietnamese"
               }
             },
             {
               "@type": "WebSite",
               "@id": "<?php echo base_url(); ?>#website",
               "url": "<?php echo base_url(); ?>",
               "name": "BASE",
               "publisher": {
                 "@id": "<?php echo base_url(); ?>#organization"
               },
               "potentialAction": {
                 "@type": "SearchAction",
                 "target": "<?php echo base_url(); ?>tim-kiem?keyword={search_term_string}",
                 "query-input": "required name=search_term_string"
               }
             }
           ]
         }
         </script>
      <?php endif; ?>

      <!-- Schema JSON-LD riêng của từng trang (nếu được cấu hình trong CMS) -->
      <?php
         $schema_page = (!empty($seo_meta['cseo_schema'])) ? trim((string)$seo_meta['cseo_schema']) : '';
         if ($schema_page !== ''):
             if (stripos($schema_page, '<script') !== false):
                 echo $schema_page . "\n";
             else:
      ?>
         <script type="application/ld+json">
         <?php echo $schema_page . "\n"; ?>
         </script>
      <?php
             endif;
         endif;
      ?>

      <link rel="icon" href="<?php echo base_url(); ?>images/logo.svg" type="image/svg+xml">
      <link rel="alternate icon" href="<?php echo base_url(); ?>favicon.ico" type="image/x-icon">

	  <link rel="preconnect" href="https://fonts.googleapis.com">
	  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css?v=1.0.5">
	  <link rel="stylesheet" href="<?php echo base_url(); ?>css/responsive_style.css?v=1.0.5">	
		
      <?php
      // Tracking: Google Tag Manager & Google Analytics 4 (ID cấu hình trong CMS > Cấu Hình: gtm_container_id, ga4_measurement_id)
      $gtm_container_id  = function_exists('get_tracking_gtm_id') ? get_tracking_gtm_id() : '';
      $ga4_measurement_id = function_exists('get_tracking_ga4_id') ? get_tracking_ga4_id() : '';
      ?>
      <?php if ($gtm_container_id !== ''): ?>
      <!-- Google Tag Manager -->
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','<?php echo $gtm_container_id; ?>');</script>
      <!-- End Google Tag Manager -->
      <?php endif; ?>
      <?php if ($ga4_measurement_id !== ''): ?>
      <!-- Google tag (gtag.js) - GA4 -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $ga4_measurement_id; ?>"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo $ga4_measurement_id; ?>');
      </script>
      <!-- End Google tag (gtag.js) -->
      <?php endif; ?>
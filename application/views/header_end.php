</head>
<body>
    <?php $gtm_noscript_id = function_exists('get_tracking_gtm_id') ? get_tracking_gtm_id() : ''; ?>
    <?php if ($gtm_noscript_id !== ''): ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo $gtm_noscript_id; ?>"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>
    <!-- Page Preloader -->
    <div id="page-preloader" class="page-preloader">
        <div class="preloader-content">
            <div class="preloader-logo-container">
                <div class="preloader-glow"></div>
                <div class="preloader-spinner-ring-2"></div>
                <div class="preloader-spinner-ring"></div>
                <img src="<?php echo base_url(); ?>images/logo.svg" alt="Loading..." class="preloader-logo">
            </div>
            <div class="preloader-progress-bar"></div>
        </div>
    </div>

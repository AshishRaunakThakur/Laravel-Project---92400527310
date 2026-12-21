<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#008da0">
    <meta name="description" content="CampusCare helps campus communities submit cleaning requests and facilities teams keep every space clean, safe, and ready to learn.">
    <title><?php echo $__env->yieldContent('title','Campus cleaning, made simple'); ?> · CampusCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>?v=20261205-hero360-v18" rel="stylesheet">
    <link href="<?php echo e(asset('css/peacock-theme.css')); ?>?v=20261215-interactive-campus-v15" rel="stylesheet">
</head>
<body class="landing-page">
<header class="landing-nav"><div class="landing-nav-inner"><a class="landing-brand" href="<?php echo e(route('home')); ?>" aria-label="Marwadi University home"><img class="brand-logo-img landing-brand-logo" src="<?php echo e(asset('images/marwadi-university-logo.png')); ?>?v=1" alt="Marwadi University"></a><nav class="landing-nav-links"><a href="#how-it-works">How it works</a><a href="#features">Features</a><?php if(auth()->guard()->check()): ?><a class="btn btn-primary landing-nav-cta" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a><form method="POST" action="<?php echo e(route('logout')); ?>" class="landing-nav-logout-form"><?php echo csrf_field(); ?><button type="submit" class="landing-nav-logout" aria-label="Logout"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button></form><?php else: ?><a class="btn btn-primary landing-nav-cta" href="<?php echo e(route('login')); ?>">Login <i class="bi bi-arrow-up-right"></i></a><?php endif; ?></nav></div></header>
<main><?php echo $__env->yieldContent('content'); ?></main>
<script src="<?php echo e(asset('js/app.js')); ?>?v=20261211-peacock-ux1" defer></script>
<script type="module" src="<?php echo e(asset('js/campus-3d.js')); ?>?v=20261211-peacock-ux1"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\campus-cleaning\resources\views/layouts/public.blade.php ENDPATH**/ ?>
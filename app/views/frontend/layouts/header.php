<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <span><i class="fas fa-phone"></i> +1 234 567 890</span>
                    <span class="ms-3"><i class="fas fa-envelope"></i> info@shopmax.com</span>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (is_logged_in()): ?>
                        <a href="<?php echo SITE_URL; ?>/dashboard"><i class="fas fa-user"></i> My Account</a>
                        <a href="<?php echo SITE_URL; ?>/logout" class="ms-3">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="<?php echo SITE_URL; ?>/register" class="ms-3">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <a href="<?php echo SITE_URL; ?>" class="logo">
                        <span class="logo-text">Shop</span><span class="logo-accent">Max</span>
                    </a>
                </div>
                <div class="col-md-6">
                    <form action="<?php echo SITE_URL; ?>/search" method="GET" class="search-form">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search products..." required>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
                <div class="col-md-3 text-end">
                    <a href="<?php echo SITE_URL; ?>/cart" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo get_cart_count(); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/shop">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            $category_model = new Category();
                            $categories = $category_model->getAllActive();
                            foreach ($categories as $cat): ?>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/category/<?php echo $cat['slug']; ?>"><?php echo sanitize($cat['name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/orders">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php $flash_error = get_flash('error'); ?>
    <?php $flash_success = get_flash('success'); ?>
    <?php if ($flash_error): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <?php echo sanitize($flash_error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($flash_success): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <?php echo sanitize($flash_success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

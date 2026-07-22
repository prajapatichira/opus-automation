<?php
/**
 * OPUS AUTOMATION - Header Component
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= SITE_NAME; ?> - Delivering innovative industrial automation systems, PLC control panels, electrical panels, HMI, SCADA solutions, and precision sensors.">
  <meta name="keywords" content="Opus Automation, PLC Control Panels, Electrical Control Panel, SCADA Solutions, HMI Systems, Industrial Sensors, Servo Drives, Ahmedabad Automation">
  <title><?= SITE_NAME; ?> | <?= SITE_TAGLINE; ?></title>

  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- FontAwesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

  <!-- ==================== STICKY NAVIGATION BAR ==================== -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom" id="mainNavbar">
    <div class="container">
      <a class="navbar-brand navbar-brand-logo" href="#home">
        <!-- SVG Logo Symbol -->
        <svg width="40" height="40" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="50" cy="50" r="45" stroke="#FF6B00" stroke-width="6" stroke-dasharray="200 40" />
          <path d="M30 50 C30 35, 45 25, 50 35 C55 25, 70 35, 70 50 C70 65, 55 75, 50 65 C45 75, 30 65, 30 50 Z" stroke="#FFFFFF" stroke-width="5" fill="none" />
          <circle cx="50" cy="50" r="8" fill="#FF6B00" />
          <circle cx="35" cy="40" r="4" fill="#94A3B8" />
          <circle cx="65" cy="40" r="4" fill="#94A3B8" />
          <circle cx="35" cy="60" r="4" fill="#94A3B8" />
          <circle cx="65" cy="60" r="4" fill="#94A3B8" />
        </svg>
        <div>
          <span class="brand-text-main">OPUS <span class="brand-text-accent">AUTOMATION</span></span>
          <span class="brand-subtitle">Smart Industrial Engineering</span>
        </div>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link nav-link-custom active" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#products">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#about">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#contact">Contact Us</a>
          </li>
          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a href="#contact" class="btn btn-orange btn-sm text-uppercase px-3 py-2">
              <i class="fas fa-paper-plane me-1"></i> Get a Quote
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

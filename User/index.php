<?php
// register.php

include '../Connection/db.php'; // Make sure db.php has valid $conn connection
include 'header.php'; // Make sure db.php has valid $conn connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Amaré — Meet Someone Worth Knowing</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
  <style>

  </style>
</head>
<body>

<!-- ── Navbar ──────────────────────────────────────── -->

<!-- ── Hero ────────────────────────────────────────── -->
<section class="hero">
  <div class="hero-text">
    <div class="hero-eyebrow">Find meaningful connections</div>
    <h1 class="hero-title">Meet someone<br><em>worth</em> knowing</h1>
    <p class="hero-sub">Amaré matches you with people who share your values, interests, and pace of life — not just a photo.</p>
    <div class="hero-cta">
      <a href="#" class="btn btn-primary">Start matching →</a>
      <a href="#discover" class="btn btn-outline">Browse profiles</a>
    </div>
    <div class="hero-stats">
      <div>
        <span class="stat-num">2.4M</span>
        <span class="stat-lbl">Active members</span>
      </div>
      <div>
        <span class="stat-num">94%</span>
        <span class="stat-lbl">Match satisfaction</span>
      </div>
      <div>
        <span class="stat-num">180K</span>
        <span class="stat-lbl">Couples matched</span>
      </div>
    </div>
  </div>

  <div class="hero-visual">
    <!-- Back card -->
    <div class="profile-float pf-back">
      <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="James" class="pf-img">
      <div class="pf-body">
        <div class="pf-name">James, 28</div>
        <div class="pf-loc">Los Angeles · Designer</div>
      </div>
    </div>
    <!-- Mid card -->
    <div class="profile-float pf-mid">
      <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah" class="pf-img">
      <div class="pf-body">
        <div class="pf-name">Sarah, 23</div>
        <div class="pf-loc">Chicago · Writer</div>
      </div>
    </div>
    <!-- Front card -->
    <div class="profile-float pf-front">
      <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily" class="pf-img">
      <div class="pf-body">
        <div class="pf-name">Emily, 25</div>
        <div class="pf-loc">New York · Photographer</div>
        <div class="pf-tags">
          <span class="tag">Photography</span>
          <span class="tag">Hiking</span>
          <span class="tag">Coffee</span>
        </div>
      </div>
      <div class="pf-actions">
        <button class="btn-pass">✕</button>
        <button class="btn-love">♥ Like Emily</button>
      </div>
    </div>
    <!-- Floating match notification -->
    <div class="match-badge">
      <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="" class="match-avatar">
      <div>
        <div class="match-text">New match!</div>
        <div class="match-sub">Alex liked your profile</div>
      </div>
      <div class="match-heart">♥</div>
    </div>
  </div>
</section>

<!-- ── Profiles Section ─────────────────────────────── -->
<section class="section" id="discover">
  <div class="section-header">
    <h2 class="section-title">Suggested for you</h2>
    <a href="#" class="section-link">See all →</a>
  </div>

  <div class="filters">
    <button class="filter-btn active" onclick="setFilter(this)">All</button>
    <button class="filter-btn" onclick="setFilter(this)">Near me</button>
    <button class="filter-btn" onclick="setFilter(this)">New members</button>
    <button class="filter-btn" onclick="setFilter(this)">High match</button>
    <button class="filter-btn" onclick="setFilter(this)">Online now</button>
  </div>

  <div class="profiles-grid">
    <!-- Card 1 -->
    <div class="pcard fade-up">
      <div class="pcard-img-wrap">
        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily" class="pcard-img">
        <span class="pcard-online">Online</span>
        <button class="pcard-save" onclick="toggleSave(this)" title="Save">♡</button>
      </div>
      <div class="pcard-body">
        <div class="pcard-name">Emily <span class="pcard-age">25</span></div>
        <div class="pcard-meta">New York · Photographer</div>
        <div class="pcard-compat">
          <div class="compat-bar"><div class="compat-fill" style="width:97%"></div></div>
          <span class="compat-pct">97%</span>
        </div>
      </div>
      <div class="pcard-footer">
        <button class="btn-msg">Message</button>
        <button class="btn-like-card">♥ Like</button>
      </div>
    </div>
    <!-- Card 2 -->
    <div class="pcard fade-up">
      <div class="pcard-img-wrap">
        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="James" class="pcard-img">
        <button class="pcard-save" onclick="toggleSave(this)" title="Save">♡</button>
      </div>
      <div class="pcard-body">
        <div class="pcard-name">James <span class="pcard-age">28</span></div>
        <div class="pcard-meta">Los Angeles · Designer</div>
        <div class="pcard-compat">
          <div class="compat-bar"><div class="compat-fill" style="width:91%"></div></div>
          <span class="compat-pct">91%</span>
        </div>
      </div>
      <div class="pcard-footer">
        <button class="btn-msg">Message</button>
        <button class="btn-like-card">♥ Like</button>
      </div>
    </div>
    <!-- Card 3 -->
    <div class="pcard fade-up">
      <div class="pcard-img-wrap">
        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah" class="pcard-img">
        <span class="pcard-online">Online</span>
        <button class="pcard-save" onclick="toggleSave(this)" title="Save">♡</button>
      </div>
      <div class="pcard-body">
        <div class="pcard-name">Sarah <span class="pcard-age">23</span></div>
        <div class="pcard-meta">Chicago · Writer</div>
        <div class="pcard-compat">
          <div class="compat-bar"><div class="compat-fill" style="width:88%"></div></div>
          <span class="compat-pct">88%</span>
        </div>
      </div>
      <div class="pcard-footer">
        <button class="btn-msg">Message</button>
        <button class="btn-like-card">♥ Like</button>
      </div>
    </div>
    <!-- Card 4 -->
    <div class="pcard fade-up">
      <div class="pcard-img-wrap">
        <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="Michael" class="pcard-img">
        <button class="pcard-save" onclick="toggleSave(this)" title="Save">♡</button>
      </div>
      <div class="pcard-body">
        <div class="pcard-name">Michael <span class="pcard-age">30</span></div>
        <div class="pcard-meta">Miami · Architect</div>
        <div class="pcard-compat">
          <div class="compat-bar"><div class="compat-fill" style="width:85%"></div></div>
          <span class="compat-pct">85%</span>
        </div>
      </div>
      <div class="pcard-footer">
        <button class="btn-msg">Message</button>
        <button class="btn-like-card">♥ Like</button>
      </div>
    </div>
  </div>
</section>

<!-- ── Features Strip ───────────────────────────────── -->
<div class="features-strip">
  <div class="features-inner">
    <div class="feat">
      <div class="feat-icon">✦</div>
      <div class="feat-title">Compatibility matching</div>
      <p class="feat-desc">Our algorithm weighs 80+ factors beyond looks — values, communication style, and life goals.</p>
    </div>
    <div class="feat">
      <div class="feat-icon">◎</div>
      <div class="feat-title">Verified profiles</div>
      <p class="feat-desc">Every member is ID-verified. Browse with confidence knowing exactly who you're talking to.</p>
    </div>
    <div class="feat">
      <div class="feat-icon">◈</div>
      <div class="feat-title">Curated events</div>
      <p class="feat-desc">Join local and virtual events to meet your matches in a relaxed, social setting.</p>
    </div>
  </div>
</div>

<!-- ── CTA Banner ───────────────────────────────────── -->
<div class="cta-banner">
  <h2>Ready to find your<br><em>perfect match?</em></h2>
  <p>Join over 2.4 million members already finding meaningful connections on Amaré.</p>
  <a href="#" class="btn btn-primary">Create your free profile →</a>
</div>

<!-- ── Footer ──────────────────────────────────────── -->
<footer>
  <div class="footer-inner">
    <div class="footer-logo">Amaré</div>
    <ul class="footer-links">
      <li><a href="#">About</a></li>
      <li><a href="#">Blog</a></li>
      <li><a href="#">Safety</a></li>
      <li><a href="#">Privacy</a></li>
      <li><a href="#">Terms</a></li>
      <li><a href="#">Support</a></li>
    </ul>
    <span class="footer-copy">© 2026 Amaré. All rights reserved.</span>
  </div>
</footer>

<script>
  function setFilter(el) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
  }
  function toggleSave(btn) {
    btn.classList.toggle('saved');
    btn.textContent = btn.classList.contains('saved') ? '♥' : '♡';
  }
</script>
</body>
</html>
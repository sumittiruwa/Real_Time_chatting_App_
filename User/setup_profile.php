<?php
// register.php

include '../Connection/db.php'; // Make sure db.php has valid $conn connection

include 'header.php'; // your header file with session_start() and user authentication check
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Amaré — Setup Your Profile</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="setup.css">
  <style>
   
  </style>
</head>
<body>

<!-- ── Navbar ──────────────────────────────────────── -->
<nav class="nav">
  <a href="index.html" class="nav-logo">
    <div class="nav-logo-mark">a</div>
    Amaré
  </a>
  <div class="nav-step">
    Profile setup <span>Step 1 of 3</span>
  </div>
  <a href="index.html" class="btn btn-outline" style="font-size:13px;padding:7px 16px;">← Back to home</a>
</nav>

<!-- ── Progress Steps ──────────────────────────────── -->
<div class="progress-wrap">
  <div class="progress-inner">
    <div class="progress-step active">
      <div class="step-num">1</div>
      <span class="step-label">Basic info</span>
    </div>
    <div class="progress-step">
      <div class="step-num">2</div>
      <span class="step-label">About you</span>
    </div>
    <div class="progress-step">
      <div class="step-num">3</div>
      <span class="step-label">Preferences</span>
    </div>
  </div>
</div>

<!-- ── Main Content ────────────────────────────────── -->
<div class="page-wrap">
  <div class="page-header">
    <div class="page-eyebrow">Welcome, Alex</div>
    <h1 class="page-title">Let's set up your<br><em>profile</em></h1>
    <p class="page-sub">Your profile is how you show up to potential matches. Take your time — it matters.</p>
  </div>

  <form action="save_profile.php" method="POST" enctype="multipart/form-data">

    <!-- ── Photos ──────────────────────────────────── -->
   <div class="card">
  <div class="card-title">
    <div class="card-icon">⬡</div>
    Photos
  </div>

  <!-- Profile Photo -->
  <div class="photo-upload-area">
    <div class="avatar-wrap">
      <img id="avatarPreview" src="https://randomuser.me/api/portraits/lego/1.jpg" alt="Profile" class="avatar-preview">
      <label for="profilePic" class="avatar-edit-btn" title="Change photo">✎</label>
      <input type="file" id="profilePic" name="profile_picture" accept="image/*" hidden>
    </div>
    <div class="avatar-info">
      <h4>Profile photo</h4>
      <p>Choose a clear, recent photo where your face is visible.</p>
      <label for="profilePic" class="upload-btn">⬆ Upload photo</label>
    </div>
  </div>

  <!-- Additional Photos -->
  <div class="photo-grid">

    <!-- SLOT 0 -->
    <div class="photo-slot" onclick="triggerSlot(0)">
      <div class="slot-icon">+</div>
      <div class="slot-label">Add photo</div>
      <img id="img0" style="display:none;">
      <button type="button" onclick="removeSlot(event,0)">✕</button>
      <input type="file" name="photos[]" id="file0" accept="image/*" hidden>
    </div>

    <!-- SLOT 1 -->
    <div class="photo-slot" onclick="triggerSlot(1)">
      <div class="slot-icon">+</div>
      <div class="slot-label">Add photo</div>
      <img id="img1" style="display:none;">
      <button type="button" onclick="removeSlot(event,1)">✕</button>
      <input type="file" name="photos[]" id="file1" accept="image/*" hidden>
    </div>

    <!-- SLOT 2 -->
    <div class="photo-slot" onclick="triggerSlot(2)">
      <div class="slot-icon">+</div>
      <div class="slot-label">Add photo</div>
      <img id="img2" style="display:none;">
      <button type="button" onclick="removeSlot(event,2)">✕</button>
      <input type="file" name="photos[]" id="file2" accept="image/*" hidden>
    </div>

    <!-- SLOT 3 -->
    <div class="photo-slot" onclick="triggerSlot(3)">
      <div class="slot-icon">+</div>
      <div class="slot-label">Add photo</div>
      <img id="img3" style="display:none;">
      <button type="button" onclick="removeSlot(event,3)">✕</button>
      <input type="file" name="photos[]" id="file3" accept="image/*" hidden>
    </div>

    <!-- SLOT 4 -->
    <div class="photo-slot" onclick="triggerSlot(4)">
      <div class="slot-icon">+</div>
      <div class="slot-label">Add photo</div>
      <img id="img4" style="display:none;">
      <button type="button" onclick="removeSlot(event,4)">✕</button>
      <input type="file" name="photos[]" id="file4" accept="image/*" hidden>
    </div>

  </div>

  <p class="field-hint" style="margin-top:10px">
    Up to 5 additional photos.
  </p>
</div>
    <!-- ── Personal Details ─────────────────────────── -->
    <div class="card">
      <div class="card-title">
        <div class="card-icon">◎</div>
        Personal details
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="name">Full name <span class="required">*</span></label>
          <input type="text" name="name" id="name" placeholder="Your full name" value="Alex Johnson" required>
        </div>
        <div class="form-group">
          <label for="email">Email <span class="required">*</span></label>
          <input type="email" name="email" id="email" placeholder="your@email.com" required>
        </div>
      </div>

      <div class="form-row thirds">
        <div class="form-group">
          <label for="age">Age <span class="required">*</span></label>
          <input type="number" name="age" id="age" placeholder="25" min="18" max="99" required>
        </div>
        <div class="form-group">
          <label for="gender">Gender <span class="required">*</span></label>
          <select name="gender" id="gender" required>
            <option value="">Select</option>
            <option value="male">Man</option>
            <option value="female">Woman</option>
            <option value="nonbinary">Non-binary</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="pronouns">Pronouns</label>
          <select name="pronouns" id="pronouns">
            <option value="">Select</option>
            <option>he/him</option>
            <option>she/her</option>
            <option>they/them</option>
            <option>other</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="location">Location <span class="required">*</span></label>
          <input type="text" name="location" id="location" placeholder="City, Country" required>
        </div>
        <div class="form-group">
          <label for="ethnicity">Ethnicity <span style="font-weight:300;color:var(--text-hint)">(optional)</span></label>
          <select name="ethnicity" id="ethnicity">
            <option value="">Prefer not to say</option>
            <option>Asian</option>
            <option>Black / African</option>
            <option>Hispanic / Latino</option>
            <option>Middle Eastern</option>
            <option>Mixed</option>
            <option>White / Caucasian</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="height">Height</label>
        <div class="slider-val" id="heightVal">5′ 7″ (170 cm)</div>
        <div class="slider-wrap">
          <input type="range" id="heightSlider" name="height" min="140" max="220" value="170" oninput="updateHeight(this.value)">
        </div>
        <div class="slider-labels"><span>4′ 7″</span><span>7′ 3″</span></div>
      </div>
    </div>

    <!-- ── Career & Education ───────────────────────── -->
    <div class="card">
      <div class="card-title">
        <div class="card-icon">✦</div>
        Career &amp; education
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="job">Job title</label>
          <input type="text" name="job" id="job" placeholder="e.g. Product designer">
        </div>
        <div class="form-group">
          <label for="company">Company</label>
          <input type="text" name="company" id="company" placeholder="Where you work">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="education">Education</label>
          <select name="education" id="education">
            <option value="">Select level</option>
            <option>High school</option>
            <option>Some college</option>
            <option>Bachelor's degree</option>
            <option>Master's degree</option>
            <option>PhD / Doctorate</option>
            <option>Trade school</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="school">School / University</label>
          <input type="text" name="school" id="school" placeholder="Where you studied">
        </div>
      </div>
    </div>

    <!-- ── About You ────────────────────────────────── -->
    <div class="card">
      <div class="card-title">
        <div class="card-icon">◈</div>
        About you
      </div>

      <div class="form-group">
        <label for="bio">Bio <span class="required">*</span></label>
        <div class="textarea-wrap">
          <textarea name="bio" id="bio" rows="5" placeholder="Write something genuine about yourself — your personality, what you're passionate about, or what makes you laugh…" maxlength="500" oninput="updateCharCount(this)" required></textarea>
          <span class="char-count" id="bioCount">0 / 500</span>
        </div>
        <p class="field-hint">Profiles with thoughtful bios get 3× more matches.</p>
      </div>

      <div class="form-group">
        <label>Interests</label>
        <div class="tags-input-wrap" id="tagsWrap" onclick="focusTags()">
          <input type="text" class="tags-text-input" id="tagsInput" placeholder="Type and press Enter…" onkeydown="handleTagInput(event)">
        </div>
        <input type="hidden" name="interests" id="interestsHidden">
        <div class="tag-suggestions">
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Photography</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Hiking</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Coffee</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Travel</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Cooking</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Music</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Fitness</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Reading</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Art</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Gaming</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Yoga</button>
          <button type="button" class="tag-suggest" onclick="addTagSuggest(this)">Dogs</button>
        </div>
      </div>

      <div class="form-group">
        <label>Looking for</label>
        <div class="toggle-group">
          <div class="toggle-option">
            <input type="radio" name="looking_for" id="lf-rel" value="relationship">
            <label for="lf-rel"><span class="opt-icon">💞</span>Relationship</label>
          </div>
          <div class="toggle-option">
            <input type="radio" name="looking_for" id="lf-casual" value="casual">
            <label for="lf-casual"><span class="opt-icon">☀</span>Something casual</label>
          </div>
          <div class="toggle-option">
            <input type="radio" name="looking_for" id="lf-friends" value="friends">
            <label for="lf-friends"><span class="opt-icon">◎</span>New friends</label>
          </div>
          <div class="toggle-option">
            <input type="radio" name="looking_for" id="lf-unsure" value="unsure">
            <label for="lf-unsure"><span class="opt-icon">◈</span>Not sure yet</label>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Lifestyle ─────────────────────────────────── -->
    <div class="card">
      <div class="card-title">
        <div class="card-icon">❋</div>
        Lifestyle
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="religion">Religion</label>
          <select name="religion" id="religion">
            <option value="">Prefer not to say</option>
            <option>Agnostic</option>
            <option>Atheist</option>
            <option>Buddhist</option>
            <option>Christian</option>
            <option>Hindu</option>
            <option>Jewish</option>
            <option>Muslim</option>
            <option>Sikh</option>
            <option>Spiritual</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="politics">Politics</label>
          <select name="politics" id="politics">
            <option value="">Prefer not to say</option>
            <option>Liberal</option>
            <option>Moderate</option>
            <option>Conservative</option>
            <option>Apolitical</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="form-row thirds">
        <div class="form-group">
          <label for="drinking">Drinking</label>
          <select name="drinking" id="drinking">
            <option value="">Select</option>
            <option>Never</option>
            <option>Rarely</option>
            <option>Socially</option>
            <option>Regularly</option>
          </select>
        </div>
        <div class="form-group">
          <label for="smoking">Smoking</label>
          <select name="smoking" id="smoking">
            <option value="">Select</option>
            <option>Never</option>
            <option>Rarely</option>
            <option>Socially</option>
            <option>Regularly</option>
          </select>
        </div>
        <div class="form-group">
          <label for="kids">Kids</label>
          <select name="kids" id="kids">
            <option value="">Select</option>
            <option>Don't have, don't want</option>
            <option>Don't have, open to</option>
            <option>Don't have, want</option>
            <option>Have, don't want more</option>
            <option>Have, open to more</option>
          </select>
        </div>
      </div>
    </div>

    <!-- ── Submit ────────────────────────────────────── -->
    <div class="submit-area">
      <p class="submit-note">Your profile will be reviewed and activated within a few minutes. You can edit it anytime.</p>
      <div class="submit-btns">
        <button type="button" class="btn-save-draft">Save draft</button>
        <button type="submit" class="btn-submit-main">Save profile →</button>
      </div>
    </div>

  </form>
</div>

<script>
/* ── Avatar preview ── */
document.getElementById('profilePic').addEventListener('change', function () {
  const file = this.files[0];
  if (file) {
    const r = new FileReader();
    r.onload = e => document.getElementById('avatarPreview').src = e.target.result;
    r.readAsDataURL(file);
  }
});

/* ── Photo slots FIXED ── */
function triggerSlot(index) {
  document.getElementById("file" + index).click();
}

for (let i = 0; i < 5; i++) {
  document.getElementById("file" + i).addEventListener("change", function (e) {
    const file = e.target.files[0];

    if (file) {
      const reader = new FileReader();

      reader.onload = function (event) {
        const img = document.getElementById("img" + i);
        img.src = event.target.result;
        img.style.display = "block";
      };

      reader.readAsDataURL(file);
    }
  });
}

function removeSlot(e, index) {
  e.stopPropagation();

  const img = document.getElementById("img" + index);
  img.src = "";
  img.style.display = "none";

  document.getElementById("file" + index).value = "";
}

/* ── Height slider ── */
function updateHeight(cm) {
  cm = parseInt(cm);
  const totalIn = Math.round(cm / 2.54);
  const ft = Math.floor(totalIn / 12);
  const inch = totalIn % 12;

  document.getElementById('heightVal').textContent =
    ft + '′ ' + inch + '″ (' + cm + ' cm)';

  const pct = ((cm - 140) / (220 - 140)) * 100;
  document.getElementById('heightSlider').style.background =
    `linear-gradient(to right, var(--coral) 0%, var(--coral) ${pct}%, var(--border-md) ${pct}%)`;
}
updateHeight(170);

/* ── Bio char counter ── */
function updateCharCount(el) {
  const count = el.value.length;
  const counter = document.getElementById('bioCount');

  counter.textContent = count + ' / 500';
  counter.classList.toggle('warn', count > 440);
}

/* ── Interest tags ── */
const tags = [];

function renderTags() {
  const wrap = document.getElementById('tagsWrap');
  wrap.querySelectorAll('.tag-pill').forEach(p => p.remove());

  const input = document.getElementById('tagsInput');

  tags.forEach((t, i) => {
    const pill = document.createElement('span');
    pill.className = 'tag-pill';
    pill.innerHTML = t + '<button type="button" onclick="removeTag(' + i + ')">✕</button>';
    wrap.insertBefore(pill, input);
  });

  document.getElementById('interestsHidden').value = tags.join(',');
}

function handleTagInput(e) {
  if ((e.key === 'Enter' || e.key === ',') && e.target.value.trim()) {
    e.preventDefault();

    const val = e.target.value.trim().replace(/,$/, '');

    if (val && !tags.includes(val) && tags.length < 15) {
      tags.push(val);
      e.target.value = '';
      renderTags();
    }
  } 
  else if (e.key === 'Backspace' && !e.target.value && tags.length) {
    tags.pop();
    renderTags();
  }
}

function removeTag(i) {
  tags.splice(i, 1);
  renderTags();
}

function focusTags() {
  document.getElementById('tagsInput').focus();
}

function addTagSuggest(btn) {
  const val = btn.textContent.trim();

  if (!tags.includes(val) && tags.length < 15) {
    tags.push(val);
    renderTags();

    btn.style.opacity = '.4';
    btn.style.pointerEvents = 'none';
  }
}
</script>
</body>
</html>
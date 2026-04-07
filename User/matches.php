<?php
include 'header.php';
include '../Connection/db.php';

$user_id   = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name']    ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT user_id, name, profile_picture, age, education, school, bio, interests, looking_for
    FROM profiles
    WHERE user_id != ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Matches — SwipeVibe</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root {
      --coral:        #D85A30;
      --coral-light:  #FAECE7;
      --coral-mid:    #F0997B;
      --coral-dark:   #993C1D;
      --bg:           #FAFAF8;
      --bg-card:      #FFFFFF;
      --bg-subtle:    #F4F3EF;
      --text-primary: #1A1916;
      --text-muted:   #7A7870;
      --text-hint:    #B0AEA8;
      --border:       rgba(26,25,22,.10);
      --border-md:    rgba(26,25,22,.18);
      --radius-sm:    8px;
      --radius-md:    14px;
      --radius-lg:    20px;
      --shadow-card:  0 2px 20px rgba(26,25,22,.06);
      --shadow-hover: 0 8px 32px rgba(26,25,22,.12);
      --font-display: 'Playfair Display', Georgia, serif;
      --font-body:    'DM Sans', sans-serif;
      --transition:   .22s cubic-bezier(.4,0,.2,1);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font-body);
    background: var(--bg);
    color: var(--text-primary);
    min-height: 100vh;
  }

  /* ── Page Header ── */
  .page-header {
    background: var(--bg-card);
    border-bottom: 1px solid var(--border);
    padding: 40px 24px 32px;
    text-align: center;
  }

  .page-header .label {
    display: inline-block;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--coral);
    background: var(--coral-light);
    padding: 4px 14px;
    border-radius: 99px;
    margin-bottom: 14px;
  }

  .page-header h2 {
    font-family: var(--font-display);
    font-size: 2.1rem;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.2;
    margin-bottom: 8px;
  }

  .page-header p { font-size: 14px; color: var(--text-muted); }

  /* ── Grid ── */
  .matches {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
    padding: 36px 28px 60px;
    max-width: 1100px;
    margin: 0 auto;
  }

  /* ── Card ── */
  .match-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    position: relative;
  }

  .match-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    border-color: var(--border-md);
  }

  /* ── Full photo banner ── */
  .card-photo {
    position: relative;
    width: 100%;
    height: 320px;
    overflow: hidden;
    flex-shrink: 0;
  }

  .card-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    transition: transform .4s cubic-bezier(.4,0,.2,1);
  }

  .match-card:hover .card-photo img {
    transform: scale(1.04);
  }

  /* gradient overlay at bottom of photo */
  .card-photo::after {
    content: '';
    position: absolute;
    left: 0; right: 0; bottom: 0;
    height: 55%;
    background: linear-gradient(to top, rgba(20,18,16,.72) 0%, transparent 100%);
    pointer-events: none;
  }

  /* name + age + online dot overlaid on photo */
  .photo-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 16px 18px;
    z-index: 2;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 10px;
  }

  .photo-overlay-name {
    font-family: var(--font-display);
    font-size: 20px;
    font-weight: 600;
    color: #fff;
    line-height: 1.2;
    text-shadow: 0 1px 6px rgba(0,0,0,.3);
  }

  .photo-overlay-name span {
    font-size: 15px;
    font-weight: 400;
    opacity: .9;
  }

  .online-badge {
    display: none;
    align-items: center;
    gap: 5px;
    background: rgba(255,255,255,.18);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,.3);
    color: #fff;
    font-size: 11px;
    font-weight: 500;
    padding: 4px 10px;
    border-radius: 99px;
    white-space: nowrap;
    flex-shrink: 0;
  }

  .online-badge .dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #3bbf7a;
    flex-shrink: 0;
  }

  /* ── Card Body ── */
  .card-body {
    padding: 18px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  /* Education pill */
  .edu-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    color: var(--text-muted);
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    padding: 5px 12px;
    border-radius: 99px;
    align-self: flex-start;
  }

  .edu-pill svg {
    width: 11px; height: 11px;
    stroke: var(--coral-mid);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
  }

  /* Bio */
  .bio-text {
    font-size: 13px;
    color: var(--text-muted);
    line-height: 1.7;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Interests */
  .tags-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--text-hint);
    margin-bottom: 8px;
  }

  .tags-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .tag {
    background: var(--coral-light);
    color: var(--coral-dark);
    font-size: 11.5px;
    font-weight: 500;
    padding: 4px 12px;
    border-radius: 99px;
    border: 1px solid rgba(216,90,48,.12);
    white-space: nowrap;
  }

  /* ── Card Footer ── */
  .card-footer-row {
    padding: 14px 20px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .looking-pill {
    font-size: 11px;
    font-weight: 500;
    color: var(--coral-dark);
    background: var(--coral-light);
    padding: 5px 12px;
    border-radius: 99px;
    border: 1px solid rgba(216,90,48,.15);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 140px;
  }

  .chat-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--coral);
    color: #fff;
    padding: 9px 20px;
    border-radius: var(--radius-md);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    font-family: var(--font-body);
    transition: background var(--transition), transform var(--transition);
    flex-shrink: 0;
  }

  .chat-btn:hover { background: var(--coral-dark); color: #fff; transform: scale(1.02); }
  .chat-btn:active { transform: scale(.97); }

  .chat-btn svg {
    width: 13px; height: 13px;
    stroke: #fff; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    flex-shrink: 0;
  }

  .unread-badge {
    background: #fff;
    color: var(--coral-dark);
    font-size: 10px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 99px;
    display: none;
    line-height: 1.6;
  }

  /* Empty state */
  .no-users {
    text-align: center;
    color: var(--text-muted);
    padding: 80px 20px;
    font-size: 15px;
    grid-column: 1 / -1;
  }

  .no-users .icon { font-size: 40px; margin-bottom: 12px; display: block; opacity: .4; }
</style>
</head>
<body>

<div class="page-header">
  <div class="label">Discover</div>
  <h2>People you may know</h2>
  <p>Start a conversation with someone new</p>
</div>

<div class="matches">
<?php if (empty($users)): ?>
  <div class="no-users">
    <span class="icon">🔍</span>
    No other users found yet.
  </div>
<?php else: ?>
  <?php foreach ($users as $u):
    $interests = array_filter(array_map('trim', explode(',', $u['interests'] ?? '')));
    $eduLabel  = trim(($u['education'] ?? '') . (!empty($u['school']) ? ', ' . $u['school'] : ''));
  ?>
  <div class="match-card" data-userid="<?= (int)$u['user_id'] ?>">

    <!-- Full photo banner -->
    <div class="card-photo">
      <img
        src="<?= htmlspecialchars($u['profile_picture']) ?>"
        alt="<?= htmlspecialchars($u['name']) ?>"
        onerror="this.src='assets/default-avatar.png'"
      >
      <div class="photo-overlay">
        <div class="photo-overlay-name">
          <?= htmlspecialchars($u['name']) ?>
          <?php if (!empty($u['age'])): ?>
            <span>, <?= (int)$u['age'] ?></span>
          <?php endif; ?>
        </div>
        <span class="online-badge" id="dot-<?= (int)$u['user_id'] ?>">
          <span class="dot"></span>
          Online
        </span>
      </div>
    </div>

    <!-- Body -->
    <div class="card-body">

      <?php if (!empty($eduLabel)): ?>
      <span class="edu-pill">
        <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        <?= htmlspecialchars($eduLabel) ?>
      </span>
      <?php endif; ?>

      <?php if (!empty($u['bio'])): ?>
      <p class="bio-text"><?= htmlspecialchars($u['bio']) ?></p>
      <?php endif; ?>

      <?php if (!empty($interests)): ?>
      <div>
        <div class="tags-label">Interests</div>
        <div class="tags-wrap">
          <?php foreach (array_slice($interests, 0, 5) as $interest): ?>
            <span class="tag"><?= htmlspecialchars($interest) ?></span>
          <?php endforeach; ?>
          <?php if (count($interests) > 5): ?>
            <span class="tag">+<?= count($interests) - 5 ?> more</span>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>

    <!-- Footer -->
    <div class="card-footer-row">
      <?php if (!empty($u['looking_for'])): ?>
        <span class="looking-pill" title="<?= htmlspecialchars($u['looking_for']) ?>">
          <?= htmlspecialchars($u['looking_for']) ?>
        </span>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <a
        href="chat_user.php?user_id=<?= (int)$u['user_id'] ?>&name=<?= urlencode($u['name']) ?>"
        class="chat-btn"
      >
        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Chat
        <span class="unread-badge" id="badge-<?= (int)$u['user_id'] ?>">0</span>
      </a>
    </div>

  </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const myId = <?= (int)$user_id ?>;
const socket = io("http://localhost:3000");
socket.emit("user_connected", { userId: myId });

socket.on("receive_message", data => {
  if (data.receiverId != myId) return;
  const badge = document.getElementById(`badge-${data.senderId}`);
  if (!badge) return;
  badge.innerText = (parseInt(badge.innerText) || 0) + 1;
  badge.style.display = "inline-block";
});

socket.on("update_user_status", data => {
  const dot = document.getElementById(`dot-${data.userId}`);
  if (!dot) return;
  dot.style.display = data.status === "online" ? "inline-flex" : "none";
});
</script>
</body>
</html>
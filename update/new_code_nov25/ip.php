<?php
// ip.php - International Program page (content only; header/sidebar provided by new_d.php)
if (!session_start()) session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$name = isset($_SESSION['name']) ? $_SESSION['name'] : '';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// include header & sidebar (same approach as bos.php)
// make sure new_d.php exists in same folder. If it's in another folder, adjust the path.
$included = @include_once __DIR__ . '/new_d.php';
if ($included === false) {
    // Helpful error so you know include failed
    echo '<div style="padding:20px; color:#9b1c1c; font-weight:700;">Include error: new_d.php not found in ' . htmlspecialchars(__DIR__) . '. Please put new_d.php in this directory or update the include path.</div>';
    // Do not exit — let page show the form anyway if you want
}
?>
<!-- Main Content Area -->
<main class="main-content" id="mainContent">
  <style>
    /* Ensure main-content aligns with your sidebar/header layout */
    .main-content {
      margin-left: 280px !important;   /* space for the sidebar */
      padding: 24px 28px !important;
      min-height: calc(100vh - 100px) !important;
      background: var(--gray-50);
    }
    @media (max-width:1199px){ .main-content { margin-left: 0 !important; } }

    /* Card container */
    .container {
      max-width: 880px;
      width: 100%;
      background: #ffffff;
      margin: 20px auto;            /* centers the card in the available main area */
      padding: 26px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(35,47,64,0.06);
    }

    /* Reused styles for form */
    .header { display:flex; align-items:center; gap:14px; margin-bottom:14px; }
    .accent-bar { width:4px; height:28px; background:#ff7a00; border-radius:4px; }
    .title { font-size:20px; font-weight:700; color:#0f1724; }
    .subtitle { color:#67748a; font-size:13px; margin-top:6px; }

    .section { border:1px solid #e6eef6; border-radius:10px; padding:14px; margin-top:18px; background:#fff; }
    .section-row { display:flex; align-items:flex-start; gap:12px; }
    .section-checkbox { margin-top:6px; transform:translateY(2px); flex:0 0 28px; }
    .section-content { flex:1; }
    label.section-label { font-weight:600; display:block; margin-bottom:8px; }
    input[type=text], input[type=date], textarea, select { width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e6eef6; font-size:14px; background:transparent; }
    textarea { min-height:90px; resize:vertical; }
    .row { display:flex; gap:12px; margin-top:8px; }
    .col { flex:1; }
    .files { margin-top:10px; }
    .hint { font-size:13px; color:#67748a; margin-top:6px; }
    .btn-row { display:flex; justify-content:flex-start; margin-top:18px; }
    .btn { background:#ff7a00; color:#fff; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600; font-size:14px; }

    @media (max-width:640px){ .row { flex-direction:column; } .container{ padding:18px; margin:12px; } }
  </style>

   <div class="container" role="region" aria-label="International Program form">
    <div class="header">
      <div class="accent-bar" aria-hidden="true"></div>
      <div>
        <div class="title">International Program Details</div>
        <div class="subtitle">Add collaboration, MoU, workshops, joint research and more</div>
      </div>
    </div>

    <form action="save_ip.php" method="post" enctype="multipart/form-data" novalidate>

      <!-- MAIN SECTION -->
      <div class="section">
        <div class="section-row">
          <div class="section-checkbox">
            <input type="checkbox" data-section-checkbox="international_section" checked aria-label="Enable International Program section">
          </div>

          <div class="section-content">
            <label class="section-label">International Program Activity</label>

            <div id="international_section">
              <label style="font-size:13px;">Type of Activity</label>
              <select name="activity_type" required>
                <option value="">-- Select --</option>
                <option>Collaboration</option>
                <option>MoU</option>
                <option>Guest Lecture</option>
                <option>Workshop</option>
                <option>Joint Research projects</option>
                <option>Funding</option>
                <option>Innovation</option>
                <option>Exchange program and collaboration</option>
                <option>Industrial Visit</option>
                <option>Conference Presentation</option>
                <option>Training Program</option>
                <option>Other</option>
              </select>

              <div class="row" style="margin-top:12px;">
                <div class="col">
                  <label style="font-size:13px;">Title / Name of Activity</label>
                  <input type="text" name="title" required>
                </div>
              </div>

              <label style="font-size:13px; margin-top:12px;">Description / Purpose</label>
              <textarea name="description" required></textarea>

              <label style="font-size:13px; margin-top:12px;">Coordinator Role</label>
              <input type="text" name="coordinator_role" placeholder="Coordinator / Co-Coordinator" required>

              <div class="row" style="margin-top:12px;">
                <div class="col">
                  <label style="font-size:13px;">Start Date</label>
                  <input type="date" name="start_date" required>
                </div>
                <div class="col">
                  <label style="font-size:13px;">End Date</label>
                  <input type="date" name="end_date">
                </div>
              </div>

              <label style="font-size:13px; margin-top:12px;">Mode</label>
              <select name="mode" required>
                <option value="">-- Select --</option>
                <option>Online</option>
                <option>Offline</option>
                <option>Hybrid</option>
              </select>

            </div>
          </div>
        </div>
      </div>

      <!-- PARTNER SECTION -->
      <div class="section">
        <div class="section-row">
          <div class="section-checkbox">
            <input type="checkbox" data-section-checkbox="partner_section" checked aria-label="Enable Partner section">
          </div>

          <div class="section-content">
            <label class="section-label">Partner / International Organization</label>

            <div id="partner_section">
              <div class="row">
                <div class="col">
                  <label style="font-size:13px;">Foreign University / Organization</label>
                  <input type="text" name="partner_name">
                </div>
                <div class="col">
                  <label style="font-size:13px;">Country</label>
                  <input type="text" name="country">
                </div>
              </div>

              <label style="font-size:13px; margin-top:12px;">Department / Faculty Contact</label>
              <input type="text" name="contact_person">

              <div class="files">
                <label style="font-size:13px;">Upload Documents (Multiple)</label>
                <input type="file" name="documents[]" multiple accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">
                <div class="hint">Upload MoUs, letters, certificates, etc.</div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- SUBMIT BUTTON -->
      <div class="btn-row">
        <button class="btn" type="submit">Submit</button>
      </div>

    </form>
  </div>
</main>

<script>
  // Toggle enabling/disabling inputs for each section based on checkbox
  function toggleSection(cb, secId){
    const container = document.getElementById(secId);
    if(!container) return;
    if(cb.checked){
      container.classList.remove('disabled');
      container.querySelectorAll('input, textarea, select').forEach(i=>i.removeAttribute('disabled'));
    } else {
      container.classList.add('disabled');
      container.querySelectorAll('input, textarea, select').forEach(i=>i.setAttribute('disabled','true'));
    }
  }

  window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-section-checkbox]').forEach(cb => {
      const id = cb.getAttribute('data-section-checkbox');
      toggleSection(cb, id);
      cb.addEventListener('change', () => toggleSection(cb, id));
    });
  });
</script>

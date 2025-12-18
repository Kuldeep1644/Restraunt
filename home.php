<?php
// home.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Taj Indian - Fine Dining</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fonts & icons -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <style>
    :root{
      --accent: #f8b400;
      --accent-dark: #e0a700;
      --brand: #e63946;
      --success: #0b8b3d;
      --muted: #6c6c6c;
      --card-bg: #ffffff;
      --glass: rgba(255,255,255,0.85);
    }
    body{ font-family: 'Poppins', sans-serif; color:#111; margin-top:70px; padding-bottom:70px; background: linear-gradient(180deg,#fff 0%, #fbfbfb 100%); }

    /* Reservation area styling (attractive) */
    .reservation-section { background: linear-gradient(180deg, #f8f6f2 0%, #fafafa 100%); padding:48px 0; }
    .reservation-box {
      max-width: 900px;
      margin: 0 auto;
      background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(255,255,255,0.95));
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(16,24,40,0.08);
      padding: 26px;
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.03);
    }

    /* decorative pattern */
    .reservation-box::after {
      content: "";
      position: absolute;
      right: -120px;
      top: -60px;
      width: 360px;
      height: 360px;
      background: radial-gradient(circle at 30% 30%, rgba(232,79,79,0.06), transparent 20%),
                  radial-gradient(circle at 70% 70%, rgba(248,180,0,0.05), transparent 25%);
      transform: rotate(15deg);
      pointer-events: none;
    }

    .reserve-header {
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:16px;
      margin-bottom:18px;
    }
    .reserve-title {
      font-family: 'Playfair Display', serif;
      font-size:22px;
      font-weight:700;
      color:#111;
      margin:0;
    }
    .reserve-sub { color:var(--muted); font-size:14px; margin:0; }

    /* progress pills */
    .progress-pills { display:flex; gap:10px; align-items:center; }
    .pill {
      padding:6px 14px;
      border-radius:999px;
      font-size:13px;
      color:var(--muted);
      background:transparent;
      border:1px solid rgba(0,0,0,0.04);
      transition: all .25s ease;
    }
    .pill.active {
      background: linear-gradient(90deg, var(--brand), var(--accent));
      color:#fff;
      box-shadow: 0 6px 18px rgba(230,57,70,0.12);
      border: none;
    }

    /* form style */
    .form-floating .form-control { border-radius:10px; padding:1.25rem .9rem; }
    .input-icon {
      display:flex;
      align-items:center;
      gap:10px;
      background:#fff;
      border-radius:10px;
      padding:10px 12px;
      border:1px solid rgba(0,0,0,0.06);
      box-shadow: 0 6px 18px rgba(11,13,16,0.02);
    }
    .input-icon i { color:var(--brand); font-size:18px; width:26px; text-align:center; }

    .form-label { font-weight:600; color:#333; margin-bottom:6px; }

    .btn-continue {
      background: linear-gradient(90deg,var(--brand), var(--accent));
      color:#fff;
      border:none;
      padding:10px 26px;
      border-radius:999px;
      box-shadow: 0 8px 18px rgba(230,57,70,0.12);
      transition: transform .12s ease, box-shadow .12s ease;
    }
    .btn-continue:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(230,57,70,0.16); }

    .btn-confirm {
      background: linear-gradient(90deg,var(--success), #198754);
      color:#fff;
      border:none;
      padding:10px 26px;
      border-radius:999px;
      box-shadow: 0 8px 18px rgba(11,139,61,0.12);
    }
    .btn-outline-edit {
      border:1px solid rgba(0,0,0,0.06);
      background:#fff;
      padding:8px 18px;
      border-radius:999px;
      color:#333;
    }

    .summary-row { display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px dashed rgba(0,0,0,0.04); }
    .summary-row .label { color:var(--muted); font-size:14px; }
    .summary-row .value { font-weight:600; }

    /* small helper */
    .small-muted { color:var(--muted); font-size:13px; }

    @media (max-width:767px) {
      .reservation-box { padding:18px; border-radius:12px; }
      .reserve-title { font-size:20px; }
      .input-icon { padding:8px; }
    }
  </style>
</head>
<body>

  <!-- include your nav -->
  <?php include 'nav.php'; ?>

  <!-- (omitted other page sections for brevity above) -->
  <br><br>

  <!-- ===== Attractive 2-step Reservation Form ===== -->
  <section id="reservation" class="reservation-section">
    <div class="container">
      <div class="reservation-box">

        <div class="reserve-header">
          <div>
            <h3 class="reserve-title">Reserve a table</h3>
            <p class="reserve-sub">Quick & secure booking — review before confirmation</p>
          </div>

          <div class="progress-pills" aria-hidden="true">
            <div id="pillStep1" class="pill active">Step 1 — Details</div>
            <div id="pillStep2" class="pill">Step 2 — Review</div>
          </div>
        </div>

        <!-- STEP 1 -->
        <div id="step1">
          <form id="reserveForm" method="post" action="reservations.php" novalidate>
            <input type="hidden" name="integration" value="webhook">

            <div class="row g-3 align-items-end">
              <div class="col-md-3">
                <label class="form-label">Party size</label>
                <div class="input-icon">
                  <i class="bi bi-people-fill"></i>
                  <select name="guests" class="form-select" required>
                    <?php for($i=1;$i<=36;$i++): ?>
                      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <label class="form-label">Date</label>
                <div class="input-icon">
                  <i class="bi bi-calendar-event-fill"></i>
                  <input type="date" name="date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
              </div>

              <div class="col-md-3">
                <label class="form-label">Time</label>
                <div class="input-icon">
                  <i class="bi bi-clock-fill"></i>
                  <input type="time" name="time" class="form-control" required>
                </div>
              </div>

              <div class="col-md-3">
                <label class="form-label">Seating area</label>
                <div class="input-icon">
                  <i class="bi bi-geo-alt-fill"></i>
                  <select name="seating" class="form-select" required>
                    <option value="Indoor">Indoor</option>
                    <option value="Outdoor">Outdoor</option>
                    <option value="Private Room">Private Room</option>
                    <option value="Bar">Bar</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">First name</label>
                <div class="input-icon">
                  <i class="bi bi-person-fill"></i>
                  <input type="text" name="first_name" class="form-control" placeholder="Your first name" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Last name</label>
                <div class="input-icon">
                  <i class="bi bi-person-badge-fill"></i>
                  <input type="text" name="last_name" class="form-control" placeholder="Your last name" required>
                </div>
              </div>

              <div class="col-md-4">
                <label class="form-label">Country code</label>
                <div class="input-icon">
                  <i class="bi bi-telephone-fill"></i>
                  <select name="phone_code" class="form-select country-code" required>
                    <option value="+34" selected>Spain (+34)</option>
                    <option value="+44">UK (+44)</option>
                    <option value="+1">USA (+1)</option>
                    <option value="+91">India (+91)</option>
                  </select>
                </div>
              </div>

              <div class="col-md-8">
                <label class="form-label">Phone number</label>
                <div class="input-icon">
                  <i class="bi bi-phone"></i>
                  <input type="tel" name="phone" class="form-control" placeholder="e.g. 612345678" required pattern="[\d\s\-()+]+">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email</label>
                <div class="input-icon">
                  <i class="bi bi-envelope-fill"></i>
                  <input type="email" name="email" class="form-control" placeholder="you@gmail.com" required>
                </div>
              </div>

              <div class="col-12">
                <label class="form-label">Special requests</label>
                <div class="input-icon" style="padding:12px;">
                  <i class="bi bi-chat-left-dots-fill"></i>
                  <textarea name="notes" rows="3" class="form-control" placeholder="Allergies, celebration notes, accessibility needs..."></textarea>
                </div>
              </div>

              <div class="col-12 text-end mt-2">
                <button type="button" id="continueBtn" class="btn-continue">Continue</button>
              </div>
            </div>
          </form>
        </div>

        <!-- STEP 2: REVIEW -->
        <div id="step2" style="display:none;">
          <div class="mb-3">
            <p class="small-muted">Please review your booking details below. Use <strong>Edit</strong> to go back and change anything.</p>
          </div>

          <div class="mb-3">
            <div class="summary-row"><div class="label">Name</div><div class="value" id="summary_name">—</div></div>
            <div class="summary-row"><div class="label">Phone</div><div class="value" id="summary_phone">—</div></div>
            <div class="summary-row"><div class="label">Email</div><div class="value" id="summary_email">—</div></div>
            <div class="summary-row"><div class="label">Party size</div><div class="value" id="summary_guests">—</div></div>
            <div class="summary-row"><div class="label">Date</div><div class="value" id="summary_date">—</div></div>
            <div class="summary-row"><div class="label">Time</div><div class="value" id="summary_time">—</div></div>
            <div class="summary-row"><div class="label">Seating</div><div class="value" id="summary_seating">—</div></div>
            <div class="summary-row"><div class="label">Notes</div><div class="value" id="summary_notes">—</div></div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-3">
            <button id="backFromReview" class="btn-outline-edit">Edit</button>

            <form id="confirmForm" method="post" action="reservations.php" style="margin:0;">
              <input type="hidden" name="integration" value="webhook">
              <input type="hidden" name="guests" id="h_guests">
              <input type="hidden" name="date" id="h_date">
              <input type="hidden" name="time" id="h_time">
              <input type="hidden" name="seating" id="h_seating">
              <input type="hidden" name="first_name" id="h_first_name">
              <input type="hidden" name="last_name" id="h_last_name">
              <input type="hidden" name="phone_code" id="h_phone_code">
              <input type="hidden" name="phone" id="h_phone">
              <input type="hidden" name="email" id="h_email">
              <input type="hidden" name="notes" id="h_notes">
              <button type="submit" class="btn-confirm">Confirm booking</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- rest of your page (gallery, footer) stays the same; include them below -->
  <!-- (for compactness I assume the rest of your original home.php sections (gallery, function-room, footer) follow here unchanged) -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  (function(){
    var form = document.getElementById('reserveForm');
    var continueBtn = document.getElementById('continueBtn');
    var step1 = document.getElementById('step1');
    var step2 = document.getElementById('step2');
    var goBack = document.getElementById('goBack'); // not used but kept
    var backFromReview = document.getElementById('backFromReview');

    var pill1 = document.getElementById('pillStep1');
    var pill2 = document.getElementById('pillStep2');

    function val(name) {
      var el = form.querySelector('[name="'+name+'"]');
      return el ? el.value.trim() : '';
    }

    function setPill(step) {
      if(step === 1) {
        pill1.classList.add('active'); pill2.classList.remove('active');
      } else {
        pill1.classList.remove('active'); pill2.classList.add('active');
      }
    }

    function validateForm() {
      if(!form.checkValidity()) { form.reportValidity(); return false; }
      if (!val('phone')) { alert('Please enter a phone number.'); return false; }
      return true;
    }

    continueBtn.addEventListener('click', function(){
      if (!validateForm()) return;

      // fill summary
      document.getElementById('summary_name').textContent = val('first_name') + ' ' + val('last_name');
      document.getElementById('summary_phone').textContent = val('phone_code') + ' ' + val('phone');
      document.getElementById('summary_email').textContent = val('email') || '—';
      document.getElementById('summary_guests').textContent = val('guests');
      document.getElementById('summary_date').textContent = val('date');
      document.getElementById('summary_time').textContent = val('time');
      document.getElementById('summary_seating').textContent = val('seating');
      document.getElementById('summary_notes').textContent = val('notes') || '—';

      // copy to hidden inputs for final submit
      document.getElementById('h_guests').value = val('guests');
      document.getElementById('h_date').value = val('date');
      document.getElementById('h_time').value = val('time');
      document.getElementById('h_seating').value = val('seating');
      document.getElementById('h_first_name').value = val('first_name');
      document.getElementById('h_last_name').value = val('last_name');
      document.getElementById('h_phone_code').value = val('phone_code');
      document.getElementById('h_phone').value = val('phone');
      document.getElementById('h_email').value = val('email');
      document.getElementById('h_notes').value = val('notes');

      // show step2
      step1.style.display = 'none';
      step2.style.display = 'block';
      setPill(2);
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    backFromReview.addEventListener('click', function(e){ e.preventDefault(); step2.style.display='none'; step1.style.display='block'; setPill(1); });

    document.getElementById('confirmForm').addEventListener('submit', function(){
      var btn = this.querySelector('button[type=submit]');
      btn.disabled = true;
      btn.textContent = 'Confirming...';
      return true;
    });

    // initialize
    setPill(1);
  })();
  </script>

</body>
</html>

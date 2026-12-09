<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Online Application and Registration Form built with HTML, CSS, JavaScript, jQuery, and PHP.">
  <title>Online Application &amp; Registration Form</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="page-wrapper">
    <header class="app-header">
      <span class="badge">Web Technology Assignment 2</span>
      <h1>Online Application &amp; Registration Portal</h1>
      <p>Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP</p>
    </header>

    <main>
      <section id="formContainer" class="card" aria-labelledby="form-heading">
        <div class="toolbar">
          <h2 id="form-heading">Applicant Registration Form</h2>
          <button type="button" class="btn btn-secondary" id="fillSampleBtn">Fill Sample Data</button>
        </div>

        <div id="formAlert" class="alert alert-danger" role="alert"></div>

        <form id="registrationForm" action="process.php" method="POST" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label for="fullName">Full Name <span class="required">*</span></label>
              <input type="text" id="fullName" name="fullName" placeholder="e.g., Sonal" required>
              <span class="error-msg" id="error-fullName"></span>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="required">*</span></label>
              <input type="email" id="email" name="email" placeholder="e.g., name@example.com" required>
              <span class="error-msg" id="error-email"></span>
            </div>

            <div class="form-group">
              <label for="phone">Mobile Number (10 digits) <span class="required">*</span></label>
              <input type="tel" id="phone" name="phone" maxlength="10" placeholder="e.g., 9876543210" required>
              <span class="error-msg" id="error-phone"></span>
            </div>

            <div class="form-group">
              <label for="dob">Date of Birth <span class="required">*</span></label>
              <input type="date" id="dob" name="dob" required>
              <span class="error-msg" id="error-dob"></span>
            </div>

            <div class="form-group">
              <span class="group-label">Gender <span class="required">*</span></span>
              <div class="options-row" role="radiogroup" aria-label="Gender">
                <label class="option-item">
                  <input type="radio" name="gender" value="Female"> Female
                </label>
                <label class="option-item">
                  <input type="radio" name="gender" value="Male"> Male
                </label>
                <label class="option-item">
                  <input type="radio" name="gender" value="Other"> Other
                </label>
              </div>
              <span class="error-msg" id="error-gender"></span>
            </div>

            <div class="form-group">
              <label for="program">Program / Department <span class="required">*</span></label>
              <select id="program" name="program" required>
                <option value="">-- Select Program --</option>
                <option value="B.E. Computer Science &amp; Engineering">B.E. Computer Science &amp; Engineering</option>
                <option value="B.E. Information Science &amp; Engineering">B.E. Information Science &amp; Engineering</option>
                <option value="B.E. Electronics &amp; Communication">B.E. Electronics &amp; Communication</option>
                <option value="MCA (Master of Computer Applications)">MCA (Master of Computer Applications)</option>
                <option value="M.Tech Software Engineering">M.Tech Software Engineering</option>
              </select>
              <span class="error-msg" id="error-program"></span>
            </div>

            <div class="form-group">
              <label for="semester">Current Semester <span class="required">*</span></label>
              <select id="semester" name="semester" required>
                <option value="">-- Select Semester --</option>
                <option value="1st Semester">1st Semester</option>
                <option value="3rd Semester">3rd Semester</option>
                <option value="5th Semester">5th Semester</option>
                <option value="7th Semester">7th Semester</option>
                <option value="Final Year / Graduate">Final Year / Graduate</option>
              </select>
              <span class="error-msg" id="error-semester"></span>
            </div>

            <div class="form-group">
              <label for="cgpa">CGPA / Percentage <span class="required">*</span></label>
              <input type="number" id="cgpa" name="cgpa" step="0.01" min="0" max="100" placeholder="e.g., 8.85 or 88.5" required>
              <span class="error-msg" id="error-cgpa"></span>
            </div>

            <div class="form-group full-width">
              <span class="group-label">Areas of Interest / Technical Skills <span class="required">*</span></span>
              <div class="options-row">
                <label class="option-item">
                  <input type="checkbox" name="skills[]" value="Web Development"> Web Development
                </label>
                <label class="option-item">
                  <input type="checkbox" name="skills[]" value="Cloud Computing"> Cloud Computing
                </label>
                <label class="option-item">
                  <input type="checkbox" name="skills[]" value="Artificial Intelligence &amp; ML"> Artificial Intelligence &amp; ML
                </label>
                <label class="option-item">
                  <input type="checkbox" name="skills[]" value="Cybersecurity"> Cybersecurity
                </label>
                <label class="option-item">
                  <input type="checkbox" name="skills[]" value="Database Systems"> Database Systems
                </label>
              </div>
              <span class="error-msg" id="error-skills"></span>
            </div>

            <div class="form-group full-width">
              <label for="address">Residential Address <span class="required">*</span></label>
              <textarea id="address" name="address" rows="3" placeholder="Enter your full street address, city, and PIN code" required></textarea>
              <span class="error-msg" id="error-address"></span>
            </div>

            <div class="form-group full-width">
              <label class="option-item">
                <input type="checkbox" id="declaration" name="declaration" value="Yes">
                <span>I hereby declare that all details provided in this application form are accurate. <span class="required">*</span></span>
              </label>
              <span class="error-msg" id="error-declaration"></span>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="submitBtn">Submit Application</button>
            <button type="reset" class="btn btn-secondary" id="resetBtn">Reset Form</button>
          </div>
        </form>
      </section>

      <!-- Formatted PHP response will render here on successful submission -->
      <section id="applicationResult" class="card" aria-live="polite"></section>
    </main>

    <footer class="site-footer">
      <p>Online Application Portal &middot; Powered by HTML, CSS, JavaScript, jQuery &amp; PHP</p>
    </footer>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="js/app.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Import Data | KAASUplan</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <div class="bg">
      <div class="container">
        <nav class="sidebar" id="sidebar">
          <div class="side-logo">
            <img src="logo1.jpg" alt="" />
            <p>KaasuPlan</p>
          </div>
          <div class="user-greeting"><h3>Welcome, <?php include 'greeting.php'; echo $name; ?>!</h3></div>
          <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="data.php">📁 Import Data</a></li>
            <li><a href="tracker_new1.php">📌 Tracker</a></li>
          </ul>
          <a href="logout.php" id="logoutBtn" class="logout-btn">Log Out</a>
        </nav>
        <main class="main">
          <h2>Import form</h2>
          <form id="importForm1" method="post" action="user_imp.php">
            
            <label>Age:</label>
            <input type="number" name="age" min="1" required />

            <label>Contact Number:</label>
            <input type="number" name="contact" required />

            <label>SALARY:</label>
            <input type="number" name="salary" min="0" />
                        
            <label>Marital Status:</label>
            <select name="maritalStatus" required>
              <option value="">--Select--</option>
              <option value="single">Single</option>
              <option value="married">Married</option>
              <option value="divorced">Divorced</option>
              <option value="widowed">Widowed</option>
            </select>

            <label>House Type:</label>
            <select name="houseType" id="houseType" required>
              <option value="">--Select--</option>
              <option value="own">Own</option>
              <option value="rental">Rental</option>
            </select>

            <div id="rentalSection" class="hidden">
              <label>Rental Amount:</label>
              <input type="number" name="rentalAmount" min="0" />

              <label>Rental due Date:</label>
              <input type="date" name="rentalDate" />
            </div>

            <label>Do you have EMI?</label>
            <select name="hasEmi" id="hasEmi" required>
              <option value="">--Select--</option>
              <option value="yes">Yes</option>
              <option value="no">No</option>
            </select>

            <div id="emiSection" class="hidden">
              <label>EMI Name:</label>
              <input type="text" name="emiName" />

              <label>EMI Amount:</label>
              <input type="number" name="emiAmount" min="0" />

              <label>EMI Start Date:</label>
              <input type="date" name="emiStartDate" />

              <label>EMI End Date:</label>
              <input type="date" name="emiEndDate" />

              <label>EMI due Date:</label>
              <input type="date" name="emiDate" />
            </div>

            <button type="submit">Submit</button>
          </form>
        </main>
      </div>
    </div>
    
  </body>
</html>
<script>
      const houseType = document.getElementById("houseType");
      const rentalSection = document.getElementById("rentalSection");
      const hasEmi = document.getElementById("hasEmi");
      const emiSection = document.getElementById("emiSection");

      houseType.addEventListener("change", () => {
        rentalSection.classList.toggle("hidden", houseType.value !== "rental");
      });

      hasEmi.addEventListener("change", () => {
        emiSection.classList.toggle("hidden", hasEmi.value !== "yes");
      });

      document
        .getElementById("importForm")
        .addEventListener("submit", function (e) {
          e.preventDefault();
          const data = new FormData(this);
          const obj = {};
          data.forEach((value, key) => (obj[key] = value));
          console.log("Import Form Data:", obj);
        });
</script>
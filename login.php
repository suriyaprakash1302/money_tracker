<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login/Register Page</title>
    <style>
      * {
        box-sizing: border-box;
        font-family: "Segoe UI", sans-serif;
      }

      body {
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #449c49, #f5f57a);
        width: 100%;
        height: 100vh;
        justify-content: center;
      }
      .logo {
        width: 200px;
        height: 100px;
        align-items: center;
        text-align: center;
        margin-left: 0px;
        display: inline;
      }
      .logo img {
        width: 100px;
        margin-top: 40px;
        border-radius: 50%;
        align-items: center;
        justify-items: center;
        margin-left: 45%;
      }
      .logo h1 {
        margin: 0;
      }

      .container {
        margin-top: 30px;
        margin-left: 38.5%;
        background: transparent;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        width: 300px;
        height: 400px;
        text-align: center;
      }

      h2 {
        margin-bottom: 20px;
        color: #333;
      }

      .btn {
        width: 60%;
        padding: 12px;
        margin: 10px 0;
        margin-top: 30px;
        font-size: 16px;
        border: none;
        border-radius: 20px 0 20px 0;
        cursor: pointer;
        transition: 0.3s;
      }

      .btn-login {
        background-color: #3498db;
        color: white;
      }

      .btn-login:hover {
        background-color: #6b6b3d;
      }

      .btn-register {
        background-color: #2ecc71;
        color: white;
      }

      .btn-register:hover {
        background-color: #2a4a33;
      }

      .form {
        display: none;
        text-align: center;
      }

      .form input {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
      }

      .form button {
        width: 100%;
        padding: 10px;
        background-color: #34495e;
        color: white;
        border: none;
        border-radius: 8px;
        margin-top: 10px;
        cursor: pointer;
      }

      .back {
        margin-top: 15px;
        background: none;
        border: none;
        color: #3498db;
        cursor: pointer;
        text-decoration: underline;
        font-size: 14px;
      }

      .custom-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #2ecc71;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        font-size: 16px;
        z-index: 1000;
        opacity: 1;
        transition: opacity 0.5s ease-in-out;
      }

      .custom-alert.hidden {
        opacity: 0;
        pointer-events: none;
      }
    </style>
  </head>
  <body>
    <div class="logo">
      <img src="logo1.jpg" alt="" />
      <h1>KaasuPlan</h1>
    </div>
    <div class="container">
      <!-- Main buttons -->
      <div id="main-buttons">
        <h2>Welcome</h2>
        <button class="btn btn-login" onclick="showForm('login')">Login</button>
        <button class="btn btn-register" onclick="showForm('register')">
          Register
        </button>
        <p>Login to track.</p>
        <p>Register to start tracking.</p>
      </div>

      <!-- Login Form -->
      <form action="login_process.php" method="post" id="login_form" class="form">
        <h2>Login</h2>
        <input type="email" id="email" name="email" placeholder="E-mail" require/>
        <input type="password" id="password" name="password" placeholder="Password" require/>
        <button type="submit" id="submit">Login</button>
        <button class="back" onclick="goBack()">← Back</button>
      </form>

      <!-- Register Form -->
      <form action="register.php" method="post" id="register_form" class="form">
        <h2>Register</h2>
        <input type="text" name="uname" placeholder="Username" />
        <input type="email" name="mail" placeholder="Email" />
        <input type="password" name="psw" placeholder="Password" />
        <button type="submit">Register</button>
        <button class="back" onclick="goBack()">← Back</button>
      </form>
    </div>
    <div id="custom-alert" class="custom-alert hidden"></div>
  </body>
</html>

<script>
  function showForm(formType) {
    document.getElementById("main-buttons").style.display = "none";
    document.getElementById(formType + "_form").style.display = "block";
  }

  function goBack() {
    document.getElementById("login_form").style.display = "none";
    document.getElementById("register_form").style.display = "none";
    document.getElementById("main-buttons").style.display = "block";
  }

  document.getElementById("submit").addEventListener("click", function () {
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;

    // Hardcoded valid credentials
    const validUsername = "admin";
    const validPassword = "tracker123";

    if (username === validUsername && password === validPassword) {
      alert("Login successful!");
      // Simulate redirection
      window.location.href = "index.php"; // replace with your dashboard page
    } else {
      alert("Invalid username or password.");
    }
  });

  function showAlert(message, duration = 10) {
    const alertBox = document.getElementById("custom-alert");
    alertBox.textContent = message;
    alertBox.classList.remove("hidden");

    setTimeout(() => {
      alertBox.classList.add("hidden");
    }, duration);
  }
</script>

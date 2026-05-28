<?php
// views/login.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Ormoc Job Matching Platform</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>

    <div class="login-container" style="max-width: 400px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-top: 5px solid red;">
        
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="../assets/EVSU_Official_Logo.png" alt="EVSU Logo" style="height: 60px; margin: 5px;">
            <img src="../assets/ormocjobseeek.png" alt="Ormoc Job Seek Logo" style="height: 60px; margin: 5px;">
            <h2 style="font-family: sans-serif; color: #111;">Welcome to Ormoc Job Matching Platform</h2>
        </div>

        <form id="authForm" onsubmit="event.preventDefault();">
            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px;">I'm a/an</label>
                <select id="role" style="width:100%; padding:10px; border-radius:4px; border:1px solid #ccc;">
                    <option value="Employer">Employer</option>
                    <option value="Job Seeker">Job Seeker</option>
                </select>
            </div>

            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">
            <p style="font-size:12px; font-weight:bold; color:#555; text-transform:uppercase;">Manual Login / Sign Up</p>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px;">Name (Only required for Sign Up):</label>
                <input type="text" id="name" placeholder="Erwin Satinitigan" style="width:100%; padding:10px; border-radius:4px; border:1px solid #ccc;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px;">Email Address:</label>
                <input type="email" id="email" placeholder="erwinjr.satinitigan@evsu.edu.ph" style="width:100%; padding:10px; border-radius:4px; border:1px solid #ccc; background-color:#e8f0fe;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom:5px;">Password:</label>
                <input type="password" id="password" style="width:100%; padding:10px; border-radius:4px; border:1px solid #ccc;">
            </div>

            <button type="button" id="btnLogIn" style="width:100%; padding:12px; background:#111; color:#fff; border:none; border-radius:4px; font-weight:bold; cursor:pointer; margin-bottom:10px;">Log In</button>
            <button type="button" id="btnSignUp" style="width:100%; padding:12px; background:#fff; color:#111; border:1px solid #ccc; border-radius:4px; font-weight:bold; cursor:pointer;">Sign Up</button>
        </form>

        <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">
        <p style="font-size:12px; font-weight:bold; color:#555; text-transform:uppercase;">Or Use Single Sign-On</p>
        
        <div id="googleBtn" style="border:1px solid #ccc; padding:10px; display:flex; align-items:center; justify-content:center; border-radius:4px; cursor:pointer;">
            <span style="font-size:14px; font-family:sans-serif;">Sign in with Google</span>
        </div>
    </div>

    <script src="../assets/js/auth.js"></script>
</body>
</html>
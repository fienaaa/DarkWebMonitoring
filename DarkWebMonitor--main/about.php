<?php
error_reporting(E_ALL);
require_once 'config/db.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>About — Dark Web Monitor</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Same navbar as index.php -->
    <nav class="topnav">
        <div class="brand">
            <span>Dark Web Monitor</span>
        </div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php" class="active">About</a>
            <a href="login.php">Login</a>
        </div>
        <button class="nav-toggle" id="navToggle">☰</button>
    </nav>

    <main class="container">
        <section class="search-card">
            <h2 class="center-title">About the Dark Web</h2>
            <p>
                The Dark Web is a hidden layer of the internet not indexed by search engines. While it enables privacy
                and anonymous communication, it is also exploited for illegal activities, including the sale of leaked
                data, hacking tools, and other criminal services.
            </p>

            <div style="margin-top:16px;">
                <iframe width="100%" height="400" src="https://www.youtube.com/embed/ngT2Aq1VBFc"
                    title="Awareness about Dark Web" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>

            <h2 class="center-title">About Breach </h2>
            <p>
                A data breach happens when hackers steal private or confidential information from an organization. It usually starts with research, where attackers look for weaknesses in systems or people. Next, they launch attacks using tricks like phishing emails or by exploiting system flaws such as weak firewalls or SQL vulnerabilities. Once they gain access, they steal important data like passwords, credit card numbers, or email addresses and send it out through the internet using methods like FTP or email. This stolen information often ends up on the Dark Web, where it can be used for scams, identity theft, or other cybercrimes.

            </p>
            <div style="text-align:center; margin-top:20px;">
                <img src="IMG_0987.JPG" alt="Dark Web Illustration" 
                 style="max-width:90%; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.3);">
            <p style="color:#ccc; margin-top:10px;">Illustration: The hidden layers of the Dark Web</p>
            </div>
        </section>



        <!-- BEGIN: Simple "Examples of Breaches" card -->
<style>
  /* Gaya ini scoped untuk blok ini sahaja; letak di CSS global jika mahu digunakan berulang */
  .breach-examples {
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.4);
    color: #e6eef6;
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
  }

  .breach-examples h3 {
    margin: 0 0 12px 0;
    font-size: 20px;
    color: #ffffff;
  }

  .breach-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 12px;
  }

  .breach-item {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: rgba(255,255,255,0.02);
    padding: 12px;
    border-radius: 10px;
  }

  .breach-icon {
    min-width: 36px;
    height: 36px;
    border-radius: 8px;
    background: rgba(255,255,255,0.03);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .breach-text {
    font-size: 14px;
    line-height: 1.4;
    color: #d7e6f6;
  }

  @media (max-width: 600px) {
    .breach-examples { padding: 14px; }
    .breach-item { padding: 10px; }
    .breach-icon { min-width: 32px; height: 32px; }
  }
</style>

<div class="breach-examples" role="region" aria-label="Examples of common data breaches">
  <h3>Examples of breaches that can happen to anyone</h3>

  <ul class="breach-list">
    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- simple mail icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 7.5L12 13L21 7.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Phishing emails:</strong> Fake emails that trick you into entering login details or personal information (e.g., “verify your account” links).</div>
    </li>

    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- key icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 3L11 13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="7" cy="7" r="3" stroke="currentColor" stroke-width="1.6"/>
          <path d="M21 3l-2 2 2 2-2 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Weak passwords:</strong> Simple or reused passwords that attackers can guess or crack easily.</div>
    </li>

    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- wifi icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2 8.5c6-5 16-5 22 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <path d="M5 12.5c3.5-3 9-3 12.5 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <circle cx="12" cy="18" r="1.4" fill="currentColor"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Public Wi-Fi attacks:</strong> Using open or unsecured Wi-Fi can allow attackers to intercept your data.</div>
    </li>

    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- server icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="4" width="18" height="5" rx="1.2" stroke="currentColor" stroke-width="1.6"/>
          <rect x="3" y="11" width="18" height="5" rx="1.2" stroke="currentColor" stroke-width="1.6"/>
          <rect x="3" y="18" width="10" height="3" rx="1" stroke="currentColor" stroke-width="1.6"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Website leaks:</strong> If a site you use is hacked, your email and password may be exposed in a breach.</div>
    </li>

    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- download icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 3v12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M21 21H3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Malware:</strong> Infected files or apps that steal data from your device once installed.</div>
    </li>

    <li class="breach-item">
      <div class="breach-icon" aria-hidden="true">
        <!-- person icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="7" r="3" stroke="currentColor" stroke-width="1.6"/>
          <path d="M4 21c1-4 7-6 8-6s7 2 8 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="breach-text"><strong>Social media scams:</strong> Fake links or oversharing personal info that help attackers access accounts.</div>
    </li>
  </ul>
</div>
<!-- END: Simple "Examples of Breaches" card -->













        <section class="features">
            <div class="card">
                <h3>Why You Should Care</h3>
                <p>When personal data appears on the Dark Web, it can lead to identity theft, scams, blackmail, or
                    financial loss. Staying aware and monitoring your data is the first step toward protection.</p>
            </div>

            <div class="card">
                <h3>How Dark Web Monitor Helps</h3>
                <p>Dark Web Monitor scans both local and external databases to detect if your email, username, or domain
                    appears in known breaches and dark web leaks.</p>
            </div>

            <div class="card">
                <h3>Awareness & Safety</h3>
                <p>Learn how to secure your online accounts with strong passwords, 2FA, and by monitoring suspicious
                    activities.</p>
            </div>
        </section>

        <section class="search-card">
            <h2 class="center-title" style="margin-bottom:10px;">Main Features</h2>
            <div class="features">
                <div class="card">
                    <h4>🔍 Data Breach Check</h4>
                    <p>Find if your credentials were leaked on the dark web.</p>
                </div>
                
                <div class="card">
                    <h4>🛡️ Security Guidance</h4>
                    <p>Steps to recover and secure compromised accounts.</p>
                </div>
                <div class="card">
                    <h4>📊 Reports</h4>
                    <p>View past searches, subscriptions, and breach alerts.</p>
                </div>
            </div>

            <div style="text-align:center; margin-top:20px;">
                <p class="note">Or contact support if you suspect your data has been leaked.</p>
            </div>
        </section>

        <footer class="footer">
            <p>&copy; 2025 Dark Web Monitor — Student Project</p>
        </footer>
    </main>

    <script src="assets/js/script.js"></script>
</body>

</html>
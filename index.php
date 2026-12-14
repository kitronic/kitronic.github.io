<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Qussai Al-Saffoury | Full-Stack & Mobile Developer</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Header -->
  <header class="header">
    <div class="container nav-container">
      <a href="#" class="logo">Kitronic<span>.</span></a>
      <nav class="nav" id="nav">
        <a href="#about">About</a>
        <a href="#projects">Projects</a>
        <a href="#skills">Skills</a>
        <a href="#contact">Contact</a>
      </nav>
      <button class="menu-toggle" id="menuToggle">☰</button>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="container hero-content">
      <p class="hero-tag">Full-Stack & Mobile Developer</p>
      <h1>Hi, I'm <span>Qussai Al-Saffoury</span></h1>
      <p class="hero-desc">
        I build production web and mobile applications that solve real business problems.
        Java · C# · PHP · Flutter/Dart · SQL · REST API
      </p>
      <div class="hero-buttons">
        <a href="#projects" class="btn btn-primary">View Projects</a>
        <a href="Qussai-Al-Saffoury-CV.pdf" download class="btn btn-outline">Download CV</a>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="section">
    <div class="container">
      <h2 class="section-title">About Me</h2>
      <p class="section-text">
        Software Engineer with 6+ years of hands-on experience building production web and mobile
        applications, combined with 10+ years managing business operations as Founder & General Manager
        of a paper and cardboard trading company. I designed and deployed a full inventory, accounting,
        and invoicing system currently used daily in real business operations. I combine deep
        understanding of business logic with strong technical execution to deliver practical,
        scalable software.
      </p>
    </div>
  </section>

  <!-- Projects -->
  <section id="projects" class="section section-alt">
    <div class="container">
      <h2 class="section-title">Projects</h2>
      <div class="projects-grid">

        <!-- Project 1 -->
        <div class="project-card">
          <div class="project-media">
            <img src="assets/inventory-1.jpg" alt="Inventory System Screenshot" />
          </div>
          <div class="project-info">
            <h3>Inventory & Accounting System</h3>
            <p>
              Full-stack business application for a paper & cardboard trading company.
              Inventory tracking, account management, invoice generation, cutting optimization
              and waste calculation.
            </p>
            <div class="tech-tags">
              <span>Java</span><span>C#</span><span>PHP</span><span>SQL</span><span>REST API</span>
            </div>
            <div class="project-links">
              <a href="https://github.com/kitronic/inventory-accounting-system-showcase" target="_blank">View Showcase →</a>
              <a href="https://youtu.be/VIDEO_ID" target="_blank">Watch Demo ▶</a>
            </div>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="project-card">
          <div class="project-media">
            <img src="assets/remote-pc.jpg" alt="Remote PC Controller" />
          </div>
          <div class="project-info">
            <h3>Remote PC Controller</h3>
            <p>
              Android application that allows remote control of a desktop computer
              via mobile device.
            </p>
            <div class="tech-tags">
              <span>Java</span><span>Android</span>
            </div>
            <div class="project-links">
              <a href="https://github.com/kitronic" target="_blank">View on GitHub →</a>
            </div>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="project-card">
          <div class="project-media">
            <img src="assets/wp-site.jpg" alt="WordPress Websites" />
          </div>
          <div class="project-info">
            <h3>WordPress Business Websites</h3>
            <p>
              Designed and deployed multiple business websites using WordPress,
              focusing on performance and clean design.
            </p>
            <div class="tech-tags">
              <span>WordPress</span><span>PHP</span><span>HTML/CSS</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Skills -->
  <section id="skills" class="section">
    <div class="container">
      <h2 class="section-title">Skills</h2>
      <div class="skills-grid">
        <div class="skill-card">
          <h4>Languages</h4>
          <p>Java, C#, C++, PHP, Dart, SQL, JavaScript</p>
        </div>
        <div class="skill-card">
          <h4>Mobile</h4>
          <p>Flutter (in progress), Android (Java)</p>
        </div>
        <div class="skill-card">
          <h4>Backend</h4>
          <p>REST API, Database Design, Server-side Architecture</p>
        </div>
        <div class="skill-card">
          <h4>Web</h4>
          <p>WordPress, HTML/CSS</p>
        </div>
        <div class="skill-card">
          <h4>Tools</h4>
          <p>Git, GitHub</p>
        </div>
        <div class="skill-card">
          <h4>Business</h4>
          <p>Inventory Management, Accounting Logic, Operations</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="section section-alt">
    <div class="container">
      <h2 class="section-title">Contact</h2>
      <p class="section-text">Let's build something great together.</p>
      <div class="contact-grid">
        <a href="mailto:[ضع إيميلك هنا]" class="contact-item">
          <span>📧</span>
          <div>
            <strong>Email</strong>
            <p>[ضع إيميلك هنا]</p>
          </div>
        </a>
        <a href="https://wa.me/[ضع رقمك هنا]" target="_blank" class="contact-item">
          <span>💬</span>
          <div>
            <strong>WhatsApp</strong>
            <p>[ضع رقمك هنا]</p>
          </div>
        </a>
        <a href="https://www.linkedin.com/in/qussai-al-saffoury-01064b23a/" target="_blank" class="contact-item">
          <span>💼</span>
          <div>
            <strong>LinkedIn</strong>
            <p>qussai-al-saffoury</p>
          </div>
        </a>
        <a href="https://github.com/kitronic" target="_blank" class="contact-item">
          <span>🐙</span>
          <div>
            <strong>GitHub</strong>
            <p>kitronic</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>© <span id="year"></span> Qussai Al-Saffoury. All rights reserved.</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
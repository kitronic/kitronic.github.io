<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Qussai Al-Saffoury | Full-Stack & Mobile Developer</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- CSS -->
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <!-- Animated Background -->
  <div class="bg-glow"></div>

  <!-- Header -->
  <header class="header">
    <div class="container nav-container">
      <a href="#" class="logo">Kitronic<span>.</span></a>
      <nav class="nav" id="nav">
        <a href="#about">About</a>
        <a href="#projects">Projects</a>
        <a href="#skills">Skills</a>
        <a href="#contact">Contact</a>
        <a href="cv.php" class="nav-cv">CV</a>
      </nav>
      <button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
    </div>
  </header>

  <!-- Hero -->
  <!-- Hero -->
  <section class="hero">
    <div class="container hero-content">
      <div class="hero-text">
        <div class="hero-badge reveal">
          <span class="dot"></span> Available for Remote Work
        </div>
        <p class="hero-tag reveal">Full-Stack & Mobile Developer</p>
        <h1 class="reveal">Hi, I'm <span>Qussai Al-Saffoury</span></h1>
        <p class="hero-desc reveal">
          I build production web and mobile applications that solve real business problems.
          <span class="typewriter" id="typewriter"></span>
        </p>
        <div class="hero-buttons reveal">
          <a href="#projects" class="btn btn-primary">
            <i class="fa-solid fa-briefcase"></i> View Projects
          </a>
          <a href="cv.php" class="btn btn-outline">
            <i class="fa-solid fa-file-lines"></i> View CV
          </a>
        </div>
        <div class="hero-socials reveal">
          <a href="https://github.com/kitronic" target="_blank"><i class="fa-brands fa-github"></i></a>
          <a href="https://www.linkedin.com/in/qussai-al-saffoury-01064b23a/" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="mailto:info@kitronic.tech"><i class="fa-solid fa-envelope"></i></a>
          <a href="https://wa.me/963933326882" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- الصورة الشخصية -->
      <div class="hero-photo reveal">
        <div class="photo-ring"></div>
        <img src="assets/profile.jpg" alt="Qussai Al-Saffoury" />
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="section">
    <div class="container">
      <h2 class="section-title reveal">About Me</h2>
      <p class="section-text reveal">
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
      <h2 class="section-title reveal">Projects</h2>
      <div class="projects-grid">

        <!-- Project 1 -->
        <div class="project-card reveal">
          <div class="project-media">
            <img src="assets/inventory-1.jpg" alt="Inventory System Screenshot" />
            <div class="project-overlay">
              <a href="https://github.com/kitronic" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
          </div>
          <div class="project-info">
            <h3>Inventory & Accounting System</h3>
            <p>
              Full-stack business application for a paper & cardboard trading company.
              Inventory tracking, account management, invoice generation, cutting optimization
              and waste calculation.
            </p>
            <div class="tech-tags">
              <span><i class="fa-brands fa-java"></i> Java</span>
              <span>C#</span>
              <span><i class="fa-brands fa-php"></i> PHP</span>
              <span>SQL</span>
              <span>REST API</span>
            </div>
            <div class="project-links">
              <a href="https://github.com/kitronic" target="_blank">
                <i class="fa-solid fa-code"></i> Showcase
              </a>
              <a href="#" target="_blank">
                <i class="fa-solid fa-play"></i> Demo
              </a>
            </div>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="project-card reveal">
          <div class="project-media">
            <img src="assets/remote-pc.jpg" alt="Remote PC Controller" />
            <div class="project-overlay">
              <a href="https://github.com/kitronic" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
          </div>
          <div class="project-info">
            <h3>Remote PC Controller</h3>
            <p>
              Android application that allows remote control of a desktop computer
              via mobile device.
            </p>
            <div class="tech-tags">
              <span><i class="fa-brands fa-java"></i> Java</span>
              <span><i class="fa-brands fa-android"></i> Android</span>
            </div>
            <div class="project-links">
              <a href="https://github.com/kitronic" target="_blank">
                <i class="fa-brands fa-github"></i> GitHub
              </a>
            </div>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="project-card reveal">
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
              <span><i class="fa-brands fa-wordpress"></i> WordPress</span>
              <span><i class="fa-brands fa-php"></i> PHP</span>
              <span><i class="fa-brands fa-html5"></i> HTML/CSS</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Skills -->
  <section id="skills" class="section">
    <div class="container">
      <h2 class="section-title reveal">Skills</h2>
      <div class="skills-grid">
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-code"></i></div>
          <h4>Languages</h4>
          <p>Java, C#, C++, PHP, Dart, SQL, JavaScript</p>
        </div>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-mobile-screen"></i></div>
          <h4>Mobile</h4>
          <p>Flutter (in progress), Android (Java)</p>
        </div>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-server"></i></div>
          <h4>Backend</h4>
          <p>REST API, Database Design, Server-side Architecture</p>
        </div>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-globe"></i></div>
          <h4>Web</h4>
          <p>WordPress, HTML/CSS</p>
        </div>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-toolbox"></i></div>
          <h4>Tools</h4>
          <p>Git, GitHub</p>
        </div>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="fa-solid fa-chart-line"></i></div>
          <h4>Business</h4>
          <p>Inventory Management, Accounting Logic, Operations</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="section section-alt">
    <div class="container">
      <h2 class="section-title reveal">Contact</h2>
      <p class="section-text reveal">Let's build something great together.</p>
      <div class="contact-grid">
        <a href="mailto:info@kitronic.tech" class="contact-item reveal">
          <span class="contact-icon"><i class="fa-solid fa-envelope"></i></span>
          <div>
            <strong>Email</strong>
            <p>info@kitronic.tech</p>
          </div>
        </a>
        <a href="https://wa.me/963933326882" target="_blank" class="contact-item reveal">
          <span class="contact-icon"><i class="fa-brands fa-whatsapp"></i></span>
          <div>
            <strong>WhatsApp</strong>
            <p>+963 933 326 882</p>
          </div>
        </a>
        <a href="https://www.linkedin.com/in/qussai-al-saffoury-01064b23a/" target="_blank" class="contact-item reveal">
          <span class="contact-icon"><i class="fa-brands fa-linkedin-in"></i></span>
          <div>
            <strong>LinkedIn</strong>
            <p>qussai-al-saffoury</p>
          </div>
        </a>
        <a href="https://github.com/kitronic" target="_blank" class="contact-item reveal">
          <span class="contact-icon"><i class="fa-brands fa-github"></i></span>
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
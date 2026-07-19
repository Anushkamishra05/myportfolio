<?php
include "config.php";
echo "Database Connected Successfully!";
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Anushka Mishra | Portfolio</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include ('include/header.php')?>
<!-- Hero section comes here >
 <!-- ================= HERO ================= -->

<section class="hero" id="home">

    <div class="container hero-container">

        <!-- Left -->

        <div class="hero-content">

            <span class="hero-tag">
                👋 Welcome to my Portfolio
            </span>

            <h3>Hello, I'm</h3>

            <h1>
                Anushka <span>Mishra</span>
            </h1>

            <h2>
                Web Developer
            </h2>

            <p>

                Passionate Web Developer with experience 
                responsive business websites using
                HTML, CSS, JavaScript, PHP and MySQL.

                I love creating fast, user-friendly,
                and SEO-optimized websites.

            </p>

            <div class="hero-buttons">

                <a href="#projects" class="btn-primary">
                    View Projects
                </a>

                <a href="images/profile.pdf"
                   download
                   class="btn-outline">

                    Download CV

                </a>

            </div>

            <div class="social-icons">

                <a href="https://www.linkedin.com/in/anushkamishra27/" target="_blank">
                    <i class='bx bxl-linkedin'></i>
                </a>

                <a href="https://github.com/Anushkamishra05" target="_blank">
                    <i class='bx bxl-github'></i>
                </a>

                <a href="mailto:anushkamishra685@gmail.com">
                    <i class='bx bx-envelope'></i>
                </a>

            </div>

        </div>

        <!-- Right >

        <div class="hero-image">

            <div class="image-circle">

                <img src="assets/images/profile.png"
                     alt="Anushka Mishra">

            </div>

        </div-->

    </div>

</section>
<!--================ ABOUT =================-->

<section class="about section" id="about">

    <div class="container">

        <div class="section-heading">

            <span>ABOUT ME</span>

            <h2>Turning Ideas Into <span>Modern Websites</span></h2>

            <p>
                Passionate about creating responsive, SEO-friendly and visually appealing websites.
            </p>

        </div>

        <div class="about-wrapper">

            <!-- Left -->

            <div class="about-image">

                <div class="image-box">

                    <img src="images/photo.jpg" alt="Anushka Mishra">

                </div>

            </div>

            <!-- Right -->

            <div class="about-content">

                <h3>Hello, I'm Anushka Mishra 👋</h3>

                <p>

                    I'm Anushka Mishra, a Computer Science graduate with hands-on experience developing and 
                    maintaining live client websites. During my internship at ARC Solutions, 
                    I worked on real-world websites .
                </p>
                <p>
                I have developed websites from scratch as well as enhanced existing websites by improving 
                responsiveness, user experience, SEO, and overall performance using HTML, CSS, JavaScript, PHP,
                 and MySQL.
                <p>
                I enjoy solving real problems through clean, responsive, and user-friendly web solutions 
                while continuously learning modern web technologies.
                </p>

                <div class="about-info">

                    <div class="info-card">

                        <i class='bx bx-code-alt'></i>

                        <h4>10+</h4>

                        <p>Client Websites</p>

                    </div>

                    <div class="info-card">

                        <i class='bx bx-laptop'></i>

                        <h4>0-1</h4>

                        <p>Years Experience</p>

                    </div>

                    <div class="info-card">

                        <i class='bx bx-check-circle'></i>

                        <h4>100%</h4>

                        <p>Responsive</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ===================== SKILLS ===================== -->

<section class="skills" id="skills">

    <div class="section-title">
        <h2>My <span>Skills</span></h2>
        <p>Technologies and tools I use to build modern web applications.</p>
    </div>

    <div class="skills-container">

        <!-- Frontend -->
        <div class="skill-box">
            <div class="skill-icon">💻</div>
            <h3>Frontend</h3>

            <div class="skill-tags">
                <span>HTML5</span>
                <span>CSS3</span>
                <span>JavaScript</span>
                <span>PHP</span>
                <span>Responsive Design</span>
            </div>
        </div>

        <!-- Backend -->
        <div class="skill-box">
            <div class="skill-icon">⚙️</div>
            <h3>Backend</h3>

            <div class="skill-tags">
                <span>PHP</span>
                <span>MySQL</span>
            </div>
        </div>

        <!-- Tools -->
        <div class="skill-box">
            <div class="skill-icon">🛠️</div>
            <h3>Tools</h3>

            <div class="skill-tags">
                <span>VS Code</span>
                <span>phpMyAdmin</span>
                <span>FTP</span>
                <span>FileZilla</span>
            </div>
        </div>

        <!-- Other -->
        <div class="skill-box">
            <div class="skill-icon">🚀</div>
            <h3>Other</h3>

            <div class="skill-tags">
                <span>SEO</span>
                <span>Performance Optimization</span>
                <span>Cross Browser Compatibility</span>
                <span>Website Maintenance</span>
                <span>Bug Fixing</span>
            </div>
        </div>

    </div>

</section>

<!--================ EXPERIENCE =================-->

<section class="experience section" id="experience">

    <div class="container">

        <div class="section-heading">

            <span>EXPERIENCE</span>

            <h2>Professional <span>Experience</span></h2>

            <p>
                My professional journey as a Web Developer.
            </p>

        </div>

        <div class="timeline">

            <!-- Timeline Item -->

            <div class="timeline-item">

                <div class="timeline-icon">

                    <i class='bx bx-briefcase'></i>

                </div>

                <div class="timeline-content">

                    <span class="timeline-date">
                        Jan 2026 - Present
                    </span>

                    <h3>Web Developer Intern</h3>

                    <h4>ARC Solutions</h4>

                    <p>

                        Working on live business websites using
                        HTML, CSS, JavaScript, PHP and MySQL.

                        Responsible for developing new websites,
                        improving existing projects,
                        fixing bugs,
                        optimizing SEO,
                        enhancing responsiveness
                        and maintaining production websites.

                    </p>

                    <ul>

                        <li>Developed 10+ client websites.</li>

                        <li>Created responsive layouts.</li>

                        <li>Integrated PHP forms with MySQL.</li>

                        <li>Optimized website speed and SEO.</li>

                        <li>Worked on live deployment using FileZilla.</li>

                        <li>Improved UI/UX for  websites.</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>
<!----=================client project==============---->
<section class="projects" id="Clientprojects">

    <div class="section-title">
        <h2>Client <span>Projects</span></h2>
        <p>Real websites developed and maintained for businesses.</p>
    </div>

    <div class="project-container">

        <?php

        $sql="SELECT * FROM projects ORDER BY id ASC";
        $result=$conn->query($sql);

        while($row=$result->fetch_assoc()){

        ?>

        <div class="project-card">

            <div class="project-content">

                <h3><?php echo $row['title']; ?></h3>

                <p><?php echo $row['description']; ?></p>

                <div class="tech">

                    <?php

                    $techs=explode(",",$row['technologies']);

                    foreach($techs as $tech){

                    ?>

                    <span><?php echo trim($tech); ?></span>

                    <?php } ?>

                </div>
<a href="<?php echo $row['website_url']; ?>" target="_blank">
    Visit Website →
</a>
                <!--?php if($row['show_button']==1){ ?>

                <a href="<!?php echo $row['website_url']; ?>" target="_blank">
                    Visit Website →
                </a>

                <!-?php } ?-->

            </div>

        </div>

        <?php } ?>

    </div>

</section>
<!--================ EDUCATION =================-->

<section class="education section" id="education">

    <div class="container">

        <div class="section-heading">

            <span>EDUCATION</span>

            <h2>Academic <span>Journey</span></h2>

            <p>
                My educational background and achievements.
            </p>

        </div>

        <div class="education-grid">

            <!-- Card 1 -->

            <div class="education-card">

                <div class="edu-icon">
                    <i class='bx bxs-graduation'></i>
                </div>

                <span class="edu-year">
                    2021 - 2025
                </span>

                <h3>
                    B.Tech (Computer Science & Engineering)
                </h3>

                <h4>
                    Graphic Era Hill University
                </h4>

                <p>
                    Successfully completed my Bachelor's degree in
                    Computer Science with hands-on experience in
                    Web Development, Database Management,
                    Programming and Software Engineering.
                </p>

                <div class="edu-score">

                    <span>CGPA</span>

                    <strong>7.58</strong>

                </div>

            </div>

            <!-- Card 2 -->

            <div class="education-card">

                <div class="edu-icon">
                    <i class='bx bx-book'></i>
                </div>

                <span class="edu-year">
                    2021
                </span>

                <h3>
                    Intermediate (ISC)
                </h3>

                <h4>
                    Marshall School, Dehradun
                </h4>

                <p>
                    Completed Intermediate education with
                    Computer Science, Mathematics and Physics.
                </p>

                <div class="edu-score">

                    <span>Percentage</span>

                    <strong>76%</strong>

                </div>

            </div>

            <!-- Card 3 -->

            <div class="education-card">

                <div class="edu-icon">
                    <i class='bx bx-book'></i>
                </div>

                <span class="edu-year">
                    2019
                </span>

                <h3>
                    High School (ICSE)
                </h3>

                <h4>
                    Marshall School, Dehradun
                </h4>

                <p>
                    Built a strong academic foundation with a focus on
                    Mathematics, Science and Computer fundamentals.
                </p>

                <div class="edu-score">

                    <span>Percentage</span>

                    <strong>68.5%</strong>

                </div>

            </div>

        </div>

    </div>

</section>

<!--================ PERSONAL PROJECTS =================-->

<section class="personal-projects section" id="projects">

    <div class="container">

        <div class="section-heading">

            <span>PERSONAL PROJECTS</span>

            <h2>Projects Built For <span>Learning & Practice</span></h2>

            <p>
                Projects that helped me strengthen my frontend,
                backend and machine learning skills.
            </p>

        </div>

        <div class="personal-grid">

            <!-- Project 1 -->

            <div class="personal-card">

                <div class="personal-image">

                    <img src="images/coffee.png" alt="Coffee Website">

                </div>

                <div class="personal-content">

                    <h3>☕ Coffee Shop Website</h3>

                    <p>

                        Modern responsive coffee shop landing page
                        with smooth scrolling, animations,
                        attractive UI and mobile-friendly layout.

                    </p>

                    <div class="project-tags">

                        <span>HTML5</span>

                        <span>CSS3</span>

                        <span>JavaScript</span>

                    </div>

                    <div class="project-links">

                        <a href="https://github.com/Anushkamishra05" class="live-btn">

                            Live Demo

                        </a>

                        <a href="https://github.com/Anushkamishra05" class="github-btn">

                            GitHub

                        </a>

                    </div>

                </div>

            </div>

            <!-- Project 2 -->

            <div class="personal-card">

                <div class="personal-image">

                    <img src="images/disease.png" alt="Disease Detection">

                </div>

                <div class="personal-content">

                    <h3>🩺 Multi Disease Detection</h3>

                    <p>

                        Machine Learning web application capable of
                        predicting diseases using patient input data.

                    </p>

                    <div class="project-tags">

                        <span>Python</span>

                        <span>Flask</span>

                        <span>Machine Learning</span>

                    </div>

                    <div class="project-links">

                        <a href="https://github.com/Anushkamishra05" class="live-btn">

                            Demo

                        </a>

                        <a href="https://github.com/Anushkamishra05" class="github-btn">

                            GitHub

                        </a>

                    </div>

                </div>

            </div>

            <!-- Project 3 -->

            <div class="personal-card">

                <div class="personal-image">

                    <img src="images/wine.png" alt="Wine Quality">

                </div>

                <div class="personal-content">

                    <h3>🍷 Wine Quality Prediction</h3>

                    <p>

                        Machine Learning model developed using
                        Random Forest algorithm for predicting
                        wine quality.

                    </p>

                    <div class="project-tags">

                        <span>Python</span>

                        <span>Pandas</span>

                        <span>Random Forest</span>

                    </div>

                    <div class="project-links">

                        <a href="https://github.com/Anushkamishra05" class="live-btn">

                            Demo

                        </a>

                        <a href="https://github.com/Anushkamishra05" class="github-btn">

                            GitHub

                        </a>

                    </div>

                </div>

            </div>

            <!-- Project 4 -->

            <div class="personal-card">

                <div class="personal-image">

                    <img src="images/news.png" alt="Fake News Detection">

                </div>

                <div class="personal-content">

                    <h3>📰 Fake News Detection</h3>

                    <p>

                        NLP based fake news detection system using
                        TF-IDF Vectorizer and Machine Learning.

                    </p>

                    <div class="project-tags">

                        <span>Python</span>

                        <span>NLP</span>

                        <span>Scikit-Learn</span>

                    </div>

                    <div class="project-links">

                        <a href="https://github.com/Anushkamishra05" class="live-btn">

                            Demo

                        </a>

                        <a href="https://github.com/Anushkamishra05" class="github-btn">

                            GitHub

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!--================ CONTACT =================-->

<section class="contact" id="contact">

    <div class="section-title">
        <h2>Get <span>In Touch</span></h2>
        <p>
            I'm always open to discussing new opportunities, freelance projects,
            internships, or collaborations. Feel free to reach out through any
            of the channels below.
        </p>
    </div>

    <div class="contact-container">

        <div class="contact-card">

            <i class='bx bx-envelope'></i>

            <h3>Email</h3>

            <p>anushkamishra685@gmail.com</p>

            <a href="mailto:anushkamishra685@gmail.com">
                Send Email
            </a>

        </div>

        <div class="contact-card">

            <i class='bx bx-phone'></i>

            <h3>Phone</h3>

            <p>+91 8057474602</p>

            <a href="tel:+918057474602">
                Call Now
            </a>

        </div>

        <div class="contact-card">

            <i class='bx bx-map'></i>

            <h3>Location</h3>

            <p>Dehradun, Uttarakhand</p>

        </div>

        <div class="contact-card">

            <i class='bx bxl-linkedin'></i>

            <h3>LinkedIn</h3>

            <p>Let's Connect</p>

            <a href="https://www.linkedin.com/in/anushkamishra27/" target="_blank">
                View Profile
            </a>

        </div>

        <div class="contact-card">

            <i class='bx bx-file'></i>

            <h3>Resume</h3>

            <p>Download my resume</p>

            <a href="images/profile.pdf" download>
                Download PDF
            </a>

        </div>

    </div>

</section>
<!-- ================= END ================= -->
 <!-- ==============footer=================== -->
  <footer>

<div class="container">

<h2>Anushka Mishra</h2>

<p>

Building beautiful and responsive web applications.

</p>

<div class="footer-social">

<a href="https://www.linkedin.com/in/anushkamishra27/"><i class='bx bxl-linkedin'></i></a>

<a href="https://github.com/Anushkamishra05"><i class='bx bxl-github'></i></a>

<a href="mailto:anushkamishra685@gmail.com"><i class='bx bx-envelope'></i></a>

</div>
<p>

© 2026 Anushka Mishra. All Rights Reserved.

</p>

</div>

</footer>


<script src="script.js"></script>

</body>

</html>

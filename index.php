<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/data/content.php';
$title = 'AI Training for Business Teams | DataCouch';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/menu.php';
$schema = [
  ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'DataCouch', 'url' => SITE_URL],
  ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($q, $a) => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]], array_keys($faqs), $faqs)],
];
?>
<main>
  <!-- hero section -->
  <section class="hero">
    <div class="wrap">
      <div class="d-flex align-item-center flex-column flex-lg-row gap-32">
        <div class="hero-content">
          <h1 class="primary-heading">When Excellence Gets <span class="text-red">Acknowledged.</span></h1>
          <p class="lead">Practical, role-based programs for managers, analysts and engineers.</p>
          <div class="actions ">
            <a class="primary-btn" href="#enquiry">Get a quote <img src="assets/img/arrow.svg" alt="arrow" loading="lazy"></a>
            <a class="secondary-btn" href="#programs">View
              programs</a>
          </div>

          <div class="hero-bottom d-flex flex-column flex-md-row gap-8">
            <div class="hero-bottom-item-first d-flex align-items-center gap-4">
              <img src="assets/img/award.svg" alt="award" loading="lazy">
              <p>10+ Years of Training Excellence</p>
            </div>
            <div class="hero-bottom-item-second">
              <p>Trusted by Global Businesses</p>
            </div>
          </div>

        </div>
        <div class="hero-image-wrap">
          <div class="hero-image">
            <img src="assets/img/Hero_photo.webp" alt="DataCouch training session" fetchpriority="high">
          </div>
        </div>
      </div>

    </div>
    <div class="left-dot-img">
      <img src="assets/img/Fading-dot-pattern.svg" alt="dot-pattern" loading="lazy">
    </div>
  </section>
  <!-- hero section  end -->

  <!--  -->
  <section class="trust-section">
    <div class="wrap">
      <div class="trust-panel">

        <h2 class="trust-heading">
          Trusted by<br>
          Leading Organizations
        </h2>

        <div class="trust-logos">
          <img src="assets/img/Oracle.webp" alt="Oracle" width="140" height="48" loading="lazy">

          <img src="assets/img/Google.webp" alt="Google" width="140" height="48" loading="lazy">

          <img src="assets/img/AWS.webp" alt="AWS" width="140" height="48" loading="lazy">

          <img src="assets/img/Microsoft.webp" alt="Microsoft" width="140" height="48" loading="lazy">
        </div>

        <div class="trust-stats">

          <div class="trust-stat">
            <strong>10+</strong>
            <p>Years Experience</p>
          </div>

          <div class="trust-stat">
            <strong>500+</strong>
            <p>Teams Trained</p>
          </div>

          <div class="trust-stat">
            <strong>98%</strong>
            <p>Client Satisfaction</p>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- programs section -->
  <section id="programs" class="section ">
    <div class="wrap">

      <div class="section-title-wrapper d-flex flex-column align-items-center gap-4 ">
        <span class="sub-heading text-center">
          OUR TRAINING PROGRAMS
        </span>
        <h2 class="section-title text-center">Build In-Demand Skills with DataCouch</h2>
        <p class="section-desc text-center">Practical, hands-on training programs to help your team stay ahead.</p>
      </div>
      <div class="grid four gap-20"><?php foreach ($programs as $index => $p): ?>
          <a class="trCard" id="program-<?= $index + 1 ?>" href="<?= e($p['link']) ?>">
            <div class="trCard-icon"><img src="<?= e($p['icon']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></div>
            <h3><?= e($p['title']) ?></h3>
            <p class="trCard-desc"><?= e($p['text']) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-auto">
              <div class="d-flex align-items-center gap-16">
                <div class="d-flex align-items-center font-medium gap-4 font-12"><img src="assets/img/Days-icon.svg"
                    alt="" loading="lazy">
                  <?= e($p['duration']) ?>
                </div>
                <div class="d-flex align-items-center font-medium gap-4 font-12"><img src="assets/img/Teams-icon.svg"
                    alt="" loading="lazy">
                  <?= e($p['audience']) ?>
                </div>
              </div>

              <div class="trCard-arrow">
                <img src="assets/img/arrow.svg" alt="arrow" loading="lazy">
              </div>
            </div>


          </a><?php endforeach; ?>
      </div>
    </div>
  </section>
  <!-- programs section  end -->

  <!-- testimonials and form sections -->
  <?php require __DIR__ . '/testimonials.php';
  require __DIR__ . '/form.php'; ?>
  <!-- testimonials and form sections end -->

  <!-- FAQ section -->
  <section id="faq" class="section alt">
    <div class="wrap narrow">
      <div class="section-title-wrapper d-flex flex-column align-items-center gap-4 text-center">
        <span class="sub-heading text-center">
          FREQUENTLY ASKED QUESTIONS
        </span>
        <h2 class="section-title text-center">Find Answers to Your Questions</h2>


      </div>

      <?php $i = 0;
      foreach ($faqs as $q => $a):
        $i++; ?>

        <div class="faq">

          <button type="button" aria-expanded="true" aria-controls="faq-<?= $i ?>">
            <?= e($q) ?>
          </button>

          <div class="faq-answer" id="faq-<?= $i ?>">
            <div class="faq-answer-inner">
              <p><?= e($a) ?></p>
            </div>
          </div>

        </div>

      <?php endforeach; ?>
    </div>
  </section>

  <!-- faq section  end -->
</main>
<script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<?php require __DIR__ . '/footer.php'; ?>
<script src="assets/js/menu.js" defer></script>
<script src="assets/js/faq.js" defer></script>
<script src="assets/js/form.js" defer></script>
</body>

</html>
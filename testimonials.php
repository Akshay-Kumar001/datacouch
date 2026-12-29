<?php require __DIR__ . '/data/content.php';
?>
<section id="testimonials" class="section alt">
  <div class="wrap">
    <div class="section-title-wrapper d-flex flex-column align-items-center gap-4 ">
      <span class="sub-heading text-center">
        TESTIMONIALS
      </span>
      <h2 class="section-title text-center">Trusted by Business Leaders</h2>


    </div>
    <div class="grid three gap-20">

      <?php foreach ($quotes as $q): ?>

        <figure class="quote d-flex flex-column">

          <div class="quote-icon">
            <img src="assets/img/quote-icon.svg" alt="" loading="lazy">
          </div>

          <blockquote>
            <p class="font-medium">
              <?= e($q['quote']) ?>
            </p>
          </blockquote>

          <figcaption class=" mt-auto d-flex align-items-center gap-8">

            <img src="<?= e($q['image']) ?>" alt="<?= e($q['name']) ?>" width="48" height="48" loading="lazy">

            <div class="quote-name">
              <p class="font-medium text-dark"><?= e($q['name']) ?></p >
              
                <p class="font-14">  <?= e($q['role']) ?>, <?= e($q['company']) ?></p>
      </div>

          </figcaption>

        </figure>

      <?php endforeach; ?>

    </div>
  </div>
</section>
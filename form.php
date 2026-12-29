<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['notice']);
$_SESSION['shown'] ??= time();
$fields = ['name' => ['Name', 'text', 'name'], 'email' => ['Work email', 'email', 'email'], 'company' => ['Company', 'text', 'organization'], 'phone' => ['Phone', 'tel', 'tel']];
$selects = ['team_size' => ['Team size', TEAM_SIZES], 'interest' => ['Training interest', array_column($programs, 'title')]];
function err_attr(string $f): string
{
  return 'id="' . $f . '" name="' . $f . '" required aria-describedby="' . $f . '-error"';
}
function err_msg(string $f, array $errors): void
{
  echo '<span class="error" id="' . $f . '-error">' . e($errors[$f] ?? '') . '</span>';
}
?>
<section id="enquiry" class="section">
  <div class="wrap ">
    <div class="enquiry-layout d-flex flex-column flex-lg-row gap-24">

      <div class="enquiry-left">
        <div class="enquiry-card">
          <div class="section-title-wrapper d-flex flex-column gap-16 mb-0">
            <span class="sub-heading ">
              HAVE QUESTIONS?
            </span>
            <h2 class="section-title text-white">Let’s Build Your </br> AI Learning Journey</h2>
            <p class="section-desc text-white">Get in touch with our team for a custom training
              plan or a detailed quote.</p>

            <ul class="enquiry-card-list">
              <li><a href="#0">
                  <img src="assets/img/Location.svg" alt="location-icon" loading="lazy">
                  <span>30 N Gould St Ste R Sheridan, WY 82801, USA</span>
                </a></li>
              <li><a href="mailto:info@company.com">
                  <img src="assets/img/Email.svg" alt="email-icon" loading="lazy">
                  <span>info@company.com</span>
                </a></li>
              <li><a href="tel:15188614949">
                  <img src="assets/img/Telephone.svg" alt="" loading="lazy">
                  <span>+1 (518) 861-4949</span>
                </a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="enquiry-right">
        <div class="form-card">
          <h2>Request a Quote</h2>
          <p class="status" role="status"><?= e($notice) ?></p>
          <form id="enquiry-form" action="actions/submit.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1"
                  autocomplete="off"></label></div>
            <?php foreach ($fields as $f => [$label, $type, $auto]): ?>
              <div><label for="<?= $f ?>"><?= $label ?></label>
                <input type="<?= $type ?>" autocomplete="<?= $auto ?>" value="<?= e($old[$f] ?? '') ?>" <?= err_attr($f) ?>><?php err_msg($f, $errors); ?>
              </div>
            <?php endforeach;
            foreach ($selects as $f => [$label, $opts]): ?>
              <div><label for="<?= $f ?>"><?= $label ?></label><select <?= err_attr($f) ?>>
                  <option value="">Choose one</option>
                  <?php foreach ($opts as $o): ?>
                    <option<?= ($old[$f] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
                </select><?php err_msg($f, $errors); ?></div>
            <?php endforeach; ?>
            <div class="full"><label for="message">Message</label><textarea rows="4" <?= err_attr('message') ?>><?= e($old['message'] ?? '') ?></textarea><?php err_msg('message', $errors); ?></div>
            <button class="form-btn full" type="submit">Send enquiry</button>
          </form>
        </div>
      </div>

    </div>

  </div>
</section>
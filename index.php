<?php
/**
 * SeamaeBook — Main Template (Landing Page)
 *
 * @package SeamaeBook
 */

defined( 'ABSPATH' ) || exit;
$t = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Evidence-based tips from Dr. Seamae Erfani, pediatrician and author of Mama-doc&#39;s Guide to Preventing Teenage Depression. Register for your free PDF." />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- ── NAV ───────────────────────────────────────────────── -->
  <nav class="nav">
    <div class="nav__inner">
      <span class="nav__logo">MAMA-DOC'S GUIDE</span>
      <a href="#register" class="btn btn--sm btn--outline">Get Free PDF</a>
    </div>
  </nav>

  <!-- ── HERO ──────────────────────────────────────────────── -->
  <section class="hero">
    <div class="hero__bg"></div>
    <div class="container hero__inner">
      <div class="hero__author-photo">
        <img src="<?php echo esc_url( $t . '/Seamae.jpg' ); ?>" alt="Dr. Seamae Erfani, MD" class="hero__author-img" />
        <p class="hero__author-name">Dr. Seamae Erfani, MD</p>
      </div>
      <div class="hero__text">
        <p class="hero__eyebrow">New Book by Dr. Seamae Erfani</p>
        <h1 class="hero__title">MAMA-DOC'S GUIDE TO<br>PREVENTING<br><span>TEENAGE DEPRESSION</span></h1>
        <p class="hero__subtitle">
          Evidence-based, compassionate advice for parents who want to raise
          emotionally resilient teenagers — written by a pediatrician who cares.
        </p>
        <a href="#register" class="btn btn--primary btn--lg">Get Your Free PDF Tips &rarr;</a>
      </div>
      <div class="hero__book">
        <div class="book-cover">
          <div class="book-cover__spine"></div>
          <div class="book-cover__front">
            <img
              src="<?php echo esc_url( $t . '/FrontCoverOnly.jpg' ); ?>"
              alt="Front cover of Mama-doc&#39;s Guide to Preventing Teenage Depression by Dr. Seamae Erfani"
              class="book-cover__img"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="hero__wave">
      <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#fff"/>
      </svg>
    </div>
  </section>

  <!-- ── WHY THIS BOOK ──────────────────────────────────────── -->
  <section class="features section">
    <div class="container">
      <h2 class="section__title">Why This Book Matters</h2>
      <p class="section__sub">Teen depression is on the rise — but parents have more power than they think.</p>
      <div class="features__grid">
        <div class="feature-card">
          <div class="feature-card__icon">&#129504;</div>
          <h3>Science-Backed</h3>
          <p>Every strategy is grounded in the latest pediatric and mental-health research, made simple for parents.</p>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">&#128156;</div>
          <h3>Written by a Pediatrician</h3>
          <p>Dr. Erfani brings decades of clinical experience to help you recognize early warning signs and act early.</p>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">&#129464;&#8205;&#9792;&#65039;</div>
          <h3>Empower Your Teen</h3>
          <p>Help your teenager build resilience, confidence, and the inner strength of a true superhero.</p>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">&#127807;</div>
          <h3>Practical Daily Steps</h3>
          <p>Actionable routines and conversations you can start today — no psychology degree required.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── AUTHOR ─────────────────────────────────────────────── -->
  <section class="author section">
    <div class="container author__inner">
      <div class="author__avatar">
        <img src="<?php echo esc_url( $t . '/Seamae.jpg' ); ?>" alt="Dr. Seamae Erfani, MD" class="author__photo" />
      </div>
      <div class="author__bio">
        <p class="author__label">About the Author</p>
        <h2 class="author__name">Dr. Seamae Erfani, MD</h2>
        <p class="author__title">Pediatrician &amp; Child Mental Health Advocate</p>
        <p>
          Dr. Seamae Erfani is a board-certified pediatrician with a deep commitment to the
          emotional well-being of children and teenagers. Having spent years listening to both
          kids and their worried parents in the clinic, she wrote <em>Mama-doc&#39;s Guide</em>
          to bridge the gap between complex clinical knowledge and everyday parenting.
        </p>
        <p>
          Her approach is warm, practical, and rooted in the belief that parents are the most
          powerful protective force in a teenager&#39;s mental health journey. Think of her as
          your doctor-friend who always tells you the truth — kindly.
        </p>
      </div>
    </div>
  </section>

  <!-- ── TESTIMONIALS ───────────────────────────────────────── -->
  <section class="testimonials section">
    <div class="container">
      <h2 class="section__title">What Parents Are Saying</h2>
      <div class="testimonials__grid">
        <div class="testimonial-card">
          <p class="testimonial-card__quote">"This is not just a book to read like a novel and enjoy the story. It&#39;s a book for parents to continue to return to, to remind themselves of the art and science of parenting."</p>
          <p class="testimonial-card__author">— Dr. R.T., Psychiatrist, Northern California</p>
        </div>
        <div class="testimonial-card">
          <p class="testimonial-card__quote">"Such a strong resource. It helps parents not only minimize the impact of depression but just be better parents overall."</p>
          <p class="testimonial-card__author">— R.C., Austin, Texas</p>
        </div>
        <div class="testimonial-card">
          <p class="testimonial-card__quote">"Can&#39;t wait to see this in audiobook form so parents can listen during driving and chores."</p>
          <p class="testimonial-card__author">— S.P., San Diego, California</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── REGISTER ───────────────────────────────────────────── -->
  <section class="register section" id="register">
    <div class="container register__inner">
      <div class="register__text">
        <span class="register__badge">Free Download</span>
        <h2>Get Your Free PDF:<br><em>10 Tips to Protect Your Teen from Depression</em></h2>
        <ul class="register__perks">
          <li>&#9989; Pediatrician-approved strategies</li>
          <li>&#9989; Easy to start today</li>
          <li>&#9989; Backed by research</li>
          <li>&#9989; Written for busy parents</li>
        </ul>
        <p class="register__note">No spam. You may receive occasional updates from Dr. Erfani. Unsubscribe anytime.</p>
      </div>
      <div class="register__form-wrap">
        <form class="register-form" id="registerForm" novalidate>
          <h3 class="register-form__heading">Register for Free Access</h3>
          <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. Sarah Johnson" required autocomplete="name" />
          </div>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email" />
          </div>
          <button type="submit" class="btn btn--primary btn--full" id="submitBtn">
            Send Me the Free PDF &rarr;
          </button>
          <div class="form-msg" id="formMsg" role="alert" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </section>

  <!-- ── FOOTER ─────────────────────────────────────────────── -->
  <footer class="footer">
    <div class="container footer__inner">
      <div>
        <p class="footer__brand">MAMA-DOC'S GUIDE TO PREVENTING TEENAGE DEPRESSION</p>
        <p class="footer__author">by Dr. Seamae Erfani, MD</p>
      </div>
      <nav class="footer__links" aria-label="Footer">
        <a href="#register">Get Free PDF</a>
        <a href="#register">Contact</a>
      </nav>
    </div>
    <p class="footer__copy">&copy; <span id="yr"></span> Dr. Seamae Erfani. All rights reserved.</p>
  </footer>

  <!-- ── SUCCESS MODAL ─────────────────────────────────────── -->
  <div class="modal-overlay" id="successModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
    <div class="modal">
      <div class="modal__icon">&#127775;</div>
      <h2 id="modalTitle">You&#39;re all set!</h2>
      <p id="modalBody">Check your inbox — your free PDF is on its way.</p>
      <div id="modalPdfBtn"></div>
      <button class="btn btn--primary" id="modalClose">Close</button>
    </div>
  </div>

<?php wp_footer(); ?>
</body>
</html>

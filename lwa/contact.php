 <?php
include "partial/nav.php"
?>


<?php
include "partial/header.php"
?>


 <main id="main-content">
    <section class="py-5">
      <div class="container py-4">
        <div class="row g-4">
          <div class="col-lg-5" data-aos="fade-right">
            <h1 class="section-title display-5">Get in touch</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, nisi repellendus. Voluptate cupiditate
              excepturi quam.</p>
            <div class="card p-4 mt-4">
              <h2 class="h5">Archive Contact Details</h2>
              <p><i class="fa-solid fa-location-dot me-2"></i>House 12, Road 4, Dhanmondi, Dhaka</p>
              <p><i class="fa-solid fa-phone me-2"></i>+88018 3080 0000</p>
              <p><i class="fa-solid fa-envelope me-2"></i>kasem@info.org</p>
            </div>
            <div class="card p-4 mt-4">
              <h2 class="h5">Map Placeholder</h2>
              <div class="bg-light rounded-3 p-5 text-center text-muted">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58417.67361593771!2d90.33437915336214!3d23.779289242589734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8f3f608843b%3A0xf2c71ff392721324!2z4Kau4KeB4KaV4KeN4Kak4Ka_4Kav4KeB4Kam4KeN4KanIOCmnOCmvuCmpuCngeCmmOCmsA!5e0!3m2!1sbn!2sbd!4v1783148262605!5m2!1sbn!2sbd"></iframe>
              </div>
            </div>
          </div>
          <div class="col-lg-7" data-aos="fade-left">
            <div class="card p-4">
              <h2 class="h5">Send a Message</h2>
              <form id="contactForm" novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="name">Full Name</label>
                    <input class="form-control" id="name" name="name" required />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" required />
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="subject">Subject</label>
                    <input class="form-control" id="subject" name="subject" required />
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="message">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="file">Upload Document or Photo</label>
                    <input class="form-control" id="file" name="file" type="file" />
                  </div>
                  <div class="col-12">
                    <button class="btn btn-primary" type="submit">Submit Message</button>
                  </div>
                  <div class="col-12">
                    <div id="formMessage" class="alert alert-success d-none" role="status"></div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  
 
 
 <?php
include "partial/footer.php"
?>
 <?php
include "partial/nav.php"
?>


<?php
include "partial/header.php"
?>


 <main id="main-content">
    <section class="py-5 bg-white">
      <div class="container py-4">
        <div class="text-center" data-aos="fade-up">
          <p class="text-uppercase text-primary fw-semibold">Photographs</p>
          <h1 class="section-title display-5">Lorem ipsum dolor sit amet.</h1>
          <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet officia hic dolores laudantium maiores exercitationem!</p>
        </div>
        <div class="d-flex justify-content-center mt-4">
          <div class="btn-group flex-wrap justify-content-center" role="group" aria-label="Photograph categories">
            <button class="btn btn-outline-primary active" type="button" data-filter-btn data-filter-value="all" data-filter-target=".search-target">All</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Events" data-filter-target=".search-target">Events</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Leaders" data-filter-target=".search-target">Leaders</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Civilians" data-filter-target=".search-target">Civilians</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Refugees" data-filter-target=".search-target">Refugees</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Victory" data-filter-target=".search-target">Victory</button>
            <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Cultural Heritage" data-filter-target=".search-target">Cultural Heritage</button>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <div class="gallery-grid search-target">
          <div class="gallery-card search-card" data-category="Events" data-aos="fade-up">
            <div class="card p-2">
              <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=800&q=80"
                alt="Crowd at a historic public gathering" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Crowd at a Historic Gathering</h2>
                <p class="text-muted mb-1">Photographer: Jamil Khan</p>
                <p class="text-muted mb-2">March 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Crowd at a Historic Gathering — March 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Leaders" data-aos="fade-up" data-aos-delay="50">
            <div class="card p-2">
              <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80"
                alt="Portrait of a national leader" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Leadership Portrait</h2>
                <p class="text-muted mb-1">Photographer: Rafiq Ahmed</p>
                <p class="text-muted mb-2">April 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Leadership Portrait — April 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Civilians" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-2">
              <img src="assets/image/Resize1-3.jpg"
                alt="Civilians gathered in a village" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Village Gathering</h2>
                <p class="text-muted mb-1">Photographer: Nisha Begum</p>
                <p class="text-muted mb-2">May 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Village Gathering — May 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Victory" data-aos="fade-up" data-aos-delay="50">
            <div class="card p-2">
              <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80"
                alt="Victory celebration with flags" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Victory Celebration</h2>
                <p class="text-muted mb-1">Photographer: Tareq Jahan</p>
                <p class="text-muted mb-2">December 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Victory Celebration — December 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Cultural Heritage" data-aos="fade-up"
            data-aos-delay="100">
            <div class="card p-2">
              <img src="assets/image/College.jpg"
                alt="Cultural heritage performance and music" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">National Cultural Performance</h2>
                <p class="text-muted mb-1">Photographer: Laila Noor</p>
                <p class="text-muted mb-2">1972</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="National Cultural Performance — 1972">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Events" data-aos="fade-up">
            <div class="card p-2">
              <img src="assets/image/Resize1-3.jpg"
                alt="Clash around a civic demonstration" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Civic Demonstration</h2>
                <p class="text-muted mb-1">Photographer: Priyo Das</p>
                <p class="text-muted mb-2">March 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1529257414772-1960b7bea4eb?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Civic Demonstration — March 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1529257414772-1960b7bea4eb?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
          <div class="gallery-card search-card" data-category="Leaders" data-aos="fade-up" data-aos-delay="50">
            <div class="card p-2">h.com/photo-151
              <img src="assets/image/Resize1-3.jpg"
                alt="Portrait of a public speaker" loading="lazy" />
              <div class="card-body">
                <h2 class="h6">Public Speaker</h2>
                <p class="text-muted mb-1">Photographer: Selim Rahman</p>
                <p class="text-muted mb-2">April 1971</p>
                <button class="btn btn-sm btn-outline-primary"
                  data-lightbox-image="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=80"
                  data-lightbox-caption="Public Speaker — April 1971">View</button>
                <a class="btn btn-sm btn-outline-secondary ms-2"
                  href="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=80"
                  download aria-label="Download image">Download</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

 
 <?php
include "partial/footer.php"
?>
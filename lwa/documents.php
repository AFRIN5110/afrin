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
            <p class="text-uppercase text-primary fw-semibold">Historical documents</p>
            <h1 class="section-title display-5">Lorem ipsum dolor sit amet.</h1>
            <p class="lead">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nisi, molestiae.</p>
          </div>
          <div class="d-flex justify-content-center mt-4">
            <div class="btn-group flex-wrap justify-content-center" role="group" aria-label="Document categories">
              <button class="btn btn-outline-primary active" type="button" data-filter-btn data-filter-value="all" data-filter-target=".search-target">All</button>
              <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Declaration" data-filter-target=".search-target">Declarations</button>
              <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Treaty" data-filter-target=".search-target">Treaties</button>
              <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Correspondence" data-filter-target=".search-target">Correspondence</button>
              <button class="btn btn-outline-primary" type="button" data-filter-btn data-filter-value="Report" data-filter-target=".search-target">Reports</button>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5">
        <div class="container">
          <div class="row g-4 search-target">
            <div class="col-md-6 col-xl-4 search-card" data-category="Declaration" data-aos="fade-up">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80" alt="Archive document preview" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Declaration</span>
                  <h2 class="h5">Declaration of Independence</h2>
                  <p class="text-muted">March 26, 1971</p>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta at fugiat facilis numquam sapiente pariatur.</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="Declaration of Independence" data-modal-body="<p><strong>Category:</strong> Declaration</p><p><strong>Source:</strong> National Archives</p><p><strong>Description:</strong> Historic proclamation issued during the founding days of the independence movement and preserved in the national record.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download declaration document">Download</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 search-card" data-category="Correspondence" data-aos="fade-up" data-aos-delay="50">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=800&q=80" alt="Letter correspondence between officials" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Correspondence</span>
                  <h2 class="h5">Diplomatic Letter Exchange</h2>
                  <p class="text-muted">April 2, 1971</p>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate officia sequi consequuntur, dolorem laborum nemo?</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="Diplomatic Letter Exchange" data-modal-body="<p><strong>Category:</strong> Correspondence</p><p><strong>Source:</strong> Ministry of Foreign Affairs</p><p><strong>Description:</strong> Exchange of letters documenting international awareness and response during the crisis.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download diplomatic letter document">Download</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 search-card" data-category="Report" data-aos="fade-up" data-aos-delay="100">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80" alt="Official report document" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Report</span>
                  <h2 class="h5">Field Report on Civil Displacement</h2>
                  <p class="text-muted">May 10, 1971</p>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Fugit inventore cumque dolorem perferendis et veniam.</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="Field Report on Civil Displacement" data-modal-body="<p><strong>Category:</strong> Report</p><p><strong>Source:</strong> Relief Commission</p><p><strong>Description:</strong> Official report describing displacement, sheltering, and relief efforts in affected districts.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download field report">Download</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 search-card" data-category="Treaty" data-aos="fade-up">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80" alt="Historical treaty document" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Treaty</span>
                  <h2 class="h5">Regional Peace Accord</h2>
                  <p class="text-muted">August 4, 1971</p>
                  <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consequuntur nobis ullam, odio soluta fugit dolores!</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="Regional Peace Accord" data-modal-body="<p><strong>Category:</strong> Treaty</p><p><strong>Source:</strong> Regional Archive</p><p><strong>Description:</strong> Documented regional negotiations and the fragile peace dialogue of the era.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download treaty document">Download</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 search-card" data-category="Report" data-aos="fade-up" data-aos-delay="50">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=800&q=80" alt="Official report on the liberation movement" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Report</span>
                  <h2 class="h5">Military Review of 1971</h2>
                  <p class="text-muted">September 15, 1971</p>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit at mollitia asperiores quisquam voluptatibus laborum.</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="Military Review of 1971" data-modal-body="<p><strong>Category:</strong> Report</p><p><strong>Source:</strong> Defence Archive</p><p><strong>Description:</strong> Strategic analysis compiled for public record and future reading.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download military report">Download</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 search-card" data-category="Declaration" data-aos="fade-up" data-aos-delay="100">
              <div class="card h-100">
                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=800&q=80" alt="Declaration in archive storage" class="card-img-top" loading="lazy" />
                <div class="card-body">
                  <span class="badge bg-primary mb-2">Declaration</span>
                  <h2 class="h5">People's Manifesto</h2>
                  <p class="text-muted">July 1, 1971</p>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Alias, nobis veritatis voluptatem voluptates libero reiciendis?</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal" data-modal-title="People's Manifesto" data-modal-body="<p><strong>Category:</strong> Declaration</p><p><strong>Source:</strong> Civic Archive</p><p><strong>Description:</strong> Declaration of civic principles drafted to guide public support and resilience.</p>">View Details</button>
                    <a class="btn btn-outline-secondary btn-sm" href="#" aria-label="Download manifesto">Download</a>
                  </div>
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
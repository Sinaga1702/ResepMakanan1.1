<style type="text/css">
  .category-card {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    overflow: hidden;
    margin-bottom: 1rem;
    transition: box-shadow 0.2s;
  }

  .category-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  .category-card img {
    width: 100%;
    height: 100px;
    object-fit: cover;
  }

  .category-card .card-body {
    padding: 0.75rem;
  }

  .category-card .card-body a {
    text-decoration: none;
    color: inherit;
  }

  .category-card .card-body a:hover {
    color: #d4a017;
  }
</style>

<div class="p-3 mb-2 bg-warning text-dark text-center">
  <h2>KATEGORI GORENG:</h2>
</div>

<div class="container">
  <div class="row mt-3">
    <div class="col-md-6 col-12 mb-3">
      <div class="category-card">
        <div class="row g-0">
          <div class="col-4">
            <img src="<?= base_url() ?>/image/image 4.png" class="img-fluid" alt="Bakwan Tahu Misoa">
          </div>
          <div class="col-8 d-flex align-items-center">
            <div class="card-body">
              <a href="resep3">
                <h5 class="card-title mb-0">Resep Bakwan Tahu Misoa</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-12 mb-3">
      <div class="category-card">
        <div class="row g-0">
          <div class="col-4">
            <img src="<?= base_url() ?>/image/image 17.png" class="img-fluid" alt="Ayam Goreng Saus Tiram">
          </div>
          <div class="col-8 d-flex align-items-center">
            <div class="card-body">
              <a href="resep4">
                <h5 class="card-title mb-0">Resep Ayam Goreng Saus Tiram</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
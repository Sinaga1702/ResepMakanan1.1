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
  <h2>KATEGORI TUMIS:</h2>
</div>

<div class="container">
  <div class="row mt-3">
    <div class="col-md-6 col-12 mb-3">
      <div class="category-card">
        <div class="row g-0">
          <div class="col-4">
            <img src="<?= base_url() ?>/image/image 15 (1).png" class="img-fluid" alt="Mi goreng Ayam jamur">
          </div>
          <div class="col-8 d-flex align-items-center">
            <div class="card-body">
              <a href="resep7">
                <h5 class="card-title mb-0">Resep Mi goreng Ayam jamur</h5>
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
            <img src="<?= base_url() ?>/image/image 19.png" class="img-fluid" alt="Tumis Kangkung Tempe">
          </div>
          <div class="col-8 d-flex align-items-center">
            <div class="card-body">
              <a href="resep8">
                <h5 class="card-title mb-0">Resep Tumis Kangkung Tempe</h5>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
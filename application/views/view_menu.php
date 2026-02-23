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

  .circle-icon img {
    width: 100%;
    max-width: 200px;
    height: auto;
    border-radius: 50%;
  }
</style>

<!-- Menu Resep -->
<section>
  <div class="row text-center">
    <div class="col mt-5">
      <div class="p-3 mb-2 bg-warning text-dark">
        <h2>Menu Resep Makanan</h2>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row mt-3">
      <?php foreach ($menu_resep as $menu) : ?>
        <div class="col-md-6 col-12 mb-3">
          <div class="category-card">
            <div class="row g-0">
              <div class="col-4">
                <img src="<?= base_url($menu['gambar']) ?>" class="img-fluid" alt="<?= $menu['nama_menu'] ?>">
              </div>
              <div class="col-8 d-flex align-items-center">
                <div class="card-body">
                  <a href="<?= $menu['menu_url'] ?>">
                    <h5 class="card-title mb-0"><?= $menu['nama_menu'] ?></h5>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Kategori -->
<section id="Kategori">
  <div class="row text-center">
    <div class="col">
      <div class="p-3 mb-2 bg-warning text-dark">
        <h2>KATEGORI</h2>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row mt-3 text-center">
      <?php foreach ($kategori as $kategori): ?>
        <div class="col-md-6 col-12 mb-4 text-center">
          <div class="circle-icon">
            <img src="<?= base_url($kategori['gambar']) ?>" alt="<?= $kategori['nama'] ?>">
          </div>
          <a href="<?= base_url('menu/resep/') . $kategori['id_kategori'] ?>">
            <h3 class="mt-3"><?= $kategori['nama'] ?></h3>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Rekomendasi -->
<section id="Rekomendasi">
  <div class="row text-center">
    <div class="col">
      <div class="p-3 mb-2 bg-warning text-dark">
        <h2>REKOMENDASI</h2>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="row mt-3">
      <?php foreach ($rekomendasi as $menu) : ?>
        <div class="col-md-6 col-12 mb-3">
          <div class="category-card">
            <div class="row g-0">
              <div class="col-4">
                <img src="<?= base_url($menu['gambar']) ?>" class="img-fluid" alt="<?= $menu['nama_menu'] ?>">
              </div>
              <div class="col-8 d-flex align-items-center">
                <div class="card-body">
                  <a href="<?= $menu['menu_url'] ?>">
                    <h5 class="card-title mb-0"><?= $menu['nama_menu'] ?></h5>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="container-fluid" style="background-color:gold; color:black">
    <div class="container">
      <footer>
        <div class="row p-2 text-center">
          <p>Created by 211110060 ©2023</p>
        </div>
      </footer>
    </div>
  </div>
</section>
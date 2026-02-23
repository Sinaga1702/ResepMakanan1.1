<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Kategori</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Datamaster</a></li>
            <li class="breadcrumb-item active">Kategori</li>
          </ol>
        </div><!-- /.col -->

      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahModal">
                Tambah Kategori
              </button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Gambar</th>
                    <th>URL</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $i = 1; ?>
                  <?php foreach ($kategori as $gori): ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><?= $gori['nama'] ?></td>
                      <td><?= $gori['gambar'] ?></td>
                      <td><?= $gori['kategori_url'] ?></td>
                      <td><a href="" data-toggle="modal" data-target="#ubahkategori<?= $i ?>"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('datamaster/delete_kategori/') . $gori['id_kategori']; ?>"><i class="fas fa-trash-alt"></i></a>
                      </td>
                    </tr>
                    <?php $i++ ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>

<!-- Edit Modal -->
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Kategori</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <?php echo form_open_multipart('datamaster/kategori'); ?>
        <div class="card-body">
          <div class="form-group">
            <label for="exampleInputEmail1">Nama kategori </label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Kategori">
          </div>
          <div class="form-group">
            <label for="exampleInputFile">Gambar</label>
            <div class="input-group">
              <input type="text" class="form-control" id="gambar" name="gambar" placeholder="Masukkan Kategori URL" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
            </div>
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1">Kategori URL </label>
            <input type="text" class="form-control" id="url" name="url" placeholder="Masukkan Kategori URL">
          </div>
        </div>
        <!-- /.card-body -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<!-- ubah -->
<?php $l = 0; ?>
<?php foreach ($kategori as $gori): $l++ ?>
  <div class="modal fade" id="ubahkategori<?= $l; ?>" tabindex="-1" role="dialog" aria-labelledby="tambahDataModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahDataModalLabel">Ubah kategori </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form method="post" action="<?= base_url('datamaster/update_kategori'); ?>">
            <input type="hidden" class="form-control" id="id" name="id" value="<?= $gori['id_kategori'] ?>">
            <div class="form-group">
              <label for="nama">Nama</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= $gori['nama'] ?>">
            </div>
            <div class="form-group">
              <label for="keterangan">Gambar</label>
              <textarea class="form-control" id="gambar" name="gambar" rows="3"><?= $gori['gambar'] ?></textarea>
            </div>
            <div class="form-group">
              <label for="foto">Url</label>
              <input type="text" class="form-control" id="url" name="url" value="<?= $gori['kategori_url'] ?>">
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
  <?php $i++ ?>
<?php endforeach; ?>
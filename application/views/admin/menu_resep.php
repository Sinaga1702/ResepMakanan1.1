<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Menu</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Datamaster</a></li>
              <li class="breadcrumb-item active">Menu</li>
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
                Tambah Menu
              </button>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Resep</th>
                    <th>Gambar</th>
                    <th>URL</th>
                    <th>Kategori</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php $i=1;?>
                    <?php foreach($menu_resep as $menu):?>
                      <tr>
                        <td><?= $i?></td>
                        <td><?= $menu['nama_menu']?></td>
                        <td><?= $menu['gambar']?></td>
                        <td><?= $menu['menu_url']?></td>
                        <td><?= $menu['nama']?></td>
                        <td><a href="" data-toggle="modal" data-target="#ubahMenu_resep<?= $i?>"><i class="fas fa-edit"></i></a>
                      <a href="<?= base_url('datamaster/delete_menu/'). $menu['id_menu'];?>"><i class="fas fa-trash-alt"></i></a></td>
                      </tr>
                    <?php $i++?>
                    <?php endforeach;?>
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
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <?php echo form_open_multipart('datamaster/menu');?>
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Nama Menu </label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukan Nama Menu">
                  </div>  
                  <div class="form-group">
                    <label for="exampleInputFile">Gambar</label>
                    <div class="input-group">
                      <input type="text" class="form-control" id="gambar" name="gambar" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Menu URL </label>
                    <input type="text" class="form-control" id="url" name="url" placeholder="Masukkan Menu URL">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Kategori</label>
                    <select name="kategori" id="kategori" class="form-control">
                      <?php foreach($kategori as $k):?>
                      <option value="<?=$k['id_kategori']?>"><?= $k['nama']?></option>
                      <?php endforeach?>
                    </select>
                  </div>    
                </div>
                <!-- /.card-body -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      <?php echo form_close();?>
    </div>
  </div>
</div>

<!-- ubah -->
<?php $l=0;?>
  <?php foreach($menu_resep as $menu): $l++?>
    <div class="modal fade" id="ubahMenu_resep<?= $l;?>" tabindex="-1" role="dialog" aria-labelledby="tambahDataModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahDataModalLabel">Ubah resep menu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="<?= base_url('datamaster/update_menu');?>">
                    <input type="hidden" class="form-control" id="id" name="id" value="<?= $menu['id_menu']?>">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= $menu['nama_menu']?>">
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Gambar</label>
                            <textarea class="form-control" id="gambar" name="gambar" rows="3"><?= $menu['gambar']?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="foto">Url gambar</label>
                            <input type="text" class="form-control" id="url" name="url" value="<?= $menu['menu_url']?>">
                        </div>
                </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      <?php echo form_close();?>
    </div>
  </div>
</div>
    <?php $i++?>
 <?php endforeach;?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <?php foreach ($products as $key => $item) : ?>         
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                        <h5 class="card-title"><?= $item['nama'] ?><br><?= $item['harga'] ?><br><?php echo $item['jumlah']; ?></h5>
                    </div>
                </div>
            </div> 
    <?php endforeach ?> 
</div>

  <!-- <table class="table datatable">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Name</th>
        <th scope="col">Position</th>
        <th scope="col">Age</th>
        <th scope="col">Start Date</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Brandon Jacob</td>
        <td>Designer</td>
        <td>28</td>
        <td>2016-05-25</td>
      </tr>
      <tr>
        <th scope="row">2</th>
        <td>Bridie Kessler</td>
        <td>Developer</td>
        <td>35</td>
        <td>2014-12-05</td>
      </tr>
      </tbody>
  </table> -->
  <?= $this->endSection() ?>
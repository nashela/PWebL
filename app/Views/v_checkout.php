<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <!-- Form Checkout -->
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>
        <input type="hidden" name="total_harga" id="total_harga">

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input(['name' => 'nama', 'id' => 'nama', 'class' => 'form-control', 'value' => session()->get('username'), 'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input(['name' => 'alamat', 'id' => 'alamat', 'class' => 'form-control', 'required' => true]) ?>
        </div>
        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input(['name' => 'ongkir', 'id' => 'ongkir', 'class' => 'form-control', 'readonly' => true]) ?>
        </div>

        <!-- Input untuk kode voucher -->
        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <?= form_input(['name' => 'voucher_code', 'id' => 'voucher_code', 'class' => 'form-control', 'placeholder' => 'Masukkan kode voucher']) ?>
            <small class="text-muted">Tersedia: PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25%)</small>
        </div>
        <div class="col-12 mt-3">
            <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary w-100']) ?>
        </div>
        <?= form_close() ?>
    </div>

    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>

                <?php if (!empty($items)) : foreach ($items as $item) : ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><span id="display_subtotal"><?= number_to_currency($total, 'IDR') ?></span></td>
                </tr>

                <tr class="text-danger">
                    <td colspan="2"></td>
                    <td>Diskon Voucher</td>
                    <td>-<span id="display_diskon">IDR 0</span></td>
                </tr>
                <tr class="text-success">
                    <td colspan="2"></td>
                    <td>Biaya Jasa</td>
                    <td>+<span id="display_jasa">IDR 0</span></td>
                </tr>
                <tr class="text-warning">
                    <td colspan="2"></td>
                    <td>Free Mouse</td>
                    <td>-<span id="display_mouse">IDR 0</span></td>
                </tr>
                <tr class="fw-bold">
                    <td colspan="2"></td>
                    <td>Subtotal Promo</td>
                    <td><span id="display_subtotal_promo">IDR 0</span></td>
                </tr>
                <tr class="table-primary fw-bold">
                    <td colspan="2"></td>
                    <td>Grand Total</td>
                    <td><span id="total">IDR 0</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>

$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?? 0 ?>;

    // Trigger perhitungan berkala saat input voucher berubahhh
    $("#voucher_code").on('input', function() {
        hitungTotal();
    });

    // Initialize with any existing voucher code from the URL
    let initialVoucherCode = "<?= $voucher_code ?? '' ?>";
    if (initialVoucherCode) {
        $("#voucher_code").val(initialVoucherCode);
    }

    hitungTotal();

    function hitungTotal() {
        //Perhitungan Biaya Jasa
        let biayaJasa = (subtotal <= 10000000) ? (subtotal * 0.01) : (subtotal * 0.02);
        
        //Voucher Promo
        let code = $("#voucher_code").val().toUpperCase().trim();
        let persen = 0;
        if (code === 'PROMO2025') persen = 10;
        else if (code === 'PROMO2026') persen = 15;
        else if (code === 'AKHIRTAHUN') persen = 25;
        let diskonVoucher = (persen / 100) * subtotal;

        //Free Mouse
        let freeMouse = (subtotal >= 15000000) ? 150000 : 0;

        // Hitung Subtotal Promo & Grand Total
        let subtotalPromo = (subtotal + biayaJasa) - diskonVoucher - freeMouse;
        let grandTotal = subtotalPromo + ongkir;

        // Render ke HTML View
        $("#display_jasa").text(`IDR ${biayaJasa.toLocaleString('id-ID')}`);
        $("#display_diskon").text(`IDR ${diskonVoucher.toLocaleString('id-ID')} (${persen}%)`);
        $("#display_mouse").text(`IDR ${freeMouse.toLocaleString('id-ID')}`);
        $("#display_subtotal_promo").text(`IDR ${subtotalPromo.toLocaleString('id-ID')}`);
        $("#ongkir").val(ongkir);
        $("#total").text(`IDR ${grandTotal.toLocaleString('id-ID')}`);
        $("#total_harga").val(grandTotal);
    }

    // Select2 & Ajax Logistik (Bawaan)
    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) { return { q: params.term }; },
            processResults: function(data) { return data; },
            cache: true
        }
    });

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal();

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>",
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function (data) {
                data.forEach(function (item) {
                    $("#layanan").append($('<option>', {
                        value: item.cost,
                        text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                    }));
                });
                // Ambil nilai ongkir pertama jika ada
                if(data.length > 0) {
                    ongkir = parseInt(data[0].cost);
                    hitungTotal();
                }
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val()) || 0;
        hitungTotal();
    });
});
</script>
<?= $this->endSection() ?>
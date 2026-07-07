<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>
        
        <input type="hidden" name="total_harga" id="total_harga" value="<?= $total ?>">

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true
            ]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control'
            ]) ?>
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
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kode Kupon', 'kode_kupon', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'kode_kupon',
                'id'          => 'kode_kupon',
                'class'       => 'form-control',
                'placeholder' => 'Masukkan kode kupon',
                'value'       => old('kode_kupon')
            ]) ?>
            <small class="text-muted">Tersedia: HEMAT (15%), SUPER (20%)</small>
        </div>

        <div class="col-12 mt-4">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary w-100']
            ) ?>
        </div>

        <?= form_close() ?>
    </div>
    
    <div class="col-lg-6">
        <div class="card p-3 shadow-sm">
            <h5 class="mb-3 fw-bold">Ringkasan Pesanan</h5>
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($items)) :
                        foreach ($items as $index => $item) :
                    ?>
                            <tr>
                                <td><?= $item['name'] ?></td>
                                <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                            </tr>
                    <?php
                        endforeach;
                    endif;
                    ?>
                    
                    <tr class="table-light">
                        <td colspan="2"></td>
                        <td>Subtotal</td>
                        <td class="text-end" id="summary-subtotal"><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td class="text-danger">Diskon Kupon <span id="summary-kupon-text"></span></td>
                        <td class="text-end text-danger" id="summary-diskon">-IDR 0</td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td>Biaya Admin <span id="summary-admin-text"></span></td>
                        <td class="text-end" id="summary-admin">+IDR 0</td>
                    </tr>
                    <tr>
                    <td colspan="2"></td>
                    <td style="color: #2ec4b6;">Cashback</td>
                    <td class="text-end fw-semibold" style="color: #2ec4b6;" id="summary-cashback">IDR 0</td>
                </tr>
                <tr class="border-bottom">
                    <td colspan="2"></td>
                    <td style="color: #00bfff; font-size: 0.9rem;" class="fw-semibold pb-3">
                        Subtotal<br>(+Admin-<br>Kupon)
                    </td>
                    <td class="text-end fw-bold pb-3 text-dark" id="summary-subtotal-final" style="font-size: 1.1rem;">
                        IDR 0
                    </td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td class="pt-3 fw-bold text-dark">
                        Grand Total<br><small class="fw-normal text-muted" style="font-size: 0.8rem;">(incl. Ongkir)</small>
                    </td>
                    <td class="pt-3 text-end fw-bold text-dark" id="summary-grandtotal" style="font-size: 1.25rem;">
                        IDR 0
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        let ongkir = 0;
        let subtotal = <?= $total ?>; // Total murni harga produk dari keranjang

        // Jalankan fungsi kalkulasi pertama kali saat halaman di-load
        hitungTotal();

        // Fungsi kalkulasi real-time sesuai dengan aturan bisnis di lembar soal UAS
        function hitungTotal() {
            let kodeKupon = $("#kode_kupon").val().toUpperCase().trim();
            
            // 1. Perhitungan Diskon Kupon
            let persenDiskon = 0;
            if (kodeKupon === "HEAT" || kodeKupon === "HEMAT") { // antisipasi typo/sesuai soal
                persenDiskon = 0.15;
                $("#summary-kupon-text").text("(15%)");
            } else if (kodeKupon === "SUPER") {
                persenDiskon = 0.20;
                $("#summary-kupon-text").text("(20%)");
            } else {
                $("#summary-kupon-text").text("");
            }
            let diskonKupon = Math.round(subtotal * persenDiskon);

            // 2. Perhitungan Biaya Admin
            let persenAdmin = subtotal <= 20000000 ? 0.005 : 0.0075;
            let biayaAdmin = Math.round(subtotal * persenAdmin);
            $("#summary-admin-text").text(`(${persenAdmin * 100}%)`);

            // 3. Perhitungan Cashback
            let cashback = 0;
            if (subtotal > 10000000) {
                cashback = Math.round(subtotal * 0.02);
                $("#summary-cashback-text").text("(2%)");
            } else {
                $("#summary-cashback-text").text("");
            }

            // 4. Perhitungan Akhir Kombinasi (Subtotal Final & Grand Total)
            let subtotalFinal = subtotal - diskonKupon + biayaAdmin;
            let grandTotal = subtotalFinal + ongkir;

            // 5. Update value ke input form HTML dan teks Ringkasan Tabel
            $("#ongkir").val(ongkir);
            
            // Mengeset nilai dasar total produk murni ke hidden field agar controller menerima data yang benar
            $("#total_harga").val(subtotal); 

            // Render format mata uang rupiah ke layar secara real-time
            $("#summary-diskon").text(`-IDR ${diskonKupon.toLocaleString('id-ID')}`);
            $("#summary-admin").text(`+IDR ${biayaAdmin.toLocaleString('id-ID')}`);
            $("#summary-cashback").text(`IDR ${cashback.toLocaleString('id-ID')}`);
            $("#summary-subtotal-final").text(`IDR ${subtotalFinal.toLocaleString('id-ID')}`);
            $("#summary-grandtotal").text(`IDR ${grandTotal.toLocaleString('id-ID')}`);
        }

        // Event Listener ketika user mengetikkan sesuatu di kolom Kode Kupon
        $("#kode_kupon").on('input', function() {
            hitungTotal();
        });

        // ==========================================
        // FITUR BAWAAN (TIDAK BERUBAH & TETAP AKTIF)
        // ==========================================
        $('#kelurahan').select2({
            placeholder: 'Cari daerah tujuan',
            minimumInputLength: 3,
            ajax: {
                url: '<?= site_url('ajax/destinations') ?>',
                dataType: 'json',
                delay: 300,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return data;
                },
                cache: true
            }
        });

        $("#kelurahan").on('change', function() {
            let id_kelurahan = $(this).val();

            $("#layanan").empty();
            ongkir = 0;
            hitungTotal();

            $.ajax({
                url: "<?= site_url('ajax/costs') ?>",
                dataType: "json",
                data: {
                    destination: id_kelurahan
                },
                success: function(data) {
                    data.forEach(function(item) {
                        $("#layanan").append(
                            $('<option>', {
                                value: item.cost,
                                text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                            })
                        );
                    });
                    
                    // Trigger perubahan ongkir pertama kali saat list opsi layanan muncul
                    if(data.length > 0) {
                        ongkir = parseInt($("#layanan").val());
                        hitungTotal();
                    }
                }
            });
        });

        $("#layanan").on('change', function() {
            ongkir = parseInt($(this).val());
            hitungTotal();
        });
    });
</script>
<?= $this->endSection() ?>
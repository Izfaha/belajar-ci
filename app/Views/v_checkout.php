<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>
        
        <?= form_hidden('total_harga', '') ?>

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
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']
            ) ?>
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
                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                <!-- ini diskon -->
                <tr style="color: red;">
                    <td colspan="2"></td>
                    <td>Diskon</td>
                    <td><span id="label_diskon">-IDR 0 (0%)</span></td>
                </tr>
                <!-- akhir diskon -->
                <tr>
                    <td colspan="2"></td>
                    <td>Total</td>
                    <td><span id="total"><?= number_to_currency($total, 'IDR') ?></span></td>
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
        let subtotal = <?= $total ?>;

        // 2. TAMBAH: Logika penentuan persentase dan nilai diskon di JavaScript
        let persenDiskon = 0;
        let labelPersen = '0%';

        if (subtotal >= 50000000) {
            persenDiskon = 0.15;
            labelPersen = '15%';
        } else if (subtotal >= 30000000) {
            persenDiskon = 0.10;
            labelPersen = '10%';
        } else if (subtotal >= 10000000) {
            persenDiskon = 0.05;
            labelPersen = '5%';
        }

        let nilaiDiskon = subtotal * persenDiskon;

        // akhir logika penentuan prosentase

        hitungTotal();

        function hitungTotal() {
            // Rumus hitung total disesuaikan -> (subtotal - diskon) + ongkir
            let total = (subtotal - nilaiDiskon) + ongkir;

            $("#ongkir").val(ongkir);
            
            // Manipulasi isi teks diskon agar sesuai format gambar (Berwarna merah jika ada diskon)
            if (nilaiDiskon > 0) {
                $("#label_diskon").text(`-IDR ${nilaiDiskon.toLocaleString('id-ID')} (${labelPersen})`);
            } else {
                $("#label_diskon").text(`IDR 0 (0%)`);
            }

            $("#total").text(`IDR ${total.toLocaleString('id-ID')}`);
            $("#total_harga").val(total);
        }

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
                    // Tambahkan opsi default kosong agar memicu event change dengan benar saat memilih layanan pertama kali
                    $("#layanan").append('<option value="0">-- Pilih Layanan --</option>');
                    data.forEach(function(item) {
                        $("#layanan").append(
                            $('<option>', {
                                value: item.cost,
                                text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                            })
                        );
                    });
                }
            });

            $("#layanan").on('change', function() {
                ongkir = parseInt($(this).val()) || 0;
                hitungTotal();
            });
        });
    });
</script>
<?= $this->endSection() ?>

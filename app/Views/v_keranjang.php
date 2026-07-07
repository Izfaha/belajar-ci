<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php
if (session()->getFlashData('success')) {
?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
}
?>

<?php echo form_open('keranjang/edit') ?>
<table class="table datatable">
    <thead>
        <tr>
            <th scope="col">Nama</th>
            <th scope="col">Foto</th>
            <th scope="col">Harga</th>
            <th scope="col">Jumlah</th>
            <th scope="col">Subtotal</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1; // Counter untuk menghasilkan qty1, qty2, dst. agar dibaca oleh Controller
        if (!empty($items)) :
            foreach ($items as $index => $item) :
        ?>
                <tr>
                    <td><?php echo $item['name'] ?></td>
                    
                    <td><img src="<?php echo base_url() . "img/" . $item['options']['foto'] ?>" width="100px"></td>
                    
                    <td><?php echo number_to_currency($item['price'], 'IDR') ?></td>
                    
                    <td>
                        <input type="number" 
                               name="qty<?php echo $i++; ?>" 
                               class="form-control text-center" 
                               value="<?php echo $item['qty'] ?>" 
                               min="1" 
                               style="width: 80px;">
                    </td>
                    
                    <td><?php echo number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    
                    <td>
                        <a href="<?php echo base_url('keranjang/delete/' . $item['rowid'] . '') ?>" class="btn btn-danger" onclick="return confirm('Hapus produk ini dari keranjang?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
        <?php
            endforeach;
        else :
        ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-4">Keranjang belanja kosong.</td>
            </tr>
        <?php
        endif;
        ?>
    </tbody>
</table>

<div class="alert alert-info">
    <?php echo "Total = " . number_to_currency($total, 'IDR') ?>
</div>

<button type="submit" class="btn btn-primary">Perbarui Keranjang</button>

<a class="btn btn-warning" href="<?php echo base_url() ?>keranjang/clear">Kosongkan Keranjang</a>

<?php if (!empty($items)) : ?>
    <a class="btn btn-success" href="<?php echo base_url() ?>checkout">Selesai Belanja</a>
<?php endif; ?>

<?php echo form_close() ?>
<?= $this->endSection() ?>
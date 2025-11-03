        <h4>Data Barang</h4>
        <br />
        <?php if (isset($_GET['success-stok'])) { ?>
            <div class="alert alert-success">
                <p>Tambah Stok Berhasil !</p>
            </div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
            <div class="alert alert-success">
                <p>Tambah Data Berhasil !</p>
            </div>
        <?php } ?>
        <?php if (isset($_GET['remove'])) { ?>
            <div class="alert alert-danger">
                <p>Hapus Data Berhasil !</p>
            </div>
        <?php } ?>

        <?php
        $sql = " select * from barang where stok <= 3";
        $row = $config->prepare($sql);
        $row->execute();
        $r = $row->rowCount();
        if ($r > 0) {
            echo "
				<div class='alert alert-warning'>
					<span class='glyphicon glyphicon-info-sign'></span> Ada <span style='color:red'>$r</span> barang yang Stok tersisa sudah kurang dari 3 items. silahkan pesan lagi !!
					<span class='pull-right'><a href='index.php?page=barang&stok=yes'>Cek Barang <i class='fa fa-angle-double-right'></i></a></span>
				</div>
				";
        }
        ?>
        <!-- Trigger the modal with a button -->
        <button type="button" class="btn btn-primary btn-md mr-2" data-toggle="modal" data-target="#myModal">
            <i class="fa fa-plus"></i> Insert Data</button>
        <a href="index.php?page=barang&stok=yes" class="btn btn-warning btn-md mr-2">
            <i class="fa fa-list"></i> Sortir Stok Kurang</a>
        <a href="index.php?page=barang" class="btn btn-success btn-md">
            <i class="fa fa-refresh"></i> Refresh Data</a>
        <div class="clearfix"></div>
        <br />
        <!-- view barang -->
        <div class="card card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm" id="example1">
                    <thead>
                        <tr style="background:#DFF0D8;color:#333;">
                            <th>No.</th>
                            <th>ID Barang</th>
                            <th>Kategori</th>
                            <th>Nama Barang</th>
                            <th>Merk</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalBeli = 0;
                        $totalJual = 0;
                        $totalStok = 0;
                        if ($_GET['stok'] == 'yes') {
                            $hasil = $lihat->barang_stok();
                        } else {
                            $hasil = $lihat->barang();
                        }
                        $no = 1;
                        foreach ($hasil as $isi) {
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $isi['id_barang']; ?></td>
                                <td><?php echo $isi['nama_kategori']; ?></td>
                                <td><?php echo $isi['nama_barang']; ?></td>
                                <td><?php echo $isi['merk']; ?></td>
                                <td>
                                    <?php if ($isi['stok'] == '0') { ?>
                                        <button class="btn btn-danger"> Habis</button>
                                    <?php } else { ?>
                                        <?php echo $isi['stok']; ?>
                                    <?php } ?>
                                </td>
                                <td>Rp.<?php echo number_format($isi['harga_beli']); ?>,-</td>
                                <td>Rp.<?php echo number_format($isi['harga_jual']); ?>,-</td>
                                <td> <?php echo $isi['satuan_barang']; ?></td>
                                <td>
                                    <?php if ((int)$isi['stok'] <= 3) { ?>
                                        <form method="POST" action="fungsi/edit/edit.php?stok=edit" class="d-inline-flex align-items-center gap-1">
                                            <input type="number" name="restok" class="form-control form-control-sm" placeholder="Qty" min="1" style="width:90px;">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($isi['id_barang'], ENT_QUOTES) ?>">
                                            <button class="btn btn-primary btn-sm" title="Restok" aria-label="Restok">
                                                <i class="fa fa-plus-circle"></i>
                                            </button>
                                            <a
                                                href="fungsi/hapus/hapus.php?barang=hapus&id=<?= urlencode($isi['id_barang']) ?>"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus"
                                                aria-label="Hapus"
                                                onclick="return confirm('Hapus Data barang ?');">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </form>
                                    <?php } else { ?>
                                        <a
                                            href="index.php?page=barang/details&barang=<?= urlencode($isi['id_barang']) ?>"
                                            class="btn btn-primary btn-xs"
                                            title="Details"
                                            aria-label="Details">
                                            <i class="fa fa-info-circle"></i>
                                        </a>

                                        <a
                                            href="index.php?page=barang/edit&barang=<?= urlencode($isi['id_barang']) ?>"
                                            class="btn btn-warning btn-xs"
                                            title="Edit"
                                            aria-label="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a
                                            href="fungsi/hapus/hapus.php?barang=hapus&id=<?= urlencode($isi['id_barang']) ?>"
                                            class="btn btn-danger btn-xs"
                                            title="Hapus"
                                            aria-label="Hapus"
                                            onclick="return confirm('Hapus Data barang ?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    <?php } ?>
                                </td>

                            </tr>
                        <?php
                            $no++;
                            $totalBeli += $isi['harga_beli'] * $isi['stok'];
                            $totalJual += $isi['harga_jual'] * $isi['stok'];
                            $totalStok += $isi['stok'];
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5">Total </td>
                            <th><?php echo $totalStok; ?></td>
                            <th>Rp.<?php echo number_format($totalBeli); ?>,-</td>
                            <th>Rp.<?php echo number_format($totalJual); ?>,-</td>
                            <th colspan="2" style="background:#ddd"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <!-- end view barang -->
        <!-- tambah barang MODALS-->
        <!-- Modal -->

        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content" style=" border-radius:0px;">
                    <div class="modal-header" style="background:#285c64;color:#fff;">
                        <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Barang</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="fungsi/tambah/tambah.php?barang=tambah" method="POST">
                        <div class="modal-body">
                            <table class="table table-striped bordered">
                                <?php
                                $format = $lihat->barang_id();
                                ?>
                                <tr>
                                    <td>ID Barang</td>
                                    <td><input type="text" readonly="readonly" required value="<?php echo $format; ?>"
                                            class="form-control" name="id"></td>
                                </tr>
                                <tr>
                                    <td>Kategori</td>
                                    <td>
                                        <select name="kategori" class="form-control" required>
                                            <option value="#">Pilih Kategori</option>
                                            <?php $kat = $lihat->kategori();
                                            foreach ($kat as $isi) {     ?>
                                                <option value="<?php echo $isi['id_kategori']; ?>">
                                                    <?php echo $isi['nama_kategori']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Barang</td>
                                    <td><input type="text" placeholder="Nama Barang" required class="form-control"
                                            name="nama"></td>
                                </tr>
                                <tr>
                                    <td>Merk Barang</td>
                                    <td><input type="text" placeholder="Merk Barang" required class="form-control"
                                            name="merk"></td>
                                </tr>
                                <tr>
                                    <td>Harga Beli</td>
                                    <td><input type="number" placeholder="Harga beli" required class="form-control"
                                            name="beli"></td>
                                </tr>
                                <tr>
                                    <td>Harga Jual</td>
                                    <td><input type="number" placeholder="Harga Jual" required class="form-control"
                                            name="jual"></td>
                                </tr>
                                <tr>
                                    <td>Satuan Barang</td>
                                    <td>
                                        <select name="satuan" class="form-control" required>
                                            <option value="">Pilih Satuan</option>

                                            <optgroup label="Umum / Kemasan">
                                                <option value="PCS">PCS</option>
                                                <option value="UNIT">UNIT</option>
                                                <option value="SET">SET</option>
                                                <option value="PAKET">PAKET</option>
                                                <option value="BOX">BOX / DUS</option>
                                                <option value="PAK">PAK</option>
                                                <option value="ROLL">ROLL</option>
                                                <option value="KALENG">KALENG</option>
                                                <option value="GALON">GALON</option>
                                                <option value="DRUM">DRUM</option>
                                                <option value="BUAH">BUAH</option>
                                                <option value="LEMBAR">LEMBAR</option>
                                                <option value="BATANG">BATANG</option>
                                                <option value="SAK">SAK</option>
                                                <option value="ZAK">ZAK</option>
                                            </optgroup>

                                            <optgroup label="Panjang">
                                                <option value="MM">MM</option>
                                                <option value="CM">CM</option>
                                                <option value="M">METER</option>
                                            </optgroup>

                                            <optgroup label="Luas">
                                                <option value="M2">M²</option>
                                            </optgroup>

                                            <optgroup label="Volume">
                                                <option value="L">LITER</option>
                                                <option value="ML">ML</option>
                                                <option value="M3">M³</option>
                                            </optgroup>

                                            <optgroup label="Berat">
                                                <option value="GR">GRAM</option>
                                                <option value="KG">KG</option>
                                                <option value="TON">TON</option>
                                            </optgroup>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Stok</td>
                                    <td><input type="number" required Placeholder="Stok" class="form-control"
                                            name="stok"></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Input</td>
                                    <td><input type="text" required readonly="readonly" class="form-control"
                                            value="<?php echo  date("j F Y, G:i"); ?>" name="tgl"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Insert
                                Data</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
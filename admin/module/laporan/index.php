<?php 
// =================== KONFIGURASI UNTUK PREDIKSI EMA ===================
$DB_HOST = 'localhost';
$DB_NAME = 'db_toko';
$DB_USER = 'root';   // ganti jika perlu
$DB_PASS = '';       // ganti jika perlu

$ALPHA = 0.5;  // alpha fixed
$DAYS  = 60;   // jendela histori internal 60 hari (tanpa form)

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Parser tanggal_input (string ID/en) -> Y-m-d
function to_ymd($str){
  if (preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$str)) {
    $t = strtotime($str); return $t ? date('Y-m-d', $t) : null;
  }
  $bulan_id = [
    'januari'=>1,'februari'=>2,'maret'=>3,'april'=>4,'mei'=>5,'juni'=>6,
    'juli'=>7,'agustus'=>8,'september'=>9,'oktober'=>10,'november'=>11,'desember'=>12
  ];
  $s = strtolower(trim((string)$str));
  if (preg_match('/(\d{1,2})\s+([a-z]+)\s+(\d{4})/', $s, $m)) {
    $d = (int)$m[1]; $b = $bulan_id[$m[2]] ?? null; $y = (int)$m[3];
    if ($b) return sprintf('%04d-%02d-%02d', $y, $b, $d);
  }
  $t = strtotime((string)$str);
  return $t ? date('Y-m-d', $t) : null;
}

// EMA terakhir dari deret (urut ASC)
function ema_last(array $values, float $alpha){
  if (empty($values)) return 0.0;
  $ema = (float)$values[0];
  for ($i=1; $i<count($values); $i++){
    $ema = $alpha * (float)$values[$i] + (1.0 - $alpha) * $ema;
  }
  return $ema; // forecast t+1
}

$bulan_tes =[
  '01'=>"Januari",'02'=>"Februari",'03'=>"Maret",'04'=>"April",
  '05'=>"Mei",'06'=>"Juni",'07'=>"Juli",'08'=>"Agustus",
  '09'=>"September",'10'=>"Oktober",'11'=>"November",'12'=>"Desember"
];
?>
<div class="row">
  <div class="col-md-12">
    <h4>
      <?php if(!empty($_GET['cari'])){ ?>
        Data Laporan Penjualan <?= h($bulan_tes[$_POST['bln']] ?? ''); ?> <?= h($_POST['thn'] ?? ''); ?>
      <?php }elseif(!empty($_GET['hari'])){?>
        Data Laporan Penjualan <?= h($_POST['hari'] ?? ''); ?>
      <?php }else{?>
        Data Laporan Penjualan <?= $bulan_tes[date('m')];?> <?= date('Y');?>
      <?php }?>
    </h4>
    <br />

    <!-- ===================== CARD 1: FILTER ===================== -->
    <div class="card mb-4">
      <div class="card-header" style="background:#F0F6FF;">
        <h5 class="card-title mt-2 mb-0"><i class="fa fa-filter"></i> Filter Laporan</h5>
      </div>
      <div class="card-body p-0">
        <!-- Form Bulan -->
        <form method="post" action="index.php?page=laporan&cari=ok">
          <table class="table table-striped mb-0">
            <tr>
              <th style="width:35%;">Pilih Bulan</th>
              <th style="width:35%;">Pilih Tahun</th>
              <th style="width:30%;">Aksi</th>
            </tr>
            <tr>
              <td>
                <select name="bln" class="form-control">
                  <option selected="selected">Bulan</option>
                  <?php
                    $bulan=array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
                    $bln1 = array('01','02','03','04','05','06','07','08','09','10','11','12');
                    for($c=0; $c<count($bulan); $c++){
                      echo "<option value='{$bln1[$c]}'> {$bulan[$c]} </option>";
                    }
                  ?>
                </select>
              </td>
              <td>
                <?php
                  $now=date('Y');
                  echo "<select name='thn' class='form-control'>";
                  echo '<option selected="selected">Tahun</option>';
                  for ($a=2017;$a<=$now;$a++){
                    echo "<option value='$a'>$a</option>";
                  }
                  echo "</select>";
                ?>
              </td>
              <td>
                <input type="hidden" name="periode" value="ya">
                <button class="btn btn-primary">
                  <i class="fa fa-search"></i> Cari
                </button>
                <a href="index.php?page=laporan" class="btn btn-success">
                  <i class="fa fa-refresh"></i> Refresh</a>

                <?php if(!empty($_GET['cari'])){?>
                  <a href="excel.php?cari=yes&bln=<?= h($_POST['bln'] ?? ''); ?>&thn=<?= h($_POST['thn'] ?? ''); ?>"
                     class="btn btn-info"><i class="fa fa-download"></i> Excel</a>
                <?php }else{?>
                  <a href="excel.php" class="btn btn-info"><i class="fa fa-download"></i> Excel</a>
                <?php }?>
              </td>
            </tr>
          </table>
        </form>

        <!-- Form Hari -->
        <form method="post" action="index.php?page=laporan&hari=cek">
          <table class="table table-striped mb-0">
            <tr>
              <th style="width:70%;">Pilih Hari</th>
              <th style="width:30%;">Aksi</th>
            </tr>
            <tr>
              <td>
                <input type="date" value="<?= date('Y-m-d');?>" class="form-control" name="hari">
              </td>
              <td>
                <input type="hidden" name="periode" value="ya">
                <button class="btn btn-primary">
                  <i class="fa fa-search"></i> Cari
                </button>
                <a href="index.php?page=laporan" class="btn btn-success">
                  <i class="fa fa-refresh"></i> Refresh</a>

                <?php if(!empty($_GET['hari'])){?>
                  <a href="excel.php?hari=cek&tgl=<?= h($_POST['hari'] ?? ''); ?>" class="btn btn-info">
                    <i class="fa fa-download"></i> Excel</a>
                <?php }else{?>
                  <a href="excel.php" class="btn btn-info"><i class="fa fa-download"></i> Excel</a>
                <?php }?>
              </td>
            </tr>
          </table>
        </form>
      </div>
    </div>

    <!-- ===================== CARD 2: LAPORAN ===================== -->
    <div class="card mb-4">
      <div class="card-header" style="background:#E9F9EF;">
        <h5 class="card-title mt-2 mb-0"><i class="fa fa-table"></i> Laporan Penjualan</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered w-100 table-sm" id="example1">
            <thead>
              <tr style="background:#DFF0D8;color:#333;">
                <th>No</th>
                <th>ID Barang</th>
                <th>Nama Barang</th>
                <th style="width:10%;">Jumlah</th>
                <th style="width:10%;">Modal</th>
                <th style="width:10%;">Total</th>
                <th>Kasir</th>
                <th>Tanggal Input</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                // $lihat diambil dari sistem kamu (sudah ada di kode sebelumnya)
                $no=1; 
                if(!empty($_GET['cari'])){
                  $periode = ($_POST['bln'] ?? '').'-'.($_POST['thn'] ?? '');
                  $jumlah = 0; $bayar = 0;
                  $hasil = $lihat->periode_jual($periode);
                }elseif(!empty($_GET['hari'])){
                  $hari = $_POST['hari'] ?? '';
                  $jumlah = 0; $bayar = 0;
                  $hasil = $lihat->hari_jual($hari);
                }else{
                  $hasil = $lihat->jual();
                }

                $bayar = 0;
                $jumlah = 0;
                $modal = 0;
                foreach($hasil as $isi){ 
                  $bayar += $isi['total'];
                  $modal += $isi['harga_beli'] * $isi['jumlah'];
                  $jumlah += $isi['jumlah'];
              ?>
              <tr>
                <td><?= $no;?></td>
                <td><?= h($isi['id_barang']);?></td>
                <td><?= h($isi['nama_barang']);?></td>
                <td><?= h($isi['jumlah']);?></td>
                <td>Rp.<?= number_format($isi['harga_beli'] * $isi['jumlah']);?>,-</td>
                <td>Rp.<?= number_format($isi['total']);?>,-</td>
                <td><?= h($isi['nm_member']);?></td>
                <td><?= h($isi['tanggal_input']);?></td>
              </tr>
              <?php $no++; } ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3">Total Terjual</th>
                <th><?= $jumlah;?></th>
                <th>Rp.<?= number_format($modal);?>,-</th>
                <th>Rp.<?= number_format($bayar);?>,-</th>
                <th style="background:#0bb365;color:#fff;">Keuntungan</th>
                <th style="background:#0bb365;color:#fff;">Rp.<?= number_format($bayar-$modal);?>,-</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <!-- ===================== CARD 3: PREDIKSI EMA ===================== -->
       <!-- ===================== CARD 3: PREDIKSI EMA (sesuai rumusmu, FIX) ===================== -->
    <div class="card">
      <div class="card-header" style="background:#FFF7E6;">
        <h5 class="card-title mt-2 mb-0">
          <i class="fa fa-line-chart"></i> Prediksi Permintaan Besok (EMA α=0.5, sesuai rumus)
        </h5>
      </div>
      <div class="card-body">
        <?php
          // === PREDIKSI EMA (FIX)
          try {
            $db = new PDO(
              "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
              $DB_USER, $DB_PASS,
              [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
              ]
            );
          } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Gagal konek DB untuk prediksi: '.h($e->getMessage()).'</div>';
            $db = null;
          }

          // α tetap 0.5
          $ALPHA = 0.5;

          // Opsi: jika ingin memaksa seed EMA₁ manual (mis. 50), isi angka; kalau NULL -> pakai X₁ (hari pertama)
          $SEED_EMA = null; // contoh: $SEED_EMA = 50;

          // Ambil semua barang
          $prediksi_rows = [];
          if ($db){
            $barang = $db->query("SELECT id_barang, nama_barang, IFNULL(stok,0) AS stok FROM barang ORDER BY id_barang ASC")->fetchAll();

            // Ambil seluruh nota, aggregate per-hari (tanpa padding hari kosong)
            $stmt = $db->prepare("
              SELECT id_barang,
                     DATE_FORMAT(
                       CASE
                         WHEN tanggal_input REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}' THEN DATE(tanggal_input)
                         ELSE STR_TO_DATE(SUBSTRING_INDEX(tanggal_input, ',', 1), '%e %M %Y')
                       END
                     , '%Y-%m-%d') AS tgl,
                     SUM(CAST(jumlah AS DECIMAL(16,4))) AS qty
              FROM nota
              GROUP BY id_barang, tgl
              HAVING tgl IS NOT NULL
              ORDER BY id_barang, tgl ASC
            ");
            $stmt->execute();
            $all = $stmt->fetchAll();

            // Susun per barang: deret (tgl => qty) terurut ASC TANPA padding 0
            $byItem = [];
            foreach ($all as $r) {
              $byItem[$r['id_barang']][] = ['tgl'=>$r['tgl'], 'qty'=>(float)$r['qty']];
            }

            foreach ($barang as $b) {
              $idb   = $b['id_barang'];
              $stok  = (float)$b['stok'];
              $nm    = $b['nama_barang'];

              $series = $byItem[$idb] ?? [];
              if (empty($series)) {
                // tidak ada histori -> tidak bisa hitung EMA
                $prediksi_rows[] = [
                  'id_barang'=>$idb,'nama_barang'=>$nm,'stok'=>$stok,
                  'ema_prev'=>0,'Xt'=>0,'forecast_demand'=>0,'pred_stok_besok'=>$stok,'rekom_beli'=>0
                ];
                continue;
              }

              // Pastikan urut tanggal ASC
              usort($series, fn($a,$b)=>strcmp($a['tgl'],$b['tgl']));

              // Ambil Xt (hari ini) = entry terakhir pada seri
              $last = end($series);
              $Xt = (float)$last['qty'];
              // Seri sampai kemarin (semua kecuali terakhir)
              array_pop($series);

              // Hitung EMA_{t-1}
              if (empty($series)) {
                // tidak ada kemarin -> EMA_{t-1} = (seed atau X_t pertama)
                $EMA_prev = ($SEED_EMA !== null) ? (float)$SEED_EMA : $Xt;
              } else {
                // buat array nilai untuk EMA kumulatif
                $vals = array_map(fn($r)=>(float)$r['qty'], $series);
                // seed
                $ema = ($SEED_EMA !== null) ? (float)$SEED_EMA : (float)$vals[0];
                for ($i=0; $i<count($vals); $i++){
                  // EMA_i = α*X_i + (1-α)*EMA_{i-1}
                  if ($i==0 && $SEED_EMA !== null) {
                    // EMA_0 sudah seed manual, lalu proses normal
                    $ema = $ALPHA * (float)$vals[$i] + (1.0-$ALPHA) * $ema;
                  } elseif ($i>0 || ($i==0 && $SEED_EMA===null)) {
                    // normal step
                    $ema = $ALPHA * (float)$vals[$i] + (1.0-$ALPHA) * $ema;
                  }
                }
                $EMA_prev = $ema; // ini adalah EMA sampai tanggal kemarin
              }

              // EMA_t = α*X_t + (1-α)*EMA_{t-1}
              $EMA_today = $ALPHA * $Xt + (1.0 - $ALPHA) * $EMA_prev;

              // Prediksi besok = EMA_today
              $forecast_demand = round($EMA_today, 2);
              $pred_stok_besok = $stok - $forecast_demand;
              $pred_stok_besok = ($pred_stok_besok < 0) ? 0 : round($pred_stok_besok, 2);
              $rekom_beli      = $stok - $forecast_demand;
              $rekom_beli      = ($rekom_beli < 0) ? round(abs($rekom_beli),2) : 0;

              $prediksi_rows[] = [
                'id_barang'=>$idb, 'nama_barang'=>$nm, 'stok'=>$stok,
                'ema_prev'=>round($EMA_prev,2), 'Xt'=>round($Xt,2),
                'forecast_demand'=>$forecast_demand, 'pred_stok_besok'=>$pred_stok_besok,
                'rekom_beli'=>$rekom_beli
              ];
            }
          }
        ?>

        <div class="table-responsive">
          <table class="table table-bordered w-100 table-sm">
            <thead>
              <tr style="background:#FFF1CC;color:#333;">
                
                <th>Nama Barang</th>
                <th style="width:100px; text-align:right;">Stok</th>
                <th style="width:120px; text-align:right;">EMA<sub>t-1</sub></th>
                <th style="width:120px; text-align:right;">X<sub>t</sub> (Hari Ini)</th>
                <th style="width:170px; text-align:right;">Prediksi Besok</th>
                <th style="width:150px; text-align:right;">Rekom. Beli</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($prediksi_rows)): ?>
                <?php foreach ($prediksi_rows as $r): 
                  $cls = ($r['pred_stok_besok']==0 && $r['forecast_demand']>0) ? 'style="color:#d9534f;font-weight:700;"'
                        : ($r['rekom_beli']>0 ? 'style="color:#f0ad4e;font-weight:600;"' : 'style="color:#5cb85c;font-weight:600;"');
                ?>
                <tr>
                  <td><?= h($r['nama_barang']) ?></td>
                  <td style="text-align:right;"><?= number_format($r['stok'],0,',','.') ?></td>
                  <td style="text-align:right;"><?= number_format($r['ema_prev'],2,',','.') ?></td>
                  <td style="text-align:right;"><?= number_format($r['Xt'],2,',','.') ?></td>
                  <td <?= $cls ?> style="text-align:right;"><?= number_format($r['forecast_demand'],2,',','.') ?></td>
                  <td style="text-align:right;">
                    <?php if ($r['rekom_beli']>0): ?>
                      <span class="badge bg-danger" style="font-size:95%;"><?= number_format($r['rekom_beli'],2,',','.') ?></span>
                    <?php else: ?>
                      <span class="badge bg-success" style="font-size:95%;">0</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="7">Belum ada data untuk prediksi.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <p class="text-muted" style="font-size:12px;">
          Rumus: <em>EMA<sub>t</sub> = (X<sub>t</sub>×0.5) + (EMA<sub>t-1</sub>×0.5)</em>.  
          Tanpa padding hari 0; EMA<sub>t-1</sub> dihitung dari semua hari sebelum hari ini.  
          Atur seed awal dengan <code>$SEED_EMA</code> jika ingin meniru contoh manual (mis. 50).
        </p>
      </div>
    </div>
    <!-- =================== END CARD 3 =================== -->

    <!-- =================== END CARD 3 =================== -->

  </div>
</div>

<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_koreksi_".date('Y-m-d').".xls");
?>
<table>
  <thead>
	  <tr>
		  
		  <th>Nama Cabang</th>
		  <th>Kode Cabang</th>
		  <th>Nama Nasabah</th>
		  <th>Nomor Rekening</th>
		  
		  <th>Nomor Telephone</th>
		  <th>Jenis Transaksi</th>
		  <th>Nominal Transaksi</th>
		  <th>Tanggal Transaksi</th>
		  <th>Tanggal Koreksi</th>
		  
		  <th>Status</th>
	  </tr>
  </thead>   
  <tbody>
  <?php 
	
	foreach($laporan_koreksi as $row): 
	$S_NOREK = $row->S_NOREK;
	$S_NOREK2 = substr($S_NOREK,5,10);
	$STATUSNYA = $row->STATUSNYA;
	//$decodeS_NOREK = $this->enc->fogit($S_NOREK);
  ?>
	<tr>
		
		<td class="center"><?php echo $row->N_NAMA_CABANG; ?></td>
		<td class="center"><?php echo $row->S_BRANCH; ?></td>
		<td class="center"><?php echo $row->N_NAMA_NASABAH; ?></td>
		<td class="center"><?php echo $S_NOREK2; ?></td>
		
		<td class="center"><?php echo $row->N_NO_HP; ?></td>
		<td class="center"><?php echo $row->S_KETERANGAN; ?></td>
		<td class="center price"><?php echo $row->BIT97; ?></td>
		<td class="center"><?php echo $row->S_TANGGAL_KIRIM; ?></td>
		<td class="center"><?php echo $row->TANGGAL_KOREKSI; ?></td>
		
		<td class="center"><?php echo $row->STATUSNYA; ?></td>
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>
<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_penutupan_data_nasabah.xls");
?>
<table>
  <thead>
	  <tr>
		  
		  <th>Nama Cabang</th>
		  <th>Kode Cabang</th>
		  <th>Nama Nasabah</th>
		  <th>Nomor Rekening</th>
		  
		  <th>Nomor Telephone</th>
		  <th>Pilihan Transaksi</th>
		  <th>Nominal Notifikasi</th>
		  <th>Tanggal Pendaftaran</th>
		  <th>User Penutup</th>
		  
		  <th>Tanggal Penutupan</th>
	  </tr>
  </thead>   
  <tbody>
  <?php 
	//$no = 1;
	foreach($laporan_penutupan as $row): 
	$S_NOREK = $row->S_NOREK;
	$S_NOREK2 = substr($S_NOREK,5,10);
	$S_TANGGALINPUT = $row->S_TANGGALINPUT;
	$explode2 = explode("-",$S_TANGGALINPUT);
	$newS_TANGGALINPUT = $explode2[2].'-'.$explode2[1].'-'.$explode2[0];
	
	$S_TANGGAL_UPDATE = $row->S_TANGGAL_UPDATE;
	$explode1 = explode("-",$S_TANGGAL_UPDATE);
	$newS_TANGGAL_UPDATE = $explode1[2].'-'.$explode1[1].'-'.$explode1[0];
	//$decodeS_NOREK = $this->enc->fogit($S_NOREK);
  ?>
	<tr>
		
		<td class="center"><?php echo $row->N_NAMA_CABANG; ?></td>
		<td class="center"><?php echo $row->S_BRANCH; ?></td>
		<td class="center"><?php echo $row->N_NAMA_NASABAH; ?></td>
		<td class="center"><?php echo $S_NOREK2; ?></td>
		
		<td class="center"><?php echo $row->N_NO_HP; ?></td>
		<td class="center"><?php echo $row->S_KETERANGAN; ?></td>
		<td class="center price"><?php echo $row->N_NOMINALTRANSAKSI; ?></td>
		<td class="center"><?php echo $newS_TANGGALINPUT; ?></td>
		<td class="center"><?php echo $row->S_USER_UPDATE; ?></td>
		
		<td class="center"><?php echo $newS_TANGGAL_UPDATE; ?></td>
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>
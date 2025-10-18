<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Report-Inputan_".date('Y-m-d').".xls");
?>
<table class="table table-striped table-bordered bootstrap-datatable datatable">
  <thead>
	  <tr>
		  <th>No. Rekening</th>
		  <th>Tanggal Input</th>
		  <th>Nama Nasabah</th>
		  <th>Biller</th>
		  <th>ID Pelanggan</th>
		  
		  <th>Tanggal Debet</th>
		  <th>No HP SMS Notif</th>
		  <th>Status</th>
		  
	  </tr>
  </thead>   
  <tbody>
  <?php 
	$no = 1;
	$urutan = 1;
	foreach($getReportInputan as $row): 
	$S_NOREK = $row->S_NOREK;
	$S_NAMA = $row->S_NAMA;
	$S_KODE_APP = $row->S_KODE_APP;
	$S_IDPEL = $row->S_IDPEL;
	$S_NEXTPROCESSDATE = $row->S_NEXTPROCESSDATE;
	$S_KETERANGAN = $row->S_KETERANGAN;
	$N_STSRECORD = $row->N_STSRECORD;
	$NAMA_APP = $row->NAMA_APP;
	$N_IDX_KODE_APP = $row->N_IDX_KODE_APP;
	$S_TGLINPUT = $row->S_TGLINPUT;
	$S_HPNOTIF = $row->S_HPNOTIF;
	$S_CABANG = $row->S_CABANG;
	
  ?>
	<tr>
		<td class="center"><?php echo $row->S_NOREK; ?></td>
		<td class="center"><?php echo $row->S_TGLINPUT; ?></td>
		<td class="center"><?php echo $row->S_NAMA; ?></td>
		<td class="center"><?php echo $row->NAMA_APP; ?></td>
		<td class="center"><?php echo $row->S_IDPEL; ?></td>
		
		<td class="center"><?php echo $row->S_NEXTPROCESSDATE; ?></td>
		<td class="center"><?php echo $row->S_HPNOTIF; ?></td>
		<td class="center"><?php echo $row->S_KETERANGAN; ?></td>
		
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>
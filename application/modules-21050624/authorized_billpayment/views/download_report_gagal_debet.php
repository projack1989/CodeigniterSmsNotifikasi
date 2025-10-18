<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Report-Inputan_".date('Y-m-d').".xls");
?>
<table class="table table-striped table-bordered bootstrap-datatable datatable">
  <thead>
	  <tr>
		  <th>Tanggal Input</th>
		  <th>No. Rekening</th>
		  <th>Nama Nasabah</th>
		  <th>Biller</th>
		  <th>ID Pelanggan</th>
		  
		  <th>Tanggal Debet</th>
		  <th>No. Referensi Status</th>
		  <th>Status</th>
		  
	  </tr>
  </thead>   
  <tbody>
  <?php 
	$no = 1;
	$urutan = 1;
	foreach($getReportGagalDebet as $row): 
	$S_TGLINPUT = $row->S_TGLINPUT;
	$substrS_TGLINPUTy = substr($S_TGLINPUT,0,-4);
	$substrS_TGLINPUTm = substr($S_TGLINPUT,4,2);
	$substrS_TGLINPUTd = substr($S_TGLINPUT,6,2);
	$newDate = $substrS_TGLINPUTd.'-'.$substrS_TGLINPUTm.'-'.$substrS_TGLINPUTy;
	$S_NOREK = $row->S_NOREK;
	$S_NAMA = $row->S_NAMA;
	$Nama_App = $row->Nama_App;
	$S_IDPEL = $row->S_IDPEL;
	$S_TGLPROSES = $row->S_TGLPROSES;
	$S_RRN = $row->S_RRN;
	$STATUSNYA = $row->STATUSNYA;
	
  ?>
	<tr>
		<td class="center"><?php echo $newDate; ?></td>
		<td class="center"><?php echo $row->S_NOREK; ?></td>
		<td class="center"><?php echo $row->S_NAMA; ?></td>
		<td class="center"><?php echo $row->Nama_App; ?></td>
		<td class="center"><?php echo $row->S_IDPEL; ?></td>
		
		<td class="center"><?php echo $row->S_TGLPROSES; ?></td>
		<td class="center"><?php echo $row->S_RRN; ?></td>
		<td class="center"><?php echo $row->STATUSNYA; ?></td>
		
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>
<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_pengiriman_sms_".date('Y-m-d').".xls");
?>
<table>
	  <thead>
		  <tr>
			  
			  <th>Nama Cabang</th>
			  <th>Kode Cabang</th>
			  <th>Nama Nasabah</th>
			  <th>Nomor Rekening</th>
			  
			  <th>Nomor Telephone</th>
			  <th>Tanggal Transaksi</th>
			  <th>Jenis Transaksi</th>
			  <th>Nominal Transaksi</th>
			  <th>Status</th>
			  
			  <th>Keterangan</th>
		  </tr>
	  </thead>   
	  <tbody>
	  <?php 
		
		foreach($laporan_pengiriman_sms as $row): 
		$S_NOREK = $row->S_NOREK;
		$S_NOREK2 = substr($S_NOREK,5,10);
		$BIT48 = $row->BIT48;
		$BIT97 = $row->BIT97;
		$subStrBIT48 = substr($BIT48,15);
		
		$TRANSDATE = $row->TRANSDATE;
		$explodeTRANSDATE =  explode("-", $TRANSDATE);
		$subStrTRANSDATE1 = substr($TRANSDATE,0,4);
		$subStrTRANSDATE2 = substr($TRANSDATE,4,5);
		$subStrTRANSDATE3 = substr($TRANSDATE,6,7);
		$subStrTRANSDATE4 = substr($subStrTRANSDATE2,0,2);
		//$getTRANSDATE = $subStrTRANSDATE1.'-'.$subStrTRANSDATE4.'-'.$subStrTRANSDATE3;
		$getTRANSDATE = $subStrTRANSDATE3.'-'.$subStrTRANSDATE4.'-'.$subStrTRANSDATE1;
		//print_r($subStrTRANSDATE1);die;
		//$getTRANSDATE= $explodeTRANSDATE[2].'-'.$explodeTRANSDATE[1].'-'.$explodeTRANSDATE[0];
		//$decodeS_NOREK = $this->enc->fogit($S_NOREK);
	  ?>
		<tr>
			
			<td class="center"><?php echo $row->N_NAMA_CABANG; ?></td>
			<td class="center"><?php echo $row->S_BRANCH; ?></td>
			<td class="center"><?php echo $row->N_NAMA_NASABAH; ?></td>
			<td class="center"><?php echo $S_NOREK2; ?></td>
			
			<td class="center"><?php echo $row->N_NO_HP; ?></td>
			<td class="center"><?php echo $getTRANSDATE	; ?></td>
			<td class="center"><?php echo $row->S_KETERANGAN; ?></td>
			<!--<td class="center price"><?php echo $row->N_NOMINALTRANSAKSI; ?></td>-->
			<td class="center"><?php echo $row->BIT97; ?></td>
			<td class="center"><?php echo $row->STATUS_PENGIRIMAN; ?></td>
			
			<td class="center"><?php echo $subStrBIT48; ?></td>
		</tr>
		<?php endforeach; ?>
	  </tbody>
  </table>
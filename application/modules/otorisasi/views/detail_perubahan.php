<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/DT_bootstrap.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
<!--	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>-->
	<!-- end: CSS -->
	

	<!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	  	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
		<link id="ie-style" href="css/ie.css" rel="stylesheet">
	<![endif]-->
	
	<!--[if IE 9]>
		<link id="ie9style" href="css/ie9.css" rel="stylesheet">
	<![endif]-->
		
	<!-- start: Favicon -->
	<link rel="shortcut icon" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/img/favicon.ico">
	<!-- end: Favicon -->
	<ul class="breadcrumb">
				<li>
					<i class="icon-home"></i>
					<a href="">Otorisasi</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Perubahan</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
		<div class="row-fluid">		
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Detail Perubahan Datass</h2>
						<div class="box-icon">
						
						<!--
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						-->
						</div>
					</div>
					<div class="box-content">
					<form action="<?php echo site_url('otorisasi/setujui_perubahan'); ?>" method="post">
					 <?php 
							$no = 1;
							foreach($detail_perubahan_baru as $getRekening): 
					?>
					<input type="hidden" name="S_NOREK" value="<?php echo $getRekening->S_NOREK; ?>" />
					<input type="hidden" name="N_ID_NASABAH_SMS[]" value="<?php echo $getRekening->N_ID_NASABAH_SMS; ?>" />
					<?php endforeach; ?>
						<table class="table table-striped table-bordered">
						  <thead>
							  <tr>
								  <!--<th><input type="checkbox" id="checkall" name="checkAll"></th>
								  <th rowspan='1'>No</th>-->
								  <th>Nama Cabang</th>
								  <th>Kode Cabang</th>
								  <th>Nama Nasabah</th>
								  <th>No. Rekening</th>
								  
								  <th>No. Telepon</th>
								  <th>Pilihan Transaksi</th>
								  <th>Nominal Notifikasi</th>
								  <th>Tanggal Pendaftaran</th>
								  <th>Keterangan</th>
								 
							  </tr>
						  </thead>   
						  <tbody>
							<!--- Bagian ini untuk perubahan yang baru -->
							<?php 
							$no = 1;
							foreach($detail_perubahan_baru as $row1): 
							$S_NOREK = $row1->S_NOREK;
							$decodeS_NOREK = $this->enc->fogit($S_NOREK);
							
							
							
							//$TANGGAL_PENDAFTARAN = $row1->TANGGAL_PENDAFTARAN; 
							
							$S_TANGGALINPUT = $row1->S_TANGGALINPUT; 
							$explodeS_TANGGALINPUT =  explode("-", $S_TANGGALINPUT);
							$getS_TANGGALINPUT= $explodeS_TANGGALINPUT[2].'-'.$explodeS_TANGGALINPUT[1].'-'.$explodeS_TANGGALINPUT[0];
							
							?>
							<tr>
								<!--<td><input type="checkbox" name="msg[]" value="<?php echo $row1->N_NO_HP; ?>"></td>
								<td><?php echo $no++; ?></td>-->
								<td class="center"><?php echo $row1->N_NAMA_CABANG; ?></td>
								<td class="center"><?php echo $row1->S_BRANCH; ?></td>
								<td class="center"><?php echo $row1->N_NAMA_NASABAH; ?></td>
								<td class="center"><?php echo $row1->S_NOREK; ?></td>
								
								<td class="center"><?php echo $row1->N_NO_HP; ?></td>
								<td class="center"><?php echo $row1->S_KETERANGAN; ?></td>
								<td class="center"><?php echo $row1->N_NOMINALTRANSAKSI; ?></td>
								<td class="center"><?php echo $getS_TANGGALINPUT; ?></td>
								<td class="center">Sebelum</td>
								
							</tr>
							<?php endforeach; ?>
							<!--- End Bagian ini untuk perubahan yang baru -->
							
						  </tbody>
						</table>

						<table class="table table-striped table-bordered">
						  <thead>
							  <tr>
								  <!--<th><input type="checkbox" id="checkall" name="checkAll"></th>
								  <th rowspan='1'>No</th>-->
								  <th>Nama Cabang</th>
								  <th>Kode Cabang</th>
								  <th>Nama Nasabah</th>
								  <th>No. Rekening</th>
								  
								  <th>No. Telepon</th>
								  <th>Pilihan Transaksi</th>
								  <th>Nominal Notifikasi</th>
								  <th>Tanggal Perubahan</th>
								  <th>Keterangan</th>
								 
							  </tr>
						  </thead>   
						  <tbody>
							
							<!--- Bagian ini untuk perubahan yang baru -->
							<?php 
							$no = 1;
							foreach($detail_perubahan_lama as $row2): 
							$N_NO_HP_UPDATE = $row2->N_NO_HP_UPDATE;
							$S_NOREK = $row2->S_NOREK;
							$decodeS_NOREK = $this->enc->fogit($S_NOREK);
							
							$S_TANGGAL_UPDATE = $row2->S_TANGGAL_UPDATE; 
							$explodeS_TANGGAL_UPDATE =  explode("-", $S_TANGGAL_UPDATE);
							$getS_TANGGAL_UPDATE= $explodeS_TANGGAL_UPDATE[2].'-'.$explodeS_TANGGAL_UPDATE[1].'-'.$explodeS_TANGGAL_UPDATE[0];
							
							$S_TANGGALINPUT = $row2->S_TANGGALINPUT; 
							$explodeS_TANGGALINPUT =  explode("-", $S_TANGGALINPUT);
							$getS_TANGGALINPUT= $explodeS_TANGGALINPUT[2].'-'.$explodeS_TANGGALINPUT[1].'-'.$explodeS_TANGGALINPUT[0];
							
							?>
							<tr>
								<!--<td><input type="checkbox" name="msg[]" value="<?php echo $row2->N_NO_HP; ?>"></td>
								<td><?php echo $no++; ?></td>-->
								<td class="center"><?php echo $row2->N_NAMA_CABANG; ?></td>
								<td class="center"><?php echo $row2->S_BRANCH; ?></td>
								<td class="center"><?php echo $row2->N_NAMA_NASABAH; ?></td>
								<td class="center"><?php echo $row2->S_NOREK; ?></td>
								
								<td class="center"><?php echo $row2->N_NO_HP_UPDATE; ?></td>
								<td class="center"><?php echo $row2->S_KETERANGAN; ?></td>
								<td class="center"><?php echo $row2->N_NOMINALTRANSAKSI; ?></td>
								<td class="center"><?php echo $getS_TANGGAL_UPDATE; ?></td>
								<td class="center">Sesudah</td>
								
							</tr>
							<?php endforeach; ?>
							<!--- End Bagian ini untuk perubahan yang baru -->
							
						  </tbody>
						</table>
						<div class="form-actions">
							  <button name="proses" value="approve_otorisasi" type="submit" class="btn btn-primary">Setujui</button>	 
							  <button name="proses" value="reject_otorisasi" type="submit" class="btn btn-danger">Tolak</button>	 
							  <a href="<?php echo site_url('otorisasi/data_otorisasi'); ?>" class="btn btn-warning">Keluar</a>
							  
							</div>
					</form>
					</div>
				</div><!--/span-->
			
			</div><!--/row-->
		
	
<!-- start: JavaScript-->

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-1.9.1.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-migrate-1.0.0.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-ui-1.10.0.custom.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.ui.touch-punch.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/modernizr.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/bootstrap.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.cookie.js"></script>
	
		<script src='<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/fullcalendar.min.js'></script>
	
		<script src='<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.dataTables.min.js'></script>

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/excanvas.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.pie.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.stack.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.resize.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.chosen.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.uniform.min.js"></script>
		
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.cleditor.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.noty.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.elfinder.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.raty.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.iphone.toggle.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.uploadify-3.1.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.gritter.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.imagesloaded.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.masonry.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.knob.modified.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.sparkline.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/counter.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/retina.js"></script>

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/custom.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.number.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/DT_bootstrap.js"></script>
		
		<script>
		$(function () {
			$('#checkall').on('click', function () {
				$(this).closest('tr').find(':checkbox').prop('checked', this.checked);
			});
		});
		
		$('.price').number( true, 2 );
		
		</script>	
		
		
	<!-- end: JavaScript-->
	
<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
	<!--<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	 end: CSS -->
	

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
					<a href="">Laporan</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Data Nasabah</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
		<div class="row-fluid sortable">		
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Hasil Pencarian - Laporan Perubahan1</h2>
						<div class="box-icon">
						
						<!--
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						-->
						</div>
					</div>
					<div class="box-content">
						<table class="table table-striped table-bordered bootstrap-datatable datatable">
						  <thead>
							  <tr>
								  <th>No</th>
								  <th>Nama Cabang</th>
								  <th>Kode Cabang</th>
								  <th>Nama Nasabah</th>
								  <th>Nomor Rekening</th>
								  
								  <th>Nomor Telephone</th>
								  <th>Pilihan Transaksi</th>
								  <th>Nominal Notifikasi</th>
								  <th>Tanggal Pendaftaran</th>
								  <th>User Perubah</th>
								  
								  <th>Tanggal Perubahan</th>
							  </tr>
						  </thead>   
						  <tbody>
						  <?php 
							$no = 1;
							foreach($laporan_perubahan_data_nasabah as $row): 
							$S_NOREK = $row->S_NOREK;
							$S_NOREK2 = substr($S_NOREK,5,10);
							$S_TANGGALINPUT = $row->S_TANGGALINPUT;
							$explode1 = explode('-',$S_TANGGALINPUT);
							$newS_TANGGALINPUT = $explode1[2].'-'.$explode1[1].'-'.$explode1[0];
							
							$S_TANGGALINPUT = $row->S_TANGGALINPUT;
							$explode3 = explode('-',$S_TANGGALINPUT);
							$newS_TANGGALINPUT = $explode3[2].'-'.$explode3[1].'-'.$explode3[0];
							
							//$TANGGAL_PEDAFTARAN = $row->TANGGAL_PEDAFTARAN;
							
							$S_TANGGAL_UPDATE = $row->S_TANGGAL_UPDATE;
							$explode2 = explode('-',$S_TANGGAL_UPDATE);
							$newS_TANGGAL_UPDATE = $explode2[2].'-'.$explode2[1].'-'.$explode2[0];
							//$decodeS_NOREK = $this->enc->fogit($S_NOREK);
						  ?>
							<tr>
								<td><?php echo $no++; ?></td>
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
					  <div class="form-actions">							  
						  <div class="col-md-6"></div>
						  <div class="col-md-6">
						  <span class="pull-right">
							<a href="<?php echo site_url('laporan/excel_laporan_perubahan_data_nasabah1/'.$N_ID_PARAMETER.'/'.$TANGGAL_AWAL.'/'.$TANGGAL_AKHIR); ?>" class="btn btn-primary">Download to Excel</a>
						  </span>
						  </div>
					  </div>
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
		
		<script>	
		$('.price').number( true, 2 );
		</script>	
		
		
	<!-- end: JavaScript-->
	
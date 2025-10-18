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
					<a href="">Authorized</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Data Report Inputan</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>		
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Daftar Report Inputan</h2>
						<div class="box-icon">					
						<!--
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						-->
						</div>
					</div>
					<div class="box-content">
						  <fieldset>
							
							<table class="table table-striped table-bordered bootstrap-datatable datatable">
							  <thead>
								  <tr>
									  <th>No</th>
									  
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
								foreach($data_report_cabang as $row): 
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
									<td><?php echo $no++; ?></td>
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
							
							<div class="form-actions">							  
							  <div class="col-md-6"></div>
							  <div class="col-md-6">
							  <span class="pull-right">
								<a href="<?php echo site_url('authorized_billpayment/download_report_cabang/'.$BRANCHBSMI_IDX.'/'.$PERIODE_INPUTAN_AWAL.'/'.$PERIODE_INPUTAN_AKHIR); ?>" class="btn btn-primary">Download to Excel</a>
							  </span>
							  </div>
							</div>	
							
						  </fieldset>
						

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
	
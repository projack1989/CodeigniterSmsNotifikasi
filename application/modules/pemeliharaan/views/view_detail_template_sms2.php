<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
	<!--<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>-->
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
					<a href="">Laporan</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Data Template SMS - <?php echo $S_KETERANGAN; ?></a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
		<div class="row-fluid sortable">		
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Data Template SMS</h2>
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
								  
								  <th>Kode Auxtrc</th>
								  <th>D/C</th>
								  <th>Template SMS 1</th>
								  
								  <th>Template SMS 2</th>
								  <!--<th>Template SMS 3</th>-->
								  <th>Detail Template</th>
								  <th>Proses</th>
							  </tr>
						  </thead>   
						  <tbody>
						  <?php 
							$no = 1;
							foreach($data_template_sms as $row): 
							$ID_TEMPLATE_SMS = $row->ID_TEMPLATE_SMS;
							$S_JENISTRANS = $row->S_JENISTRANS;
							$S_AUXTRC = $row->S_AUXTRC;
							$S_DORC = $row->S_DORC;
							$S_ISI_SMS1 = $row->S_ISI_SMS1;
							
							$S_ISI_SMS2 = $row->S_ISI_SMS2;
							$S_ISI_SMS3 = $row->S_ISI_SMS3;
							$N_HAVE_DETAIL = $row->N_HAVE_DETAIL;
							$KET_DETAIL = $row->KET_DETAIL;
							//$S_JENIS_NOTIFIKASI = $row->S_JENIS_NOTIFIKASI;
							
						  ?>
							<tr>
								<td><?php echo $no++; ?></td>
								
								<?php if ($N_HAVE_DETAIL =='1'){ ?>
								<td class="center"><a href="<?php echo site_url('pemeliharaan/detail_template_sms/'.$row->S_AUXTRC); ?>"><font color="blue"/><?php echo $row->S_AUXTRC; ?></font></a></td>
								<?php }else { ?>
								<td class="center"><?php echo $row->S_AUXTRC; ?></td>
								<?php } ?>
								<td class="center"><?php echo $row->S_DORC; ?></td>
								<td class="center"><?php echo $row->S_ISI_SMS1; ?></td>
								
								<td class="center"><?php echo $row->S_ISI_SMS2; ?></td>
								<!--<td class="center"><?php echo $row->S_ISI_SMS3; ?></td>-->
								<td class="center"><?php echo $row->KET_DETAIL; ?></td>
								<td class="center">
									<a href="<?php echo site_url('pemeliharaan/edit_template_sms/'.$ID_TEMPLATE_SMS); ?>" /><span class="label label-success">Edit</span></a>
									<a href="<?php echo site_url('pemeliharaan/delete_template_sms/'.$ID_TEMPLATE_SMS); ?>" onclick="return confirm('Anda Yakin?')"/><span class="label label-important">Delete</span></a>
								</td>

							</tr>
							<?php endforeach; ?>
						  </tbody>
					  </table>     
						<div class="form-actions">
							  <a href="<?php echo site_url('pemeliharaan/tambah_template_sms'); ?>" class="btn btn-primary">Tambah</a>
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
	
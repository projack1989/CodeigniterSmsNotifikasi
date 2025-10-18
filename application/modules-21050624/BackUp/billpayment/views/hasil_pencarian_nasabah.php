<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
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
					<a href="">Billpayment</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Hasil Pencariansss</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
		<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon edit"></i><span class="break"></span>Isikan Form Dibawah Ini</h2>
						<!--
						<div class="box-icon">
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						</div>
						-->
					</div>
					<div class="box-content">
						<form method="post" action="<?php echo site_url('billpayment/cari_detail_nasabah'); ?>" class="form-horizontal" id="form_daftar_billpayment">
						  <fieldset>
						  <?php foreach($getDataNasabah as $dataNasabah): ?>
						  <div class="control-group">
							  <label class="control-label" for="typeahead">No. Rek. Pendebetan</label>
							  <div class="controls">
								<input type="text" class="span3" name="NO_REK_PENDEBETAN" id="NO_REK_PENDEBETAN"  value="<?php echo $dataNasabah->acctno; ?>" readonly	/>
								<!--<input type="submit" name="submit" class="btn btn-primary" value="cari" id="cari">-->
							  </div>
							</div>
							<div class="control-group">
							  <label class="control-label" for="typeahead">Nama Nasabah</label>
							  <div class="controls">							  
								<input type="text" class="span6" name="NAMA_NASABAH" id="NAMA_NASABAH" value="<?php echo $dataNasabah->nama; ?>" readonly/>							  
							  </div>
							</div>
						  <?php endforeach; ?>
							<div class="control-group">
							  <label class="control-label" for="typeahead">ID Pelanggan</label>
							  <div class="controls">
								<input type="text" class="span6" name="ID_PELANGGAN" id="ID_PELANGGAN" value="<?php echo set_value('ID_PELANGGAN'); ?>"/> 
							  </div>
							</div>
							
							<div class="control-group">
								<label class="control-label" for="selectError1">Biller</label>
								<div class="controls">
								
								  <select id="BILLER" name="BILLER">
								   <?php foreach($getBiller as $row): ?>
									<option value="<?php echo $row->S_KODE_APP; ?>" /><?php echo $row->Nama_App; ?></option>
								   <?php endforeach; ?>
								  </select>
								 
								 <!--
								  <select name="BILLER[]" multiple="multiple">
										<?php foreach($getBiller as $row): ?>
											<option value="<?php echo $row->S_KODE_APP; ?>" /><?php echo $row->Nama_App; ?></option>
										<?php endforeach; ?>
									</select>
								-->
								</div>
							</div>

							<div class="control-group">
							  <label class="control-label" for="typeahead">Tanggal Debet</label>
							  <div class="controls">
								<input type="text" class="input-xlarge datepicker" name="TANGGAL_DEBET" id="TANGGAL_DEBET"/>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead">No. HP Sms Notifikasi</label>
							  <div class="controls">
								<input type="text" class="span6" name="NO_HP_SMS_NOTIF" id="NO_HP_SMS_NOTIF"/>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead"></label>
							  <div class="controls">
								<input type="submit" class="btn btn-primary" name="submit" value="Daftar" id="daftar"/>
								</form>
								<a href="<?php echo site_url('billpayment'); ?>" class="btn btn-danger">Back</a>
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
		
		<script type="text/javascript" src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/jquery-validation/dist/jquery.validate.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/form-validation.js"></script>
		
	<!-- end: JavaScript-->
	
	<script type="text/javascript">
	
		$(document).ready(function() {
			$('#form_daftar_billpayment').validate({
				rules: {
					ID_PELANGGAN: {           
						required: true,
						//number:true
					},
					BILLER: {           
						required: true,
						//number:true
					},
					NO_REK_PENDEBETAN: {           
						required: true,
						//number:true
					},
					NAMA_NASABAH: {           
						required: true,
						//number:true
					},
					TANGGAL_DEBET: {           
						required: true,
						date:true
					},
					NO_HP_SMS_NOTIF: {           
						required: true,
						number:true
					},
					
				},
				messages: {               
					ID_PELANGGAN: {
						  required:"<font color=red>ID Pelanggan Tidak Boleh Kosong</font>",              
						  //number:"<font color=red>Nomor Rekening Hanya Boleh Angka</font>"                  
					},
					BILLER: {
						  required:"<font color=red>Biller Tidak Boleh Kosong</font>",              
						  //number:"<font color=red>Nomor Rekening Hanya Boleh Angka</font>"                  
					},
					NO_REK_PENDEBETAN: {
						  required:"<font color=red>Nomor Rekening Pendebetan Tidak Boleh Kosong</font>",              
						  //number:"<font color=red>Nomor Rekening Hanya Boleh Angka</font>"                  
					},
					NAMA_NASABAH: {
						  required:"<font color=red>Nama Nasabah Tidak Boleh Kosong</font>",              
						  //number:"<font color=red>Nomor Rekening Hanya Boleh Angka</font>"                  
					},
					TANGGAL_DEBET: {
						  required:"<font color=red>Tanggal Debet Tidak Boleh Kosong</font>",              
						  date:"<font color=red>Tanggal tidak valid</font>"                  
					},
					NO_HP_SMS_NOTIF: {
						  required:"<font color=red>Nomor HP SMS Notifikasi Tidak Boleh Kosong</font>",              
						  number:"<font color=red>Hanya boleh diisi angka</font>"                  
					},
					
				}

			}); 
			
			
			
		});
		</script>
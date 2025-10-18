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
					<a href="">Pemeliharaan</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Ubah SMS Notifikasi</a></li>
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
						<form method="post" action="<?php echo site_url('pemeliharaan/simpan_perubahan_sms_notifikasi'); ?>" class="form-horizontal" id="form_daftar_pemeliharaan">
						<?php 
							foreach($ubah_sms_notifikasi as $data): 
							$N_ID_NASABAH_SMS = $data->N_ID_NASABAH_SMS;
							$N_NO_HP = $data->N_NO_HP;
							$decodeN_NO_HP = $this->enc->fogit($N_NO_HP);
							$decodeN_ID_NASABAH_SMS = $this->enc->fogit($N_ID_NASABAH_SMS);
						?>
						  <fieldset>
						</form>
							<div class="control-group">
							  <label class="control-label" for="fileInput">No. HP</label>
							  <div class="controls">
								<input type="text" class="span3" name="UBAH_NO_HP" value="<?php echo $data->N_NO_HP; ?>" />
								<!-- di encrypt dulu bro soalnya nanti parameter ini yang dikirim untuk update -->
								<input type="hidden" class="span3" name="N_ID_NASABAH_SMS" value="<?php echo $decodeN_ID_NASABAH_SMS; ?>" readonly/>
								<input type="hidden" class="span3" name="N_NO_HP" value="<?php echo $decodeN_NO_HP; ?>" readonly/>
								<input type="hidden" class="span3" name="decodeS_NOREK" value="<?php echo $decodeS_NOREK; ?>" readonly/>
							  </div>
							</div>
							<?php endforeach; ?>
							<div class="control-group">
								<label class="control-label" for="fileInput">Pilihan Transaksi</label>
								<div class="controls">
								  <select data-rel="chosen" name="N_JENISTRANSAKSI">
								  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
									<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>" selected="selected"><?php echo $row1->S_KETERANGAN; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							
							<div class="control-group">
								<label class="control-label" for="fileInput">Pilihan Nominal Notifikasi</label>
								<div class="controls">
								  <select data-rel="chosen" name="ID_NOMINALTRANSAKSI">
								  <?php foreach($mGetNominalTransaksi as $row2): ?>
									<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" selected="selected"> Rp<?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							<div class="form-actions">
							  <button type="submit" class="btn btn-primary">Update</button> 
							  <a href="<?php echo site_url('pemeliharaan/data_pemeliharaan'); ?>" class="btn btn-danger">Cancel</a>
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
		
		<script type="text/javascript" src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/jquery-validation/dist/jquery.validate.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/form-validation.js"></script>
		<!-- end: JavaScript-->
	
		<script type="text/javascript">
		$('.price').number( true, 2 );
		$(document).ready(function() {
			$('#form_daftar_pemeliharaan').validate({
				rules: {
					ACCTNO: {           
						required: true,
						number:true
					}
				},
				messages: {               
					ACCTNO: {
						  required:"<font color=red>Nomor Rekening Tidak Boleh Kosong</font>",              
						  number:"<font color=red>Nomor Rekening Hanya Boleh Angka</font>"                  
						  }
				}

			}); 
		});
		</script>
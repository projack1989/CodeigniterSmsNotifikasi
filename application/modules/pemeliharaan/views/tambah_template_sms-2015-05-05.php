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
					<a href="">SMS</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Tambah Template SMS</a></li>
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
						<form method="post" action="<?php echo site_url('pemeliharaan/simpan_tambah_template_sms'); ?>" class="form-horizontal" id="form_tambah_template_sms">
							<fieldset>							
								<div class="control-group">
								  <label class="control-label" for="txtFromDate">Jenis Transaksi</label>
								  <div class="controls">
									
									<select class="input-xlarge" name="S_JENISTRANS" id="S_JENISTRANS">
										<option value="">Pilih Jenis Transaksi</option>
										<?php foreach($jenis_notifikasi as $row): ?>													
											<option value="<?php echo $row->N_ID_JENIS_NOTIFIKASI; ?>"><?php echo $row->S_JENIS_NOTIFIKASI; ?></option>
										<?php endforeach; ?>
									  </select>
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Kode AUXTRC</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="S_AUXTRC" id="S_AUXTRC">
								  </div>
								</div>
								
								<div class="control-group">
									<label class="control-label">Debet / Kredit</label>
									<div class="controls">
									  <select class="input-xlarge" name="S_DORC" id="S_DORC">
										<option value="D">Debet</option>
										<option value="K">Kredit</option>
									  </select>
									</div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS1</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="S_TEMPLATE_SMS1" id="S_TEMPLATE_SMS1">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS2</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="S_TEMPLATE_SMS2" id="S_TEMPLATE_SMS2">
								  </div>
								</div>
								<!--
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS3</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="S_TEMPLATE_SMS3" id="S_TEMPLATE_SMS3">
								  </div>
								</div>
								-->
								<!--
								<div class="control-group">
									<label class="control-label">Detail SMS ?</label>
									<div class="controls">
									  <select class="input-xlarge" name="N_HAVE_DETAIL" id="N_HAVE_DETAIL">
										<option value="">--Pilih--</option>
										<option value="1">Ya</option>
										<option value="0">Tidak</option>
									  </select>
									</div>
								</div>
								-->
								<div class="detail-template-sms">
								
								<div class="page-header">
								  <b>Isikan form di bawah ini untuk template SMS Pembayaran</b>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Kode AUXTRC</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="S_AUXTRC2" id="S_AUXTRC2">
								  </div>
								</div>
								
								<div class="control-group">
									<label class="control-label">Debet / Kredit</label>
									<div class="controls">
									  <select class="input-xlarge" name="S_DORC2" id="S_DORC2">
										<option value="D">Debet</option>
										<option value="K">Kredit</option>
									  </select>
									</div>
								</div> 
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Kode Produk</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="KODE_PRODUK" id="KODE_PRODUK">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS1</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="DETAIL_S_TEMPLATE_SMS1" id="DETAIL_S_TEMPLATE_SMS1">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS2</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="DETAIL_S_TEMPLATE_SMS2" id="DETAIL_S_TEMPLATE_SMS2">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Template SMS3</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="DETAIL_S_TEMPLATE_SMS3" id="DETAIL_S_TEMPLATE_SMS3">
								  </div>
								</div>
								
								</div>
								<div class="form-actions">
									<button type="submit" class="btn btn-primary">Simpan</button>
								</div>
							</fieldset>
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
		
		<script type="text/javascript" src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/jquery-validation/dist/jquery.validate.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/form-validation.js"></script>
		
	<!-- end: JavaScript-->
	
	<script type="text/javascript">
		$(document).ready(function() {
			
			//$(".detail-template-sms").hide();
			
			
			/*
			$("#S_JENISTRANS").change(function(){
				$( "select option:selected").each(function(){
					if($(this).attr("value")==6){
						$(".detail-template-sms").show();
					}else if($(this).attr("value")==7){
						$(".detail-template-sms").show();
					}else{
						$(".detail-template-sms").hide();
					}
				});
			});
			*/
			
			$('#form_daftar_pemeliharaan').validate({
				rules: {
					N_ID_PARAMETER: {           
						required: true
					},
					txtFromDate: {           
						required: true
					},
					txtToDate: {           
						required: true
					}					
				},
				messages: {               
					N_ID_PARAMETER: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					txtFromDate: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					txtToDate: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },		  
				}
			}); 
		});
		
		$("#txtFromDate").datepicker({
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				  $("#txtToDate").datepicker("option","minDate", selected)
				}
			});
			$("#txtToDate").datepicker({ 
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				   $("#txtFromDate").datepicker("option","maxDate", selected)
				}
			});  
		
		</script>
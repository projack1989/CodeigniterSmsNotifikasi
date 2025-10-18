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
				<li><a href="#">Report Inputan</a></li>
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
					
						<form method="post" action="<?php echo site_url('authorized_billpayment/data_report_inputan'); ?>" class="form-horizontal" id="form_pencarian_report_inputan">
						  <fieldset>
							
							<div class="control-group">
								<label class="control-label" for="selectError">Kode Cabang</label>
								<div class="controls">
								  <select id="BRANCHBSMI_IDX" name="BRANCHBSMI_IDX" data-rel="chosen">
									<?php foreach($getCabang as $dataCabang): ?>
									<option value="<?php echo $dataCabang->BRANCHBSMI_ID; ?>" /><?php echo $dataCabang->BRANCHBSMI_ID; ?></option>
								   <?php endforeach; ?>
								  </select>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" for="selectError">Nama Cabang</label>
								<div class="controls">
								  <select id="BRANCHBSMI_NAME" name="BRANCHBSMI_NAME" readonly/></select>
								</div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead">Periode Inputan Awal</label>
							  <div class="controls">
								<input type="text" class="span3 datepicker" name="PERIODE_INPUTAN_AWAL" id="PERIODE_INPUTAN_AWAL"/>
								
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead">Periode Inputan Akhir</label>
							  <div class="controls">
								<input type="text" class="span3 datepicker" name="PERIODE_INPUTAN_AKHIR" id="PERIODE_INPUTAN_AKHIR"/>
								
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead"></label>
							  <div class="controls">
								<input type="submit" name="cari" class="btn btn-primary" value="cari" id="cari">
							  </div>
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
			$('#form_pencarian_report_inputan').validate({
				rules: {
					
					PERIODE_INPUTAN_AWAL: {           
						required: true,
						//date:true
					},
					PERIODE_INPUTAN_AKHIR: {           
						required: true,
						//date:true
					},
					BRANCHBSMI_IDX: {           
						required: true,
						number: true
					},
					BRANCHBSMI_NAME: {           
						required: true
					},
					
					
				},
				messages: {               
					
					PERIODE_INPUTAN_AWAL: {
						  required:"<font color=red>Periode Awal tidak boleh kosong</font>",              
						  //date:"<font color=red>Format tanggal tidak valid</font>"                  
					},
					PERIODE_INPUTAN_AKHIR: {
						  required:"<font color=red>Periode Akhir tidak boleh kosong</font>",              
						  //date:"<font color=red>Format tanggal tidak valid</font>"                  
					},
					BRANCHBSMI_IDX: {
						  required:"<font color=red>Kode Cabang Tidak Boleh Kosong</font>",
						  number:"<font color=red>Hanya boleh angka</font>"
					},
					BRANCHBSMI_NAME: {
						  required:"<font color=red>Nama Cabang Tidak Boleh Kosong</font>"
					}
					
				}

			}); 
			
		});
		
		$("#PERIODE_INPUTAN_AWAL").datepicker({
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				  $("#PERIODE_INPUTAN_AKHIR").datepicker("option","minDate", selected)
				}
			});
			$("#PERIODE_INPUTAN_AKHIR").datepicker({ 
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				   $("#PERIODE_INPUTAN_AWAL").datepicker("option","maxDate", selected)
				}
			});  
		</script>
		
		<script>

			selected_cabang();
			
			function selected_cabang(){
			$('#BRANCHBSMI_IDX').change(function(){
				//alert('#id_package');
					//refresh listbox
					$('#BRANCHBSMI_NAME').empty();
					
					var BRANCHBSMI_IDX = $(this).val();
					
					// alert(id);
					$.ajax({
						url : '<?php echo base_url('index.php/authorized_billpayment/load_cabang/'); ?>',
						type : 'POST',
						dataType :'json',
						data : {BRANCHBSMI_IDX:BRANCHBSMI_IDX},
						success: function(data){

						//$('<option value=0> All </option>').appendTo("#id_kota");

						$.each(data, function()
						{
							
						  $('<option value='+ this.BRANCHBSMI_NAME +'>'+ this.BRANCHBSMI_NAME + '</option>').appendTo("#BRANCHBSMI_NAME");
						  //$('<input type="text" id="price" name="price" class="form-control" value='+ this.price +' />').appendTo("#price");
										
						})
					  }
					});
				});
			}
		</script>
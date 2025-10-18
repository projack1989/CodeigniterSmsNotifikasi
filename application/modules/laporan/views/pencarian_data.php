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
					<a href="">Otorisasi</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Pencarian Laporan</a></li>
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
						<form method="post" action="<?php echo site_url('laporan/hasil_pencarian'); ?>" class="form-horizontal" id="form_daftar_pemeliharaan">
							<fieldset>
								<div class="control-group">
									<label class="control-label" for="fileInput">Laporan</label>
									<div class="controls">
									
									  <select class="input-xlarge" name="N_ID_PARAMETER" id="N_ID_PARAMETER" required>
										<option value="">Pilih Jenis Laporan</option>
										<?php foreach($getParameterLaporan as $row): ?>													
											<option value="<?php echo $row->N_ID_PARAMETER ?>"><?php echo $row->S_KETERANGAN ?></option>
										<?php endforeach; ?>
									  </select>
									</div>
								</div>
							
								<div class="control-group tanggal_pencarian">
								  <label class="control-label" for="txtFromDate">Tanggal Awal</label>
								  <div class="controls">
									<input type="text" class="input-xlarge datepicker" name="TANGGAL_AWAL" id="TANGGAL_AWAL">
								  </div>
								</div>
								
								<div class="control-group tanggal_pencarian">
								  <label class="control-label" for="txtToDate">Tanggal Akhir</label>
								  <div class="controls">
									<input type="text" class="input-xlarge datepicker" name="TANGGAL_AKHIR" id="TANGGAL_AKHIR">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">No Rekening</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="NO_REKENING" id="NO_REKENING">
								  </div>
								</div>
								
								<div class="control-group">
								  <label class="control-label" for="txtToDate">Kode Cabang</label>
								  <div class="controls">
									<input type="text" class="input-xlarge" name="KODE_CABANG" id="KODE_CABANG">
								  </div>
								</div>
								
								<div class="control-group" id="show_PARAMETER_STATUS">
									<label class="control-label" for="fileInput">Status</label>
									<div class="controls">
									  <select class="input-xlarge" name="N_CHILD_PARAMETER" id="N_CHILD_PARAMETER">
									  <option value="">Pilih Status</option>
									  <!--
										<option value="13">Semua</option>
										<option value="14">Gagal Debet</option>
										<option value="15">Terkirim</option>
										<option value="16">Gagal Kirim</option>
										<option value="17">Proses</option>
									  -->
									  </select>
									</div>
								</div>
								
								<!-- Tambahan parameter untuk pencarian Laporan Reversal 2015-07-09-->
								<div class="control-group" id="show_PARAMETER_Reversal">
									<label class="control-label" for="fileInput">Status Reversal</label>
									<div class="controls">
									  <select class="input-xlarge" name="N_PARAM_REVERSAL" id="N_PARAM_REVERSAL">
										<option value="1016">Semua</option>
										<option value="1017">Gagal Reversal</option>
										<option value="1018">Sukses</option>									  
									  </select>
									</div>
								</div>
								<!-- End Tambahan parameter untuk pencarian Laporan Reversal -->
								
								<div class="form-actions">
									<button type="submit" class="btn btn-primary">Cari</button>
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
			
			/*$('#form_daftar_pemeliharaan').validate({
				rules: {
					N_ID_PARAMETER: {           
						required: true
					},
					TANGGAL_AWAL: {           
						required: true
					},
					TANGGAL_AKHIR: {           
						required: true
					}					
				},
				messages: {               
					N_ID_PARAMETER: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					TANGGAL_AWAL: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					TANGGAL_AKHIR: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },		  
				}
			});*/
		});
		
		$("#TANGGAL_AWAL").datepicker({
				minDate: '-1m',
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				  $("#TANGGAL_AKHIR").datepicker("option","minDate", selected)
				}
			});
			$("#TANGGAL_AKHIR").datepicker({ 
				changeMonth:true,
				changeYear:true,
				dateFormat:'dd-mm-yy',
				onSelect: function(selected) {
				   $("#TANGGAL_AWAL").datepicker("option","maxDate", selected)
				}
			});  
	$("#show_PARAMETER_STATUS").hide();
	$("#show_PARAMETER_Reversal").hide();
	
	// Validasi ini untuk pencarian selain Data Nasabah
	function validasi_form1(){
		$('#form_daftar_pemeliharaan').validate({
				rules: {
					N_ID_PARAMETER: {           
						required: true
					},
					TANGGAL_AWAL: {           
						required: true
					},
					TANGGAL_AKHIR: {           
						required: true
					},
					KODE_CABANG: {           
						number: true
					},
					NO_REKENING: {
						number: true,
						maxlength:10,
						minlength:10
					}
				},
				messages: {               
					N_ID_PARAMETER: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					TANGGAL_AWAL: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					TANGGAL_AKHIR: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					KODE_CABANG: {
						  number:"<font color=red>Hanya boleh Angka</font>"             
						  },
					NO_REKENING: {
						  number:"<font color=red>Hanya boleh Angka</font>",
						  maxlength:"<font color=red>Nomor Rekening Maximal 10 Angka</font>",                  
						  minlength:"<font color=red>Nomor Rekening Minimal 10 Angka</font>"            
						  }
				}
			});
	}
	
	// Validasi ini untuk pencarian Data Nasabah
	function validasi_form2(){
		$('#form_daftar_pemeliharaan').validate({
				rules: {
					N_ID_PARAMETER: {           
						required: true
					},
					KODE_CABANG: {           
						number: true
					},
					NO_REKENING: {
						number: true,
						maxlength:10,
						minlength:10
					}			
				},
				messages: {               
					N_ID_PARAMETER: {
						  required:"<font color=red>Tidak Boleh Kosong</font>"             
						  },
					KODE_CABANG: {
						  number:"<font color=red>Hanya boleh Angka</font>"             
						  },
					NO_REKENING: {
						  number:"<font color=red>Hanya boleh Angka</font>",
						  maxlength:"<font color=red>Nomor Rekening Maximal 10 Angka</font>",                  
						  minlength:"<font color=red>Nomor Rekening Minimal 10 Angka</font>"            
						  }	  
				}
			});
	}
	
	selected_laporan();
	
	function selected_laporan(){
	//$('#N_CHILD_PARAMETER').prop("disabled",true);
	$('#N_ID_PARAMETER').change(function(){
		var getValue = this.value;
			// // Jika yang dicari adalah Pengiriman SMS
			if(getValue == 2){
				// Panggil function validasi_form1
				validasi_form1();	
				
				$(".tanggal_pencarian").show();	
				$("#show_PARAMETER_STATUS").show();	
				$("#show_PARAMETER_Reversal").hide();				
				//refresh listbox
				$('#N_CHILD_PARAMETER').empty();
				
				var N_ID_PARAMETER = $(this).val();
				
				// alert(id);
				$.ajax({
					url : '<?php echo base_url('index.php/laporan/getDetailParamLaporan/'); ?>',
					type : 'POST',
					dataType :'json',
					data : {N_ID_PARAMETER:N_ID_PARAMETER},
					success: function(data){

					//$('<option value=0> All </option>').appendTo("#id_kota");

					$.each(data, function()
					{
						
					  $('<option value='+ this.N_ID_DETAIL +'>'+ this.S_KETERANGAN + '</option>').appendTo("#N_CHILD_PARAMETER");
					  //$('<input type="text" id="price" name="price" class="form-control" value='+ this.price +' />').appendTo("#price");
									
					})
				  }
				});
			// Jika yang dicari adalah Data Nasabah
			}else if(getValue == 1){
				// Panggil function validasi_form2
				validasi_form2();
				$(".tanggal_pencarian").hide();	
				$("#show_PARAMETER_STATUS").hide();
			}else if(getValue == 4){
				// Panggil function validasi_form2
				validasi_form2();
				$(".tanggal_pencarian").hide();	
				$("#show_PARAMETER_STATUS").hide();
			}else if(getValue == 5){
				// Panggil function validasi_form1
				validasi_form1();
				$(".tanggal_pencarian").show();
				$("#show_PARAMETER_STATUS").hide();		
				$("#show_PARAMETER_Reversal").show();
			}else{
				// Panggil function validasi_form1
				validasi_form1();	
				$("#show_PARAMETER_STATUS").hide();
				$(".tanggal_pencarian").show();				
			}
        });
	}
	</script>
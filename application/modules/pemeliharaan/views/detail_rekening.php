<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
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
					<a href="">Pemeliharaan</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Data Pemeliharaan</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>

	<form method="post" action="<?php echo site_url('pemeliharaan/save_ubah_sms_notifikasi'); ?>" class="form-horizontal" id="perubahan_sms">
		
		
			<div class="row-fluid">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>No. Rekening 
						<?php 
						$defogS_NOREK = $this->enc->defog($S_NOREK);
						echo $defogS_NOREK; 
						?>
						</h2>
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
						    <input type="hidden" class="span6" name="S_NOREK" value="<?php echo $S_NOREK; ?>" />
							<div class="control-group">
							  <label class="control-label" for="typeahead">No. HP</label>
							  <div class="controls">
							  <?php 
								$no = 1;
								foreach($mdetail_rekening as $row1): 
								$S_NOREK = $row1->S_NOREK;
								$N_NO_HP = $row1->N_NO_HP;
								
								$N_ID_NASABAH_SMS = $row1->N_ID_NASABAH_SMS;
								$N_JENISTRANSAKSI = $row1->N_JENISTRANSAKSI;
								$ID_NOMINALTRANSAKSI = $row1->ID_NOMINALTRANSAKSI;
								$decodeS_NOREK = $this->enc->fogit($S_NOREK);
								$decodeN_NO_HP = $this->enc->fogit($N_NO_HP);
								$decodeN_ID_NASABAH_SMS = $this->enc->fogit($N_ID_NASABAH_SMS);
								$S_NOREK2 = $this->enc->fogit($S_NOREK);
							  ?>
								<input type="text" class="span3" name="N_NO_HP[]" value="<?php echo $row1->N_NO_HP; ?>" />
								<input type="hidden" class="span3" name="N_ID_NASABAH_SMS[]" value="<?php echo $row1->N_ID_NASABAH_SMS; ?>" />
								<p class="help-block"></p>
								
							  <?php endforeach; ?>
								
							  </div>
							</div>
						   
							<div class="control-group">
								<label class="control-label" for="fileInput">Pilihan Transaksi</label>
								<div class="controls">
								  <select data-rel="chosen" name="N_JENISTRANSAKSI">
								  <?php foreach ($mgetPilihanTransaksi as $row1): 
								  $N_JENISTRANSAKSI = $row1->N_JENISTRANSAKSI;
								  ?>
									<!--<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>" selected="selected"><?php echo $row1->S_KETERANGAN; ?></option>-->
									<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>" <?php if ($row1->N_JENISTRANSAKSI == $N_JENISTRANSAKSI) echo "selected=selected"; ?> /><?php echo $row1->S_KETERANGAN; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							
							<div class="control-group">
								<label class="control-label" for="fileInput">Pilihan Nominal Notifikasi (Rp)</label>
								<div class="controls">
								  <select data-rel="chosen" name="ID_NOMINALTRANSAKSI">
								  <?php foreach($mGetNominalTransaksi as $row2): 
								  $ID_NOMINALTRANSAKSI = $row2->ID_NOMINALTRANSAKSI;
								  ?>
									<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" <?php if ($row2->ID_NOMINALTRANSAKSI == $ID_NOMINALTRANSAKSI) echo "selected=selected"; ?> class="price"/><?php echo $row2->S_ALIAS; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							  
							  <div class="control-group hidden-phone">
								  <label class="control-label" for="textarea2"></label>
								  <div class="controls">
									<a href="#"><span class="label label-success" id="show_valid_provider">Show Valid Prefix</span></a>
									<a href="#"><span class="label label-setting" id="hide_valid_provider">Hide Valid Prefix</span></a>
								  </div>
								</div>
							  
							<div class="form-actions">
							  <button type="submit" class="btn btn-primary">Update</button> 
							  <a href="<?php echo site_url('pemeliharaan/data_pemeliharaan'); ?>" class="btn btn-danger">Cancel</a>
							</div>
						  </fieldset>
						

					</div>
				</div><!--/span-->
				<!-- tambahan untuk daftar nomor provider -->
										<div class="row-fluid sortable" id="valid_provider">		
												<div class="box span12">
													<div class="box-header" data-original-title>
														<h2><i class="halflings-icon user"></i><span class="break"></span>Daftar Valid Prefix Provider</h2>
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
																  <th>Nama Operator</th>
																  <th>Kode Prefix</th>
																  <th>Keterangan</th>
															  </tr>
														  </thead>   
														  <tbody>
														  <?php 
														  $no=1;
														  foreach($getProvider as $rowGetProvider): ?>
															<tr>
																<td><?php echo $no++; ?></td>
																<td><?php echo $rowGetProvider->S_NAMA_OPERATOR; ?></td>
																<td><?php echo $rowGetProvider->S_KODE_PREFIX; ?></td>
																<td><?php echo $rowGetProvider->S_KETERANGAN; ?></td>
															</tr>
														  <?php endforeach; ?>
														  </tbody>
													  </table>            
													</div>
												</div><!--/span-->
											
											</div><!--/row-->
										<!-- tambahan untuk daftar nomor provider -->
			</div><!--/row-->
		</form>   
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
		
		<!--
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.price_format.2.0.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.price_format.2.0.js"></script>
		
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.maskMoney.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.maskMoney.js"></script>
		-->
		
		
		
		<script>	
		
		$("#valid_provider").hide();
		
		$("#show_valid_provider").click(function(){
			$("#valid_provider").show();
		});
		
		$("#hide_valid_provider").click(function(){
			$("#valid_provider").hide();
		});
		
		var url3 = "index.php/pemeliharaan/validasiNomorTelephone2";
		var url = "validasiNomorTelephone";
		var url2 = url.substring(0,-10);
		/*
		$("#perubahan_sms").validate({
            rules: {
                "N_NO_HP[]": {
                    //required: true,
                    number: true,
					//minlength: 10,
					remote: {
                        url: url2,
                        type: "post"
                     }
                }
            },
            messages: {
                "N_NO_HP[]": {
                    //required: "Isikan nomor telephone",
                    number: "<font color='red'>Hanya boleh angka</font>",
                    //minlength: "<font color='red'>Minimal 10 angka</font>",
                    remote: "<font color='red'>Kode Prefix ada yang tidak valid</font>"
                }
            },
			errorElement:'div',
			errorLabelContainer:'.errorTxt'
        });
		*/
		$('.price').number( true, 0 ,',','.');
		//$('.price').number( true, 0 );
		/*
		$('.rupiah').priceFormat({
			thousandsSeparator:'.'
		});*/
		
		/*$(document).ready(function(){
			$('.rupiah').maskMoney({
				prefix: 'Rp ',
				//centsSeparator: ',',
				//clearPrefix:true,
				thousandsSeparator: '.'
			});
		});*/
		</script>	
		
		
	<!-- end: JavaScript-->
	
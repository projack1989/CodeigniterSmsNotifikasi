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
					<a href="<?php echo site_url('acl/acl_dacon'); ?>">Setting</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Permission</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
	<!--
	<div class="box-content alerts">
						<div class="alert alert-error">
							<button type="button" class="close" data-dismiss="alert">×</button>
							<strong>Oh snap!</strong> Change a few things up and try submitting again.
						</div>
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">×</button>
							<strong>Well done!</strong> You successfully read this important alert message.
						</div>
						<div class="alert alert-info">
							<button type="button" class="close" data-dismiss="alert">×</button>
							<strong>Heads up!</strong> This alert needs your attention, but it's not super important.
						</div>
						<div class="alert alert-block ">
							<button type="button" class="close" data-dismiss="alert">×</button>
							<h4 class="alert-heading">Warning!</h4>
							<p>Best check yo self, you're not looking too good. Nulla vitae elit libero, a pharetra augue. Praesent commodo cursus magna, vel scelerisque nisl consectetur et.</p>
						</div>
					</div>
		-->
			<div class="row-fluid sortable">		
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Setting Hak Akses <i class="icon-angle-right"></i> <?php echo $Group_NAME; ?></h2>
						<!--
						<div class="box-icon">
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						</div>
						-->
					</div>
					<div class="box-content">
						<table class="table table-striped table-bordered bootstrap-datatable">
						  <thead>
							  <tr>
								  <th>Menu Utama</th>
								  <th>Sub Menu</th>
								  <th>Status</th>
								  <th>Proses</th>
							  </tr>
						  </thead>   
						  <tbody>
						  <?php 
							$no = 1;
							foreach($getAllMenu as $data): 
							$ID_MENU = $data->ID_MENU; 
							//$GROUP_NAME = $this->session->userdata('GROUP_NAME');
						?>
							<tr>
								<td><?php echo $data->NAMA_MENU; ?></td>
								<td class="center"></td>
								<td>
								<?php $dataHeader = mgetStatusTmMenu($ID_MENU,$Group_NAME); ?>
								<?php foreach($dataHeader->result() as $rowHeader): ?>
								<?php 
									$jumlah = $rowHeader->jumlah; 
									if($jumlah > 0 ){
										echo "<span class='label label-success'>[Show]</span>";
									}else{
										echo"<span class='label label-important'>[Hide]</span>";
									}
								?>	
								<?php endforeach; ?>
								</td>
								<td>
												<center>
												<!--
												<input type="hidden" name="ID_MENU[]" value="<?php echo $data->ID_MENU; ?>">
												<select class="span6 m-wrap" name="remarks_parent[]">
	
													<option value="1">Tampil</option>
													<option value="0">Sembunyi</option>
												</select>-->
												<form method="post" action="<?php echo site_url('acl/simpan_setting_acl') ?>" id="validate_input_sima" class="form-horizontal">
												<input name="ID_MENU" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $data->ID_MENU; ?>">
												<input name="Group_NAME" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $Group_NAME; ?>">
												<button name="setViewHeader" class="btn btn-primary setAcl" value="1"><i class="icon-eye-open"></i> View</button>
												<button name="setHideHeader" class="btn btn-danger setAcl" value="0"><i class="icon-eye-open"></i> Hide</button>
												<img id="loader2" src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/images/loaders/loader3.gif" style="display:none" />
												</form>
												<!--<input name="remarks_parent[<?php echo $no++; ?>]" class="uniform_on" type="radio" id="optionsCheckbox" value="1"> Show  <input name="remarks_parent[<?php echo $no++; ?>]" class="uniform_on" type="radio" id="optionsCheckbox" value="0"> Hide-->
												</center>
								</td>  
							</tr>
							<?php $em = mgetSubMenu($ID_MENU); ?>
										<?php foreach($em->result() as $e): ?>
										<?php 
											$ID_MENU_CHILD = $e->ID_MENU_CHILD; 
											$URL_MENU = $e->URL_MENU; 
										?>
											<tr>
												<td></td>
												<td><?php echo $e->NAMA_MENU; ?></td>
												<td>
												<?php $dataDetail = mgetStatusTmAcl($ID_MENU_CHILD,$Group_NAME); ?>
												<?php foreach($dataDetail->result() as $rowDetail): ?>
												<?php 
													$jumlahDetail = $rowDetail->jumlah; 
													if($jumlahDetail > 0 ){
														echo "<span class='label label-warning'>[Show]</span>";
													}else{
														echo"<span class='label label-info'>[Hide]</span>";
													}
												?>	
												<?php endforeach; ?>
												</td>
												<td>
												<center>
												<form method="post" action="<?php echo site_url('acl/simpan_setting_acl_sub_menu') ?>" id="validate_input_sima" class="form-horizontal">
												<input name="ID_MENU_CHILD" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $e->ID_MENU_CHILD; ?>">
												<input name="ID_MENU" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $e->ID_MENU; ?>">
												<input name="Group_NAME" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $Group_NAME; ?>">
												<button name="setViewHeader" class="btn btn-success setAcl" value="1"><i class="icon-eye-open"></i> View</button>
												<button name="setHideHeader" class="btn btn-warning setAcl" value="0"><i class="icon-eye-open"></i> Hide</button>
												<img id="loader2" src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/images/loaders/loader3.gif" style="display:none" />
												</form>
												<!--
												<center>
												<select class="span6 m-wrap" name="remarks_child_menu[]">
													
													<option value="1">Tampil</option>
													<option value="0">Sembunyi</option>
												</select>
												-->
												<!--<input name="remarks_child_menu[]" class="uniform_on" type="checkbox" id="optionsCheckbox" value="1">-->
												</center>
												</td>  
												
											</tr>
							<?php endforeach; ?>
							<?php endforeach; ?>
						  </tbody>
					  </table>            
					</div>
				</div><!--/span-->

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
	<!-- end: JavaScript-->
	
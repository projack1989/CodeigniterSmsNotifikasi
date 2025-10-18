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
					<a href="">Pemeliharaan</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Daftar Pemeliharaan</a></li>
	</ul>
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
						<form method="post" action="<?php echo site_url('pemeliharaan/hasil_pencarian'); ?>" class="form-horizontal">
						<?php foreach($getDetail as $data): ?>
						  <fieldset>
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nomor Rekening</label>
							  <div class="controls">
								<input type="text" class="span6" name="ACCTNO" value="<?php echo $data->acctno; ?>"/> <button type="submit" name="proses" value="cek" class="btn btn-primary">Cek</button>
							  </div>
							</div>
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nama Nasabah</label>
							  <div class="controls">
								<input type="text" class="span6" name="nama" value="<?php echo $data->nama; ?>" readonly/>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="date01">Tanggal Lahir</label>
							  <div class="controls">
								<input type="text" class="span6" name="TanggalLahir" value="<?php echo $data->TanggalLahir; ?>" readonly/>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="date01">Nama Ibu Kandung</label>
							  <div class="controls">
								<input type="text" class="span6" name="ibu_kandung" value="<?php echo $data->ibu_kandung; ?>" readonly/>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="fileInput">Alamat Rumah</label>
							  <div class="controls">
								<input type="text" class="span6" name="alamat" value="<?php echo $data->alamat; ?>" readonly/>
							  </div>
							</div>
							
							<!--
							<div class="control-group">
							  <div class="controls">
								<b><font color="black" />Data Layanan SMS Notifikasi</font></b></black>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nomor Telepon</label>
							  <div class="controls">
								<input type="text" class="span6" name=""/>
							  </div>
							</div>
							
							<div class="control-group">
								<label class="control-label" for="selectError">Pilihan Transaksi</label>
								<div class="controls">
								  <select data-rel="chosen">
								  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
									<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							
							<div class="control-group">
								<label class="control-label" for="selectError">Pilihan Nominal Notifikasi</label>
								<div class="controls">
								  <select data-rel="chosen">
								  <?php foreach($mGetNominalTransaksi as $row2): ?>
									<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>"> Rp<?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
								  <?php endforeach; ?>
								  </select>
								</div>
							  </div>
							-->
							
							<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Notifikasi Terdaftar</h2>
									<!--<div class="box-icon">
										<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
										<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
										<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
									</div>-->
								</div>
								<div class="box-content">
									<table class="table table-striped">
										  <thead>
											  <tr>
												  <th>No</th>
												  <th>No HP</th>
												  <th>Pilihan Transaksi</th>
												  <th>Pilihan Nominal Notifikasi</th>                                          
												                                         
											  </tr>
										  </thead>   
										  <tbody>
										  <?php 
											$no = 1;
											foreach($getSudahDidaftarkan as $row4): 
											//$N_NO_HP = array();
											$N_NO_HP = $row4->N_NO_HP;
											$S_NOREK = $row4->S_NOREK;
											//$row3->acctno;
										  ?>
											<tr>
												<td><?php echo $no++; ?></td>
												<td class="center">
													<?php echo $row4->N_NO_HP; ?>
												</td>
												<td class="center">
													<?php echo $row4->N_JENISTRANSAKSI; ?>
												</td>
												<td class="center">
													<?php echo $row4->N_NOMINALTRANSAKSI; ?>
												</td>                                       
												
											</tr>
											<?php endforeach; ?>
										  </tbody>
									 </table>  
								</div>
								<?php 
								//print_r($getHpTerdaftar);die;
								$tampil = mgetHpTerdaftar($getHpTerdaftar,$S_NOREK); 
								//print_r($tampil);die;
								//$tampil = mgetHpTerdaftar($data); 
								?>
								
								
							<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Belum Terdaftar</h2>
									<!--<div class="box-icon">
										<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
										<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
										<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
									</div>-->
								</div>
								<div class="box-content">
									<table class="table table-striped">
										  <thead>
											  <tr>
												  <th>No</th>
												  <th>No HP</th>
												  <th>Pilihan Transaksi</th>
												  <th>Pilihan Nominal Notifikasi</th>                                          
												  <th><center>Register (Ya)</center></th>                                          
											  </tr>
										  </thead>   
										  <tbody>
										  <?php 
										  $no = 1;
										  foreach($tampil->result() as $e): 
										  ?>
										  <input type="text" class="span6" name="acctno" value="<?php echo $e->acctno; ?>" readonly/>
											<tr>
												<td><?php echo $no++; ?></td>
												<td class="center">
													<?php //echo $row3->no_hp; ?>
													<input type="text" class="span6" name="N_NO_HP[]" value="<?php echo $e->no_hp; ?>" readonly/>
												</td>
												<td class="center">
													<select data-rel="chosen" name="N_JENISTRANSAKSI[]">
														  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
															<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
														  <?php endforeach; ?>
		   										    </select>
												</td>
												<td class="center">
													 <select data-rel="chosen" name="ID_NOMINALTRANSAKSI[]">
														  <?php foreach($mGetNominalTransaksi as $row2): ?>
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>"> Rp<?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												</td>                                       
												<td class="center">
													<center><span class="checked"><input type="checkbox" name="N_DAFTAR[]" value="1"></span></center>
												</td>
											</tr>
											<?php endforeach; ?>
											
										  </tbody>
									 </table>  
								</div>
							
							
							
							<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Notifikasi</h2>
									<!--<div class="box-icon">
										<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
										<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
										<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
									</div>-->
								</div>
								<div class="box-content">
									<table class="table table-striped">
										  <thead>
											  <tr>
												  <th>No</th>
												  <th>No HP</th>
												  <th>Pilihan Transaksi</th>
												  <th>Pilihan Nominal Notifikasi</th>                                          
												  <th><center>Register (Ya)</center></th>                                          
											  </tr>
										  </thead>   
										  <tbody>
										  <?php 
											$no = 1;
											foreach($getDetailAll as $row3): 
											$no_hp = $row3->no_hp;
										  ?>
										  <input type="hidden" class="span6" name="S_NOREK" value="<?php echo $row3->acctno; ?>" readonly/>
											<tr>
												<td><?php echo $no++; ?></td>
												<td class="center">
													<?php //echo $row3->no_hp; ?>
													<input type="text" class="span6" name="N_NO_HP[]" value="<?php echo $row3->no_hp; ?>" readonly/>
												</td>
												<td class="center">
													<select data-rel="chosen" name="N_JENISTRANSAKSI[]">
														  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
															<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
														  <?php endforeach; ?>
		   										    </select>
												</td>
												<td class="center">
													 <select data-rel="chosen" name="ID_NOMINALTRANSAKSI[]">
														  <?php foreach($mGetNominalTransaksi as $row2): ?>
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>"> Rp<?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												</td>                                       
												<td class="center">
													<center><span class="checked"><input type="checkbox" name="N_DAFTAR[]" value="1"></span></center>
												</td>
											</tr>
											<?php endforeach; ?>
											
										  </tbody>
									 </table>  
								</div>
							
							
							<div class="form-actions">
							  <button type="submit" name="proses" value="daftar" class="btn btn-primary">Daftar</button>
							  <a href="<?php echo site_url('pemeliharaan/daftar_pemeliharaan'); ?>" class="btn btn-danger">Cancel</a>
							  
							</div>
						  </fieldset>
						</form>
					 <?php endforeach; ?>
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
	
		<!--<script src='<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.dataTables.min.js'></script>-->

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
	
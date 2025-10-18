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
						<?php 
						foreach($getDetail as $data): 
						$S_NOREK = $data->acctno;
						$decodeS_NOREK = $this->enc->fogit($S_NOREK);
						
						?>
						  <fieldset>
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nomor Rekening</label>
							  <div class="controls">
								<input type="hidden" class="span6" name="NamaCabang" value="<?php echo $data->NamaCabang; ?>"/>
								<input type="hidden" class="span6" name="S_BRANCH" value="<?php echo $data->BRANCH; ?>"/>
								<input type="hidden" class="span6" name="decodeS_NOREK" value="<?php echo $decodeS_NOREK; ?>"/>
								
								<input type="text" class="span6" name="ACCTNO" value="<?php echo $data->acctno; ?>" id="ACCTNO"/> <button type="submit" name="proses" value="cek" class="btn btn-primary">Cek</button>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nama Nasabah</label>
							  <div class="controls">
								<input type="text" class="span6" name="NAMA_NASABAH" value="<?php echo $data->nama; ?>" readonly/>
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
							
							<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Notifikasi Terdaftar</h2>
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
													<?php echo $row4->S_KETERANGAN; ?>
												</td>
												<td class="center price">
													<?php echo $row4->N_NOMINALTRANSAKSI; ?>
												</td>                                       
												
											</tr>
											<?php endforeach; ?>
										  </tbody>
									 </table>  
								</div>
								<?php
								// Bro, ini catatan untuk baris 131 s/d 247, baca baik2 logicnya yaz_addinfo
								// jadi pada halaman ini isinya menampilkan hasil pencarian berdasarkan No Rekening, data2 yang ditampilkan ada di atas
								// Kemudian baris dibawah ini adalah Data Layanan SMS Notifikasi Terdaftar dan Data Layanan SMS Belum Terdaftar
								// di bawah ada if dan else nih, gunanya supaya mencegah Error jika belum ada No Hp yang didaftarkan, pertanyaannya mungkin kok bisa error klo belum ada yang didaftarkan ?
								// Masalahnya Ane pake Helpernya CI nih, jadi ketika Load halaman ini otomatis variabel $getHpTerdaftar,$S_NOREK akan langsung terkirim
								// ke Helper dinamis_menu_helper function mgetHpTerdaftar. Kenapa pake Helper ? Soalnya beda Database Bro, untuk cek detail data Nasabah ke DWH BACKUP PRODUCTION
								// sedangkan data No yang sudah didaftarkan untuk SMS Notifikasi ada di DB_SMS_NOTIFIKASI, kan agak ribet tuh karena berhubungan dengan 2 Database yabg beda, makanya biar gampang gw pake Helper
								// kemudian baris 140 adalah kondisi jika sudah ada No Hp yang didaftarkan untuk SMS Notifikasi, kemudian pada baris 194 adalah kondisi jika belum ada No Hp yang didaftarkan
								if($getHpTerdaftar AND $S_NOREK != NULL){
									$tampil = mgetHpTerdaftar($getHpTerdaftar,$S_NOREK);
								?>
								<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Belum Terdaftar</h2>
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
										  $MILISECOND = round(microtime(true) * 1000);
										  $his = gmdate("His", time()+60*60*7);
										  $ymd = date('Ymd');
										  $USERKEY = date("Ymd").$his.$MILISECOND;
										  foreach($tampil->result() as $e): 
										  ?>
										  <input type="hidden" class="span6" name="S_NOREK" value="<?php echo $e->acctno; ?>" readonly/>
										  <input type="hidden" class="span6" name="USERKEY" value="<?php echo $USERKEY.$no; ?>" readonly/>
											<tr>
												<td><?php echo $no++; ?></td>
												<td class="center">
													<?php //echo $row3->no_hp; ?>
													<input type="text" class="span9" name="N_NO_HP[]" value="<?php echo $e->no_hp; ?>" />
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
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>"> >= Rp <?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												</td>                                       
												<td class="center">
													<center>
													<select name="N_DAFTAR[]" class="N_DAFTAR">
														
														<option value="1">Ya</option>
														<option value="12">Tidak</option>
													</select>
													<!--<span class="checked"><input type="checkbox" name="N_DAFTAR[]" value="1"></span>-->
													</center>
												</td>
											</tr>
											<?php endforeach; ?>
											
										  </tbody>
									 </table>  
								</div>						
								<?php
								// kondisi ini jika belum ada No Hp yang didaftarkan pada tabel TM_NASABAH_SMS DBnya DB_SMS_NOTIFIKASI
								// akan menampilkan Tabel untuk mendaftarkan No Hp berdasarkan No Rekening
								}else{
								?>
								<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								<div class="box-header">
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Form Pendaftaran Layanan SMS Notifikasi</h2>
								</div>
								<div class="box-content">
									
									<?php 
										$no = 1;
										foreach($getDetailAll as $row3): 
										
										$no_hp = $row3->no_hp;
										$his = gmdate("His", time()+60*60*7);
										$MILISECOND = round(microtime(true) * 1000);
										$USERKEY = date("Ymd").$his.$MILISECOND;
									  ?>
									
									<div class="control-group">
									  <input type="hidden" class="span6" name="S_NOREK[]" value="<?php echo $row3->acctno; ?>" readonly/>
									  <input type="hidden" class="span6" name="jumlahNoHP" value="<?php echo $jumlahNoHP; ?>" readonly/>
									  <label class="control-label" for="fileInput">No Telepon <?php //echo $no++; ?></label>
									  
									  <!--
									  <div class="controls">
										 <input type="text" class="span3" name="N_NO_HP[]" value="<?php echo $row3->no_hp; ?>" >
										 <input type="hidden" class="span9" name="USERKEY[]" value="<?php echo $USERKEY.$no; ?>"/>
									  </div>
									  -->
									  <div class="controls">
										 <?php 
											if($jumlahNoHP == '1'){
										 ?>
												<input type="text" class="span3" name="N_NO_HP" value="<?php echo $row3->no_hp; ?>" >
												<br><input type="text" class="span3" name="N_NO_HP_TAMBAHAN">
												<input type="hidden" class="span9" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
												<input type="hidden" class="span9" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
										 <?php
											}else{
										 ?>
												<input type="text" class="span3" name="N_NO_HP" value="<?php echo $row3->no_hp; ?>" >
												<input type="hidden" class="span9" name="N_NO_HP_TAMBAHAN" value="<?php echo $USERKEY.$no; ?>"/>
												<input type="hidden" class="span9" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
										 <?php } ?>
									  </div>
									  
									</div>
									<?php endforeach; ?>
									<div class="control-group">
									  <label class="control-label" for="fileInput">Pilihan Transaksi</label>
									  <div class="controls">
										<select name="N_JENISTRANSAKSI">
											  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
												<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
											  <?php endforeach; ?>
										</select>
									  </div>
									</div>
									
									<div class="control-group">
									  <label class="control-label" for="fileInput">Nominal Notifikasi</label>
									  <div class="controls">
										<select name="ID_NOMINALTRANSAKSI">
										  <?php foreach($mGetNominalTransaksi as $row2): ?>
											<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" class="price"/><?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
										  <?php endforeach; ?>
										</select>
									  </div>
									</div>
									
									<div class="control-group">
									  <label class="control-label" for="fileInput">Register (Ya)</label>
									  <div class="controls">
										 <select name="N_DAFTAR" class="N_DAFTAR">
											<option value="1">Ya</option>
											<option value="12">Tidak</option>
										</select>
									  </div>
									</div>
									
									
									<!--
									<table class="table table-striped">
										  <thead>
											  <tr>
												  <th>No</th>
												  <th>No HP</th>
												  <th>Pilihan Transaksi</th>
												  <th>Pilihan Nominal Notifikasi / >=</th>                                          
												  <th><center>Register (Ya)</center></th>                                          
											  </tr>
										  </thead>   
										  <tbody>
										  <?php 
											$no = 1;
											foreach($getDetailAll as $row3): 
											$no_hp = $row3->no_hp;
											$his = gmdate("His", time()+60*60*7);
											$MILISECOND = round(microtime(true) * 1000);
											$USERKEY = date("Ymd").$his.$MILISECOND;
										  ?>
										  
										  <input type="hidden" class="span6" name="S_NOREK[]" value="<?php echo $row3->acctno; ?>" readonly/>
											<tr>
												<td><?php echo $no++; ?></td>
												<td class="center">
													<?php //echo $row3->no_hp; ?>
													<input type="text" class="span9" name="N_NO_HP[]" value="<?php echo $row3->no_hp; ?>" >
													<input type="hidden" class="span6" name="USERKEY[]" value="<?php echo $USERKEY.$no; ?>"/>
												</td>
												<td class="center">
													<select name="N_JENISTRANSAKSI[]">
														  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
															<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
														  <?php endforeach; ?>
		   										    </select>
												</td>
												<td class="center">
													 <select name="ID_NOMINALTRANSAKSI[]">
														  <?php foreach($mGetNominalTransaksi as $row2): ?>
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" class="price"/><?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												</td>                                       
												<td class="center">
													<center>
														<select name="N_DAFTAR[]" class="N_DAFTAR">
															
															<option value="1">Ya</option>
															<option value="12">Tidak</option>
														</select>
														
													</center>
												</td>
											</tr>
											<?php endforeach; ?>
											
										  </tbody>
									 </table>  
									 -->
								</div>	
								<?php 
								}
								?>	
							
							<div class="form-actions">
							  <button type="submit" name="proses" value="daftar" class="btn btn-primary">Daftar</button>
							  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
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
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.number.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/another-js/jquery.number.min.js"></script>
		<script>	
		$('.price').number( true, 2 );
		</script>	
		
		
	<!-- end: JavaScript-->
	
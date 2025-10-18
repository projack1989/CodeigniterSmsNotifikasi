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
						<form method="post" action="<?php echo site_url('pemeliharaan/hasil_pencarian'); ?>" class="form-horizontal" id="pendaftaran_sms">
						<?php 
						foreach($getDetail as $data): 
						//print_r($getDetail);
						$S_NOREK = $data->acctno;
						$newS_NOREK = substr($S_NOREK,5,15);
						$TanggalLahir = $data->TanggalLahir;
						$substr1 = substr($TanggalLahir,0,4);
						$CFBIR6 = $data->CFBIR6;
						$strlen1 = strlen($CFBIR6);
						
						if($strlen1 == 5){
							$newCFBIR6 = '0'.$CFBIR6;
						}else{
							$newCFBIR6 = $CFBIR6;
						}
						$substr2 = substr($newCFBIR6,0,2);
						$substr3 = substr($newCFBIR6,2,-2);
						//print_r($substr2);echo"<br>";
						//print_r($substr3);echo"<br>";
						//print_r($CFBIR6);echo"<br>";
						//print_r($substr1);
						$newTanggalLahir = $substr2.'-'.$substr3.'-'.$substr1;
						$decodeS_NOREK = $this->enc->fogit($S_NOREK);
						
						?>
						  <fieldset>
							<div class="control-group">
							  <label class="control-label" for="fileInput">Nomor Rekening</label>
							  <div class="controls">
								<input type="hidden" class="span6" name="NamaCabang" value="<?php echo $data->NamaCabang; ?>"/>
								<input type="hidden" class="span6" name="S_BRANCH" value="<?php echo $data->BRANCH; ?>"/>
								<input type="hidden" class="span6" name="decodeS_NOREK" value="<?php echo $decodeS_NOREK; ?>"/>
								
								<input type="text" class="span6" name="ACCTNO" value="<?php echo $newS_NOREK; ?>" id="ACCTNO"/> <button type="submit" name="proses" value="cek" class="btn btn-primary">Cek</button>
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
								<input type="text" class="span6" name="TanggalLahir" value="<?php echo $newTanggalLahir; ?>" readonly/>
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
								<!-- <div class="box-header">
									Bagian ini akan tampil jika layanan sms notifikasi sudah 2 nomor yang didaftarkan  
									<h2><i class="halflings-icon align-justify"></i><span class="break"></span>Data Layanan SMS Belum Terdaftars</h2>
									
								</div>-->
								

								<!-- Perbaikan 1 -->
								<div class="row-fluid sortable">
									<div class="box span12">
										<div class="box-header" data-original-title>
											<h2><i class="halflings-icon edit"></i><span class="break"></span>Daftarkan Layanan SMS Notifikasi Disini 1</h2>
										</div>
										<div class="box-content">
										
											
												<div class="control-group">
												  <label class="control-label" for="typeahead">No. HP </label>
												  <div class="controls">
														<?php 
															$no = 1;
															foreach($getDetailAll as $row3): 
															$no_hp = $row3->no_hp;
															$his = gmdate("His", time()+60*60*7);
															$MILISECOND = round(microtime(true) * 1000);
															$USERKEY = date("Ymd").$his.$MILISECOND;
															//print_r($jumlahNoHP);
															// untuk cek jumlah nomor HP yang terdaftar pada rekening nasabah, jika hanya 1 nomor HP sediakan 1 form untuk tambah
															// nomor HP lewat website
															if($jumlahNoHP == 1){
														?>
														
														<input type="number" class="span5" name="N_NO_HP[]" value="<?php echo str_replace(" ","",$row3->no_hp); ?>" placeholder="Daftarkan No Hp ke 1" required/>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
														<!--<p class="help-block"><input type="text" class="span5" name="N_NO_HP[]"  placeholder="Daftarkan No Hp ke 2"/></p>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>-->
														<?php
														}else{
														?>
														<p class="help-block"><input type="number" class="span5" name="N_NO_HP[]" value="<?php echo str_replace(" ","",$row3->no_hp); ?>" required></p>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
														<?php 
														}
														endforeach; ?>
														<div class="errorTxt"></div>
												  </div>
												</div>
												<div class="control-group">
												  <label class="control-label" for="date01">Pilihan Transaksi1</label>
												  <div class="controls">
													
													
													<select name="N_JENISTRANSAKSI">
														  <?php 
															foreach ($getTransaksiTerdaftar as $rowTransaksi): 
														  ?>
															<option value="<?php echo $rowTransaksi->N_JENISTRANSAKSI; ?>">
																<?php echo $rowTransaksi->S_KETERANGAN; ?>
															</option>
														  <?php endforeach; ?>
		   										    </select>
													
												  </div>
												</div>

												<div class="control-group">
												  <label class="control-label" for="fileInput">Pilihan Nominal Notifikasi</label>
												  <div class="controls">
													<select name="ID_NOMINALTRANSAKSI">
														  <?php foreach($getTransaksiTerdaftar as $row2): ?>
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" class="price"/><?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												  </div>
												</div>          
												<div class="control-group hidden-phone">
												  <label class="control-label" for="textarea2">Register (Ya)</label>
												  <div class="controls">
													<select name="N_DAFTAR" class="N_DAFTAR">
														<option value="1">Ya</option>
														<!--<option value="12">Tidak</option>-->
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
										
										</div>
									</div><!--/span-->
									
									<!-- tambahan untuk daftar nomor provider -->
										<div class="row-fluid sortable" id="valid_provider">		
												<div class="box span12">
													<div class="box-header" data-original-title>
														<h2><i class="halflings-icon user"></i><span class="break"></span>Daftar Valid Provider</h2>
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

								<!-- End Perbaikan 1 -->
								<?php
								// kondisi ini jika belum ada No Hp yang didaftarkan pada tabel TM_NASABAH_SMS DBnya DB_SMS_NOTIFIKASI
								// akan menampilkan Tabel untuk mendaftarkan No Hp berdasarkan No Rekening
								}else{
								?>
								<!-- Start Tabel untuk menampung data-data Nasabah berdasarkan Nomor Rekening -->
								
								
								<!-- Perbaikan 2 -->
								<div class="row-fluid sortable">
									<div class="box span12">
										<div class="box-header" data-original-title>
											<h2><i class="halflings-icon edit"></i><span class="break"></span>Daftarkan Layanan SMS Notifikasi Disini 2</h2>
											
										</div>
										
										<div class="box-content">
										
											
												<div class="control-group">
												  <label class="control-label" for="typeahead">No. HP</label>
												  
												  <div class="controls">
														<?php 
															$no = 1;
															foreach($getDetailAll as $row3): 
															$no_hp = $row3->no_hp;
															$his = gmdate("His", time()+60*60*7);
															$MILISECOND = round(microtime(true) * 1000);
															$USERKEY = date("Ymd").$his.$MILISECOND;
															//print_r($jumlahNoHP);die;
															if($jumlahNoHP == 1){
														?>
														<input type="number" class="span5" name="N_NO_HP[]" value="<?php echo str_replace(" ","",$row3->no_hp); ?>" placeholder="Daftarkan No Hp ke 1" required/>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
														<p class="help-block"><input type="number" class="span5" name="N_NO_HP[]"  placeholder="Daftarkan No Hp ke 2" required/></p>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
														<?php
														}else{
														?>
														<p class="help-block"><input type="number" class="span5" name="N_NO_HP[]" value="<?php echo str_replace(" ","",$row3->no_hp); ?>" required></p>
														<input type="hidden" class="span5" name="USERKEY[]" value="<?php echo $USERKEY.$no++; ?>"/>
														<?php 
														}
														endforeach; ?>
														
														<div class="errorTxt"></div>
												  </div>
												</div>
												<div class="control-group">
												  <label class="control-label" for="date01">Pilihan Transaksi</label>
												  <div class="controls">
													<select name="N_JENISTRANSAKSI">
														  <?php foreach ($mgetPilihanTransaksi as $row1): ?>
															<option value="<?php echo $row1->N_JENISTRANSAKSI; ?>"><?php echo $row1->S_KETERANGAN; ?></option>
														  <?php endforeach; ?>
		   										    </select>
												  </div>
												</div>

												<div class="control-group">
												  <label class="control-label" for="fileInput">Pilihan Nominal Notifikasi</label>
												  <div class="controls">
													<select name="ID_NOMINALTRANSAKSI">
														  <?php foreach($mGetNominalTransaksi as $row2): ?>
															<option value="<?php echo $row2->ID_NOMINALTRANSAKSI; ?>" class="price"/><?php echo $row2->N_NOMINALTRANSAKSI; ?></option>
														  <?php endforeach; ?>
													  </select>
												  </div>
												</div>          
												<div class="control-group hidden-phone">
												  <label class="control-label" for="textarea2">Register (Ya)</label>
												  <div class="controls">
													<select name="N_DAFTAR" class="N_DAFTAR">
														<option value="1">Ya</option>
														<!--<option value="12">Tidak</option>-->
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
											
										
										</div>
										
										<!-- tambahan untuk daftar nomor provider -->
										<div class="row-fluid sortable" id="valid_provider">		
												<div class="box span12">
													<div class="box-header" data-original-title>
														<h2><i class="halflings-icon user"></i><span class="break"></span>Daftar Valid Provider</h2>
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
										
									</div><!--/span-->
									
								</div><!--/row-->

								<!-- End Perbaikan 2 -->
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
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/another-js/jquery.number.min.js"></script>
		
		<script type="text/javascript" src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/jquery-validation/dist/jquery.validate.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/form-validation.js"></script>
		<script>	
		$("#valid_provider").hide();
		
		$("#show_valid_provider").click(function(){
			$("#valid_provider").show();
		});
		
		$("#hide_valid_provider").click(function(){
			$("#valid_provider").hide();
		});
		
		jQuery.validator.addMethod("noSpace", function(value, element) { 
		  return value.indexOf(" ") < 0 && value != ""; 
		});
		
		$("#pendaftaran_sms").validate({
            rules: {
                "N_NO_HP[]": {
                    //required: true,
                    //noSpace:true,
					//number: true,
					//minlength: 10,
					remote: {
                        url: "validasiNomorTelephone",
                        type: "post"
                     }
                }
            },
            messages: {
                "N_NO_HP[]": {
                    //required: "Isikan nomor telephone",
                    //noSpace: "<font color='red'>Tidak boleh ada Spasi</font>",
                    //number: "<font color='red'>Hanya boleh angka</font>",
                    //minlength: "<font color='red'>Minimal 10 angka</font>",
                    remote: "<font color='red'>Kode Prefix ada yang tidak valid</font>"
                }
            },
			errorElement:'div',
			errorLabelContainer:'.errorTxt'
        });
		
		$('.price').number( true, 2 );
		</script>	
		
		
	<!-- end: JavaScript-->
	
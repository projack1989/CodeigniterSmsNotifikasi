<div class="span12">

                         <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left"><b><font color="black">Input Fasbis</font></b></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
					<!-- BEGIN FORM-->
					
					<form method="post" action="http://localhost/TreasuryOperation/index.php/fasbis/simpan" id="validate_input_fasbis" class="form-horizontal" novalidate="novalidate">
						<fieldset>
							<div class="alert alert-error hide" style="display: none;">
								<button class="close" data-dismiss="alert"></button>
								Ada beberapa form yang wajib diperbaiki
							</div>
							<!--
							<div class="alert alert-error hide">
								<button class="close" data-dismiss="alert"></button>
								You have some form errors. Please check below.
							</div>
							<div class="alert alert-success hide">
								<button class="close" data-dismiss="alert"></button>
								Your form validation is successful!
							</div>
							-->
							
  							<div class="control-group">
  								<label class="control-label">Nomor Transaksi<span class="required">*</span></label>
  								<div class="controls">
  									<input type="text" name="NOMOR_TRANSAKSI" data-required="1" class="span6 m-wrap"><span for="NO_TRANSAKSI" class="help-inline ok valid"></span>
  								</div>
  							</div>
							<div class="control-group">
  								<label class="control-label">Jenis Instrument<span class="required">*</span></label>
  								<div class="controls">
  									<select class="span6 m-wrap" name="JENIS_INSTRUMENT">
  										<option value="">Pilih Instrument</option>
										  										<option value="1">10 - GIROa</option>
										  										<option value="2">20 - SBIS</option>
										  										<option value="3">24 - FASBIS</option>
										  										<option value="5">100 - Test Aja</option>
										  										<option value="6">101 - Test Aja Lagi</option>
										  										<option value="7">102 - Test Aja Lagi</option>
										  									</select><span for="JENIS_INSTRUMENT" class="help-inline ok valid"></span>
  								</div>
  							</div>
							<div class="control-group">
  								<label class="control-label">Counter Party<span class="required">*</span></label>
  								<div class="controls">
  									<select class="span6 m-wrap" name="COUNTERPARTY">
  										<option value="">Pilih Counterparty</option>
										  										<option value="1">001 - BANK INDONESIA</option>
										  									</select><span for="COUNTERPARTY" class="help-inline ok valid"></span>
  								</div>
  							</div>
							<div class="control-group">
  								<label class="control-label">Jenis Valuta<span class="required">*</span></label>
  								<div class="controls">								
									<select class="span6 m-wrap" name="JENIS_VALUTA">								
									<option value="">Pilih Jenis Valuta</option>
										  										<option value="1">AU - AUSTRALIA
</option>
										  										<option value="2">AT
 - AUSTRIA
</option>
										  										<option value="3">FR
 - FRANCE
</option>
										  										<option value="4">DEr - GERMANY
</option>
										  										<option value="5">IN
 - INDIA
</option>
																			</select><span for="JENIS_VALUTA" class="help-inline ok valid"></span>
  								</div>
  							</div>
							
							<div class="control-group success">
  								<label class="control-label">Sumber Dana<span class="required">*</span></label>
  								<div class="controls">
									<select class="span6 m-wrap" name="SUMBER_DANA">
										<option value="">Pilih Sumber Dana</option>
                                          										<option value="1">Profit Sharingan</option>
										  										<option value="2">Non Profit Sharing</option>
										  										<option value="00101">sandi sumber dana test input</option>
										                                    </select><span for="SUMBER_DANA" class="help-inline ok valid"></span>
  								</div>
  							</div>
							
  							<div class="control-group">
  								<label class="control-label">Tanggal Transaksi<span class="required">*</span></label>
  								<div class="controls">
									<input type="text" class="datepicker hasDatepicker" name="TANGGAL_TRANSAKSI" id="datepicker"><span for="TANGGAL_TRANSAKSI" class="help-inline ok valid"></span>
								Jatuh Tempo	<input type="text" class="datepicker hasDatepicker" name="TANGGAL_JATUH_TEMPO" id="datepicker2"><span for="TANGGAL_JATUH_TEMPO" class="help-inline ok valid"></span>
  								</div>
  							</div>
							<!--
							<div class="control-group">
  								<label class="control-label">Tanggal Jatuh Tempo<span class="required">*</span></label>
  								<div class="controls">
									
									<input type="text" class="input-xlarge datepicker" name="TANGGAL_JATUH_TEMPO" id="datepicker2"><span for="TANGGAL_JATUH_TEMPO" class="help-inline ok valid"></span>
									
  								</div>
  							</div>
							-->
							<div class="control-group">
  								<label class="control-label">Jangka Waktu (Hari)<span class="required">*</span></label>
  								<div class="controls">
									<input type="text" data-required="1" class="span6 m-wrap" id="JANGKA_WAKTU" name="JANGKA_WAKTU" readonly=""><span for="JANGKA_WAKTU" class="help-inline ok valid"></span>
									
  								</div>
  							</div>
							<div class="control-group">
  								<label class="control-label">Nominal Pokok (Rp)<span class="required">*</span></label>
  								<div class="controls">
									<!--<input type="text" name="NOMINAL_POKOK" id="NOMINAL_POKOK" onfocus="startCalculate()" onblur="stopCalc()" data-required="1" class="span6 m-wrap"/>-->
									<input type="text" name="NOMINAL_POKOK" id="NOMINAL_POKOK" data-required="1" class="span6 m-wrap price"><span for="NOMINAL_POKOK" class="help-inline ok valid"></span>
  								</div>
  							</div>							
							<div class="control-group">
  								<label class="control-label">Indikasi Rate (%)<span class="required">*</span></label>
  								<div class="controls">
									<!--<input type="text" data-required="1" onfocus="startCalculate()" onblur="stopCalc()" class="span6 m-wrap" name="INDIKASI_RATE" id="INDIKASI_RATE"/>-->
									<input type="text" data-required="1" class="span6 m-wrap" name="INDIKASI_RATE" id="INDIKASI_RATE" maxlength="100"><span for="INDIKASI_RATE" class="help-inline ok valid"></span>
  								</div>
  							</div>
							<div class="control-group">
  								<label class="control-label">Nominal Bonus Penempatan (Rp)<span class="required">*</span></label>
  								<div class="controls">
									<input type="text" data-required="1" class="span6 m-wrap price" name="BONUS_PENEMPATAN" id="BONUS_PENEMPATAN" readonly=""><span for="BONUS_PENEMPATAN" class="help-inline ok valid"></span>
  								</div>
  							</div>
  							<div class="form-actions">
  								<button type="submit" class="btn btn-primary">Simpan Data</button>
  								<button type="reset" class="btn">Cancel</button>
  							</div>
						</fieldset>
					</form>
										<!-- END FORM-->
				</div>
			    </div>
			</div>
                     	<!-- /block -->
		    </div>
var FormValidation = function () {

	// input sima
	var handleValidationFasbis = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_input_fasbis');
            //var error1 = $('.alert-error', form1);
            var messages = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    NOMOR_TRANSAKSI: {
                        required: true
                    },
					JENIS_INSTRUMENT: {
                        required: true
                    },
					COUNTERPARTY: {
                        required: true
                    },
					JENIS_VALUTA: {
                        required: true
                    },
					SUMBER_DANA: {
                        required: true
                    },
					TANGGAL_TRANSAKSI: {
                        required: true,
						date: true
                    },
					TANGGAL_JATUH_TEMPO: {
                        required: true,
						date: true
                    },
					JANGKA_WAKTU: {
                        required: true,
						number: true,
						min:0.01
                    },
					NOMINAL_POKOK: {
                        required: true,
						number: true,
						min:0.01
                    },
					INDIKASI_RATE: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					BONUS_PENEMPATAN: {
                        required: true,
						number: true,
						min:0.01
                    }	
                },
				
				messages: {               
					JANGKA_WAKTU: {
						  min:"Tanggal Transaksi must less than Tanggal Jatuh Tempo",
					  
					}
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    //error1.show();
                    messages.show();
                    //FormValidation.scrollTo(error1, -200);
                    FormValidation.scrollTo(messages, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },
		
                //submitHandler: function (form) {
                    //success1.show();
                    //error1.hide();
                //}
            });
    }
	
    var handleValidation1 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#form_sample_1');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    name: {
                        minlength: 2,
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    url: {
                        required: true,
                        url: true
                    },
                    number: {
                        required: true,
                        number: true
                    },
                    digits: {
                        required: true,
                        digits: true
                    },
                    creditcard: {
                        required: true,
                        creditcard: true
                    },
                    occupation: {
                        minlength: 5,
                    },
                    category: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
	
	// input sima
	var handleValidationSima = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_input_sima');
            var messages = $('.alert-error', form1);
            //var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    NO_TRANSAKSI: {
                       
                        required: true
                    },
                    NO_SERTIFIKAT: {
                        required: true                       
                    },
                    COUNTERPARTY: {
                        required: true
                    },
                    /*COUNTERPARTY: {
                        required: true
                    },*/
                    HUB_DENGAN_NASABAH: {
                        required: true
                    },
                    STATUS: {
                        required: true
                    },
                    JENIS_OPERASIONAL: {
                        required: true
                    },
                    NEGARA_PIHAK_LAWAN: {
                        required: true
                    },
					JENIS_INSTRUMENT: {
                        required: true
                    },
					JENIS_VALUTA: {
                        required: true
                    },
					TANGGAL_TRANSAKSI: {
                        required: true
                    },
					TANGGAL_JATUH_TEMPO: {
                        required: true
                    },
					JANGKA_WAKTU: {
                        required: true,
						min:0.01
                    },
					NOMINAL_POKOK: {
                        required: true,
						number: true,
						min:0.01
                    },
					SUMBER_DANA: {
                        required: true
                    },
					INDIKASI_RATE: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					NOMINAL_BAGI_HASIL: {
                        required: true,
						number: true
                    },
					PROFIT_DISTRIBUTION: {
                        required: true,
						number: true
                    },
					EQUIVALENT_RATE: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					SANDI_RTGS: {
                        required: true
                    },
					NO_REK_BANK_LAIN: {
                        required: true,
						number: true
                    },
					BROKER: {
                        required: true
                    },
					LEMBAGA_PEMERINGKAT: {
                        required: true
                    },
					NILAI_PERINGKAT: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					TANGGAL_PEMERINGKAT: {
                        required: true
                    },
					JENIS_AKAD: {
                        required: true
                    },
					METODE_BAGI_HASIL: {
                        required: true
                    },
					NISBAH: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					AWAL_KONTRAK: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					BULAN_LAPORAN: {
                        required: true,
						number: true,
						min:0.01
                    },
					SALDO_BULAN_LALU: {
                        required: true,
						number: true
                    },
					DEBET_BULAN_LALU: {
                        required: true,
						number: true
                    },
					KREDIT_BULAN_LALU: {
                        required: true,
						number: true
                    },
					
					LAINNYA_BULAN_LALU: {
                        required: true,
						number: true
                    },
					BULAN_SEBELUMNYA: {
                        required: true,
						number: true,
						min:0.01
                    },
					KUALITAS: {
                        required: true
                    },
					JENIS_AGUNAN: {
                        required: true
                    },
					NO_AGUNAN: {
                        required: true
                    },
					SIFAT: {
                        required: true
                    },
					GOLONGAN_PENERBIT: {
                        required: true
                    },
					TANGGAL_PENILAIAN_TERAKHIR: {
                        required: true
                    },
					JUMLAH_AGUNAN: {
                        required: true,
						number: true
                    },
					AGUNAN_DIPERHITUNGKAN: {
                        required: true
                    },
					BAGIAN_DIJAMIN: {
                        required: true
                    },
					INDIVIDUAL: {
                        required: true
                    },
					KOLEKTIF: {
                        required: true
                    },
					/*
					METODE_PENGUKURAN: {
                        required: true
                    },
					KATEGORI_PORTOFOLIO: {
                        required: true
                    },
					LMBG_PEMERINGKAT: {
                        required: true
                    },
					PEMERINGKAT_NILAI: {
                        required: true
                    },
					TGL_PEMERINGKAT: {
                        required: true
                    },
					JENIS_AKAD_PERINGKAT: {
                        required: true
                    },
					METODE_BAGI_HASIL_KA: {
                        required: true
                    },
					HARGA_PEROLEHAN: {
                        required: true
                    },
					NOMINAL_KA: {
                        required: true
                    },
					AWAL_KONTRAK_PI: {
                        required: true
                    },
					BULAN_LAPORAN_PI: {
                        required: true
                    },
					SALDO_BLN_LALU_JML: {
                        required: true
                    },
					DEBET_JML: {
                        required: true
                    },
					KREDIT_JML: {
                        required: true
                    },
					LAINNYA_JML: {
                        required: true
                    },
					BLN_LAPORAN_JML: {
                        required: true
                    },
					IMBALAN_DITERIMA: {
                        required: true
                    },
					KUALITAS_PD: {
                        required: true
                    },
					JNS_AGUNAN: {
                        required: true
                    },
					NO_AGUNAN_JA: {
                        required: true
                    },
					SIFAT_JA: {
                        required: true
                    }
					*/
                },
				
				messages: {               
					JANGKA_WAKTU: {
						  min:"Tanggal Transaksi must less than Tanggal Jatuh Tempo",
					  
					}
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    messages.show();
                    //error1.show();
                    FormValidation.scrollTo(messages, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },
		
                //submitHandler: function (form) {
                    //success1.show();
                    //error1.hide();
                //}
            });
    }
	
	var handleValidationSuratBerharga = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_input_surat_berharga');
            //var error1 = $('.alert-error', form1);
            var messages = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    NO_TRANSAKSI: {
                        required: true
                    },
                    JENIS_TRANSAKSI: {
                        required: true                       
                    },
                    COUNTERPARTY: {
                        required: true
                    },
                    NOMINAL_TRANSAKSI: {
                        required: true,
						number: true,
						//min:0.01
                    },
                    TANGGAL_TRANSAKSI: {
                        required: true
                    },
                    TANGGAL_SETTLEMENT: {
                        required: true
                    },
                    TANGGAL_JTH_TEMPO: {
                        required: true
                    },
					JANGKA_WAKTU: {
                        required: true,
						min:0.01
                    },
                    INDIKASI_KUPON: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					PERIODE_PEMBAYARAN: {
                        required: true
                    },
					ACCURE_INCOME: {
                        required: true
                    },
					PENERIMAAN_KUPON: {
                        required: true,
						number: true
                    },
					GOL_NASABAH: {
                        required: true
                    },
					HUB_DGN_BANK: {
                        required: true
                    },
					STATUS_KN: {
                        required: true
                    },
					NEGARA_LAWAN: {
                        required: true
                    },
					JENIS_INSTRUMENT: {
                        required: true
                    },
					FITUR_TAMBAHAN: {
                        required: true
                    },
					STATUS_INSTRUMENT: {
                        required: true
                    },
					JENIS_VALUTA: {
                        required: true
                    },
					SUMBER_DANA: {
                        required: true
                    },
					// ditambahkan dari handleValidationSima
					METODE_PENGUKURAN: {
                        required: true
                    },
					KATEGORI_PORTOFOLIO: {
                        required: true
                    },
					LMBG_PEMERINGKAT: {
                        required: true
                    },
					PEMERINGKAT_NILAI: {
                        required: true,
						number: true,
						max: 100,
						min:0.01
                    },
					TGL_PEMERINGKAT: {
                        required: true
                    },
					JENIS_AKAD_PERINGKAT: {
                        required: true
                    },
					METODE_BAGI_HASIL_KA: {
                        required: true
                    },
					HARGA_PEROLEHAN: {
                        required: true
                    },
					NOMINAL_KA: {
                        required: true
                    },
					AWAL_KONTRAK_PI: {
                        required: true,
						number: true,
						min:0.01
                    },
					BULAN_LAPORAN_PI: {
                        required: true,
						number: true,
						min:0.01
                    },
					SALDO_BLN_LALU_JML: {
                        required: true,
						number: true,
						min:0.01
                    },
					DEBET_JML: {
                        required: true,
						number: true,
						min:0.01
                    },
					KREDIT_JML: {
                        required: true,
						number: true,
						min:0.01
                    },
					LAINNYA_JML: {
                        required: true,
						number: true,
						min:0.01
                    },
					BLN_LAPORAN_JML: {
                        required: true,
						number: true,
						min:0.01
                    },
					IMBALAN_DITERIMA: {
                        required: true,
						number: true,
						min:0.01
                    },
					PREMIUM_DISKONTO: {
                        required: true,
						number: true,
						min:0.01
                    },
					KUALITAS_PD: {
                        required: true
                    },
					JNS_AGUNAN: {
                        required: true
                    },
					NO_AGUNAN_JA: {
                        required: true
                    },
					SIFAT_JA: {
                        required: true
                    },
					// end here handleValidationSima
					
					GOLONGAN_PENERBIT_KN: {
                        required: true
                    },
					TANGGAL_PENILAIAN_TERAKHIR: {
                        required: true
                    },
					JUMLAH_KN: {
                        required: true,
						number: true,
						min:0.01
                    },
					AGUNAN_DIPERHITUNGKAN: {
                        required: true,
						number: true,
						min:0.01
                    },
					BAGIAN_DIJAMIN: {
                        required: true,
						number: true,
						min:0.01
                    },
					INDIVIDUAL: {
                        required: true,
						number: true,
						min:0.01
                    },
					KOLEKTIF_PN: {
                        required: true,
						number: true,
						min:0.01
                    }	
                },
				
				messages: {               
					JANGKA_WAKTU: {
						  min:"Tanggal Transaksi must less than Tanggal Jatuh Tempo",
					  
					}
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    //error1.show();
                    messages.show();
                    FormValidation.scrollTo(messages, -200);
                },
				
                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },
		
                //submitHandler: function (form) {
                    //success1.show();
                    //error1.hide();
                //}
            });
    }
	
	// end input sima
	
	var handleValidationAgunanJaminan = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_input_agunan_jaminan');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    KODE_AGUNAN_JAMINAN: {
                        required: true
                    },
                    JENIS_AGUNAN_JAMINAN: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
	var handleValidationSimpanRemarksTransaksi = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_input_remarks_transaksi');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    REMARKS_TRANSAKSI: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
	// validasi http://localhost/TreasuryOperation/index.php/fasbis/laporan_ojk
	var handleValidationPencarianDetailOjk = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_pencarian_detail_ojk');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    TANGGAL_AWAL: {
                        required: true
                    },
					TANGGAL_AKHIR: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
	// validasi http://localhost/TreasuryOperation/index.php/fasbis/laporan_fasbis
	var handleValidationPencarianFasbis = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_pencarian_detail_laporan_fasbis');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    TANGGAL_AWAL: {
                        required: true
                    },
					TANGGAL_AKHIR: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
	// validate http://localhost/TreasuryOperation/index.php/surat_berharga/data_surat_berharga
	var handleValidationPencarianSuratBerharga = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#validate_cari_data_surat_berharga');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    TANGGAL_AWAL: {
                        required: true
                    },
					TANGGAL_AKHIR: {
                        required: true
                    }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    FormValidation.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

               
				
				/*submitHandler: function (form) {
                    success1.show();
                    error1.hide();
                }*/
				
            });
    }
	
    return {
        //main function to initiate the module
        init: function () {

            handleValidationFasbis();
            handleValidation1();
			//handleValidationInputFasbis();
			handleValidationSima();
			handleValidationSuratBerharga();
			handleValidationAgunanJaminan();
			handleValidationSimpanRemarksTransaksi();
			handleValidationPencarianDetailOjk();
			handleValidationPencarianFasbis();
			handleValidationPencarianSuratBerharga();
			
        },

	// wrapper function to scroll to an element
        scrollTo: function (el, offeset) {
            pos = el ? el.offset().top : 0;
            jQuery('html,body').animate({
                    scrollTop: pos + (offeset ? offeset : 0)
                }, 'slow');
        }

    };

}();
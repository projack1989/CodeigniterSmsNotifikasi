<?php
//tcpdf();
$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$obj_pdf->SetCreator(PDF_CREATOR);
$title = "PDF Report";
$obj_pdf->SetTitle($title);
$obj_pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, $title, PDF_HEADER_STRING);
$obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$obj_pdf->SetDefaultMonospacedFont('helvetica');
$obj_pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$obj_pdf->SetFont('helvetica', '', 9);
$obj_pdf->setFontSubsetting(false);
$obj_pdf->setPrintHeader(false);
$obj_pdf->AddPage();
ob_start();
//we can have any view part here like HTML, PHP etc
?>
<!-- start: Mobile Specific -->
<table cellspacing="0" cellpadding="5" border="0px">
	<thead>
    <tr>
		<td width="15%" align="left"><center><img src="<?php echo base_url('asset/image'); ?>/tcpdf_logo.jpg" width="50px" heigth="50px"/></center></td>
		<!--<td width="85%" align="left" rowspan="2"><h1>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nota Konfirmasi Autodebet</h1></td>-->
		<td width="85%" align="left" rowspan="2"><font size="25">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nota Konfirmasi Autodebet</font></td>
		
	</tr>
	</thead>
	<?php foreach($data_report_nasabah as $row): ?>
	<tbody>
	<tr>
		<td width="40%">Cabang</td>
		<td width="4%">:</td>
		<td><?php echo $row->BRANCHBSMI_NAME; ?></td>
	</tr>
	
	<tr>
		<td width="40%">Kode Cabang</td>
		<td width="4%">:</td>
		<td><?php echo $row->S_CABANG; ?></td>
	</tr>
	
	<tr>
		<td width="40%">Jenis Layanan</td>
		<td width="4%">:</td>
		<td><?php echo $row->NAMA_APP; ?></td>
	</tr>
	
	<tr>
		<td width="40%">ID Pelanggan</td>
		<td width="4%">:</td>
		<td><?php echo $row->S_IDPEL; ?></td>
	</tr>
	
	<tr>
		<td width="40%">Nama Pelanggan</td>
		<td width="4%">:</td>
		<td><?php echo $row->S_NAMA; ?></td>
	</tr>
	
	<tr>
		<td width="40%">Nominal Pembayaran</td>
		<td width="4%">:</td>
		<td>Cideng</td>
	</tr>
	
	<tr>
		<td width="40%">No. Referensi</td>
		<td width="4%">:</td>
		<td>Cideng</td>
	</tr>
	</tbody>
	<?php endforeach; ?>
</table>
<?php
$content = ob_get_contents();
ob_end_clean();
$obj_pdf->writeHTML($content, true, false, true, false, '');
$obj_pdf->Output('output.pdf', 'I');
?>
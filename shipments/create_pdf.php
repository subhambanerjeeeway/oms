<?php
session_start();
require_once('../modules/tcpdf/config/lang/eng.php');
require_once('../modules/tcpdf/tcpdf.php');

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); 

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Weeks&Leo');
$pdf->SetTitle('Weeks & Leo QC stickers');
$pdf->SetSubject('Weeks & Leo QC stickers');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

//set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

//set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

//set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO); 

//set some language-dependent strings
$pdf->setLanguageArray($l); 

// ---------------------------------------------------------

// set font
$pdf->SetFont('dejavusans', '', 10);

// add a page
//$pdf->AddPage();

// create some HTML content
$pdf->AddPage();

// create some HTML content
//echo ($_SESSION["total_content"]);die();
$htmlcontent = $_SESSION["total_content"];
//echo $htmlcontent;
// output the HTML content


            
$pdf->writeHTML($htmlcontent, true, 0, true, 0);
$pdf->lastPage();
if($_REQUEST["create"]==1){
	$path="../uploads/files/".$_SESSION["pdf_file_name"].".pdf";
	$file=fopen($path,"w+") or exit("Unable to open file!");
	$pdf->Output($path, 'F');
	$_SESSION["pdf_file_name"]="";
	header("location: insert_pdf_database.php?file=".$path."&qc_id=".$_REQUEST["qc_id"]);
}elseif($_REQUEST["create"]==2){
	$pdf->Output($_SESSION["pdf_file_name"].".pdf", 'D');
	$_SESSION["pdf_file_name"]="";
	header("location: qc.php?last_id=".$_REQUEST["qc_id"]);
}
?>
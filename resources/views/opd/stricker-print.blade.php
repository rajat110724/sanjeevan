<?php
/**
 * Set $pt_data['items'] before including this file, e.g.:
 *   $pt_data['items'] = array('MrdNo'=>'...', 'PatientName'=>'...', 'Address'=>'...', 'Age'=>'...', 'Gender'=>'...', 'Phone'=>'...');
 */
if (!isset($pt_data) || !is_array($pt_data)) {
    $pt_data = array();
}
if (!isset($pt_data['items']) || !is_array($pt_data['items'])) {
    $pt_data['items'] = array();
}
$pt_data['items'] = array_merge(array(
    'MrdNo' => '',
    'PatientName' => '',
    'Address' => '',
    'Age' => '',
    'Gender' => '',
    'Phone' => '',
), $pt_data['items']);

$label_width_mm = 100;
$label_height_mm = 50;

$MrdNo = (string) ($pt_data['items']['MrdNo'] ?? '');
$PatientName = (string) ($pt_data['items']['PatientName'] ?? '');
// Barcode encodes MrdNo so scanners output the medical record number (e.g. "1").
$BarcodeValue = preg_replace('/\s+/', '', $MrdNo !== '' ? $MrdNo : 'NA');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Sticker<?php echo $MrdNo !== '' ? ' — ' . htmlspecialchars($MrdNo) : ''; ?></title>
<style type="text/css">
html, body {
	margin: 0;
	padding: 0;
	background: #ddd;
	font-family: Arial, Helvetica, sans-serif;
	color: #000;
}

.label-sheet {
	width: <?php echo (int)($label_width_mm * 3.78); ?>px;
	max-width: 100%;
	min-height: <?php echo (int)($label_height_mm * 3.78); ?>px;
	margin: 12px auto;
	padding: 12px 8px 8px 22px;
	background: #fff;
	box-sizing: border-box;
	border: 1px solid #333;
}

.txt-block table {
	width: 100%;
	border-collapse: collapse;
}

.txt-block td {
	padding: 1px 0;
	vertical-align: top;
}

.codes-row {
	margin-top: 4px;
	padding-top: 3px;
	border-top: 1px solid #eee;
}

.barcode-wrap {
	min-width: 0;
	width: 100%;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	overflow: visible;
}

/* Native JsBarcode size; only cap width so it does not scale up and look huge */
.barcode-wrap svg {
	width: auto;
	height: auto;
	max-width: 70%;
	display: block;
	margin: 0 auto;
}

@media print {
	@page {
		size: <?php echo (float)$label_width_mm; ?>mm <?php echo (float)$label_height_mm; ?>mm;
		margin: 0;
	}
	body { background: #fff; }
	.label-sheet {
		margin: 0;
		border: none;
		width: <?php echo (float)$label_width_mm; ?>mm;
		min-height: <?php echo (float)$label_height_mm; ?>mm;
		padding: 3mm 2mm 1.5mm 6mm;
	}
	.codes-row { border-top: none; margin-top: 2mm; }
	.barcode-wrap { display: flex; align-items: center; justify-content: center; }
	.barcode-wrap svg { width: auto; max-width: 68%; height: auto; }
}
</style>
</head>
<body>

<div class="label-sheet" id="labelSheet">
	<div class="txt-block">
		<table border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td width="24%" style="font-size:12px;">MRD NO :</td>
				<td width="76%" style="font-size:15px;"><strong><?php echo htmlspecialchars($pt_data['items']['MrdNo'] ?? ''); ?></strong></td>
			</tr>
			<tr>
				<td style="font-size:12px;">NAME : </td>
				<td style="font-size:13px;"><strong><?php echo htmlspecialchars(strtoupper($pt_data['items']['PatientName'] ?? '')); ?> </strong></td>
			</tr>
			<tr>
				<td style="font-size:12px;">ADDRESS : </td>
				<td style="font-size:13px;"><?php echo htmlspecialchars(strtoupper($pt_data['items']['Address'] ?? '')); ?></td>
			</tr>
			<tr>
				<td style="font-size:12px;">AGE / SEX: </td>
				<td style="font-size:13px;">
					<?php echo htmlspecialchars((string) ($pt_data['items']['Age'] ?? '')); ?> / <?php echo htmlspecialchars(substr((string) ($pt_data['items']['Gender'] ?? ''), 0, 1)); ?>
					<span style="display:inline-block; margin-left:1.2em; white-space:nowrap;">DATE : <?php echo date('d/m/Y'); ?></span>
				</td>
			</tr>
			<tr>
				<td style="font-size:12px;">MOB :  </td>
				<td style="font-size:13px;"><?php echo htmlspecialchars($pt_data['items']['Phone'] ?? ''); ?></td>
			</tr>
		</table>
	</div>

	<div class="codes-row">
		<div class="barcode-wrap">
			<svg id="barcodeSvg" xmlns="http://www.w3.org/2000/svg"></svg>
		</div>
	</div>
</div>

<script src="<?php echo e(asset('js/vendor/JsBarcode.all.min.js')); ?>"></script>
<script>
(function () {
	var mrd = <?php echo json_encode($BarcodeValue, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

	try {
		JsBarcode('#barcodeSvg', mrd, {
			format: 'CODE128',
			displayValue: true,
			fontSize: 9,
			height: 30,
			width: 2.0,
			margin: 0,
			textMargin: 2
		});
	} catch (e) {
		var el = document.getElementById('barcodeSvg');
		if (el && el.parentNode) {
			el.parentNode.innerHTML = '<p style="font-size:9px;">Barcode</p>';
		}
	}

	window.addEventListener('load', function () {
		setTimeout(function () {
			window.print();
		}, 350);
	});
})();
</script>
</body>
</html>

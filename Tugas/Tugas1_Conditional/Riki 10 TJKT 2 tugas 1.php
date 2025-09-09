<?php

// https://tutorialsclass.com/exercise/simple-calculator-program-in-php/ Credit untuk body dan inspirasinya

?>

<!DOCTYPE html>

<head>
	<title>Konversi nilai ke ABCDE</title>
</head>

<?php
$nilaigw = $_POST['first_num'];
$operator = $_POST['operator'];
$hasil = '';
if ($nilaigw <= 100 && $nilaigw >= 90) {
    $hasil = "A";
} elseif ($nilaigw <=89 && $nilaigw >=80) {
    $hasil = "B";
} elseif ($nilaigw <=79 && $nilaigw >=70) {
    $hasil = "C";
} elseif ($nilaigw <=69 && $nilaigw >=60) {
    $hasil = "D ";
} elseif ($nilaigw >=101)  {
    $hasil = "BANYAK AMAT???" ;
} elseif ($nilaigw <= 0) {
    $hasil = "HOW????? NOBITA?";
} else {
    $hasil = "E";
}
?>

<body>
    <div id="page-wrap">
	<h1>Konversi nilai ke ABCDE</h1>

	  <form action="" method="post" id="quiz-form">
            <p>
                <input type="number" name="first_num" id="first_num" required="required" value="<?php echo $nilaigw; ?>" /> <b>Nilai Anda</b>
            </p>
            <p>
                <input readonly="readonly" name="result" value="<?php echo $hasil; ?>"> <b>Hasil</b>
            </p>
            <input type="submit" name="operator" value="Lihat Hasil" />

</P>

	  </form>
    </div>
</body>
</html>
  

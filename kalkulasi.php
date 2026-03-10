<?php 

// $a = 9;
// // ternary operator
// echo ($a == 10) ? "Angka Sepuluh" : "Bukan Angka Sepuluh";
// if($a == 10){
//     echo "Angka Sepuluh!";
// }else {
//   echo "Bukan Angka Sepuluh!";
//}

$rp = $dollar = $baht = $yen = 0;

function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
}

//fungsi
function konversi_rp($rupiah){
    global $rp,$dollar,$baht,$yen;

    $rp = $rupiah;
    $dollar = $rupiah * 0.000059;
    $baht = $rupiah * 0.0018;
    $yen = $rupiah * 0.0093;
}

function konversi_dollar($dl){
    global $rp,$dollar,$baht,$yen;      

    $dollar = $dl;
    $rp = $dl / 0.000059;
    $baht = $rp * 0.0018;
    $yen = $rp * 0.0093;
}

function konversi_baht($bt){
    global $rp,$dollar,$baht,$yen;

    $baht = $bt;
    $rp = $bt / 0.0018;
    $dollar = $rp * 0.000059;
    $yen = $rp * 0.0093;
}

function konversi_yen($y){
    global $rp,$dollar,$baht,$yen;

    $yen = $y;
    $rp = $y / 0.0093;
    $dollar = $rp * 0.000059;
    $baht = $rp * 0.0018;
}

if(cek_data("dor") == "rp"){
    konversi_rp(cek_data("rupiah"));
}
elseif(cek_data("dar") == "dollar"){
    konversi_dollar(cek_data("dollar"));
}
elseif(cek_data("ler") == "baht"){
    konversi_baht(cek_data("baht"));
}
elseif(cek_data("lor") == "yen"){
    konversi_yen(cek_data("yen"));
}

?>
<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }

    }else{
        return 0;

    }
}

function Luas_Persegi($Sisi){
    return cek_data($Sisi) * cek_data($Sisi);
}

function Luas_Lingkaran($Jari){
    return cek_data($Jari) * cek_data($Jari) * pi();
}

function Luas_Segitiga($Alas,$Tinggi){
    return  (cek_data($Alas) *  cek_data($Tinggi))/2;
}
?>
 
<?
if(isset($_SESSION['person_type']) || isset($_COOKIE['person_type'])) {
    $person_type = isset($_SESSION['person_type']) ? $_SESSION['person_type'] : $_COOKIE['person_type'];
} else {
    $person_type = 3;
}

$sSectionName = ($person_type == 3) ? "Регистрация физического лица" : "Регистрацию юридического лица";
$arDirProperties = Array(

);
?>
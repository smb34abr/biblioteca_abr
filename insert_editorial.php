<?php
require_once "config/conexion.php";

$nombre_editorial = $_POST["nombre_editorial"];
$pais = $_POST["pais"];
$biografia = $_POST["biografia"];
$pertenencia = $_POST["pertenencia"];

$sql = $conexion->query(
    "INSERT INTO editorial(nombre_editorial, pais, biografia, pertenencia) VALUES('$nombre_editorial', '$pais', '$biografia', '$pertenencia')",
);

if ($sql) {
    echo "<script type='text/javascript' src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>;";

    echo "<script type='text/javascript'>
        Swal.fire({
            icon: 'success',
            title: 'Editorial insertada correctamente',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = 'editoriales.php';
        });
    </script>";
} else {
    echo "<script type='text/javascript' src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>;";

    echo "<script type='text/javascript'>
            Swal.fire({
                icon: 'error',
                title: 'Error al insertar la editorial',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.href = 'form_editorial.php';
            });
        </script>";
}

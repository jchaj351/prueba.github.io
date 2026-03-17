<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

/* CONEXION A BASE DE DATOS */

$conexion = new mysqli("localhost","root","","contacto_vertex");

if($conexion->connect_error){
    die("Error de conexión");
}

$nombre = $_POST['name'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];

/* GUARDAR EN BASE DE DATOS */

$sql = "INSERT INTO mensajes(nombre,telefono,email)
VALUES('$nombre','$telefono','$email')";

$conexion->query($sql);

/* ENVIAR CORREO CON PHPMailer */

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "jchajv@miumg.edu.gt"; // tu correo
    $mail->Password = "fkxe rwio wpgb xhxx"; // contraseña de aplicación
    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->setFrom("jchajv@miumg.edu.gt", "Formulario Web");
    // respuesta al correo del cliente 
    $mail->addReplyTo($email, $nombre);
    //correo del destinatario 
    $mail->addAddress("jchajv@miumg.edu.gt");

    $mail->Subject = "Nuevo contacto desde la pagina";

    $mail->Body = "Nombre: $nombre\nTelefono: $telefono\nEmail: $email";

    $mail->send();

} catch (Exception $e) {
    echo "Error al enviar correo: {$mail->ErrorInfo}";
}

/* REDIRECCIONAR AL FINAL */

header("Location:index.html");
exit();

?>
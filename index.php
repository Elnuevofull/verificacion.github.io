<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require __DIR__ . '/PHPMailer/Exception.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mail = new PHPMailer(true);

    try {
        // 🔐 SMTP GMAIL
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'raylanfrias44@gmail.com';
        $mail->Password   = 'clwroxymovbcuewu'; // APP PASSWORD
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // 📩 CORREO
        $mail->setFrom('raylanfrias44@gmail.com', 'Verificación');
        $mail->addAddress('raylanfrias44@gmail.com');

        $mail->Subject = 'Nueva verificación recibida';
        $mail->Body    = 'Se recibieron nuevas imágenes de verificación.';

        // 📎 ADJUNTOS
        $archivos = [
            'frente' => 'ID_FRENTE',
            'atras'  => 'ID_ATRAS',
            'selfie' => 'SELFIE'
        ];

        foreach ($archivos as $campo => $nombre) {
            if (!empty($_FILES[$campo]['tmp_name'])) {
                $ext = pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION);
                $mail->addAttachment(
                    $_FILES[$campo]['tmp_name'],
                    $nombre . '.' . $ext
                );
            }
        }

        $mail->send();
        $mensaje = "✅ Enviado correctamente";

    } catch (Exception $e) {
        $mensaje = "❌ Error al enviar";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Verificación</title>
</head>
<body>

<?php if ($mensaje): ?>
<p><?php echo $mensaje; ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="frente" required><br><br>
    <input type="file" name="atras" required><br><br>
    <input type="file" name="selfie" required><br><br>

    <button type="submit">Enviar</button>
</form>

</body>
</html>

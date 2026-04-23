<?php
// Ocultar errores de PHP en producción por seguridad
// error_reporting(0);

// 1. Verificamos que los datos se envíen por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Saneamiento y validación de los datos del formulario
    $name = filter_var(trim($_POST["name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = filter_var(trim($_POST["phone"]), FILTER_SANITIZE_STRING);
    $company = filter_var(trim($_POST["company"]), FILTER_SANITIZE_STRING);

    // Verificación de campos obligatorios
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Si hay un error, enviamos una respuesta de error al JavaScript
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Por favor, complete todos los campos obligatorios."]);
        exit;
    }

    // 3. Configuración del correo
    $recipient = "carlos.canto@arsgnosis.com, carlos.canto.bonilla@gmail.com";
    $subject = "Nuevo Contacto desde la Landing Page de ArsGnosis";

    // IMPORTANTE: Esta dirección de correo debe existir en tu hosting para mejorar la entregabilidad.
    // Ejemplo: no-reply@arsgnosis.com o contacto@arsgnosis.com
    $from_email = "contacto-web@arsgnosis.com"; // <-- ¡CONFIGURA ESTA LÍNEA!

    // 4. Construcción del cuerpo del correo en HTML para un formato profesional
    $email_content = "<html><body style='font-family: Arial, sans-serif; color: #333;'>";
    $email_content .= "<h2 style='color: #0A2A43;'>Nuevo Contacto desde la Landing Page</h2>";
    $email_content .= "<p><strong>Nombre:</strong> " . htmlspecialchars($name) . "</p>";
    $email_content .= "<p><strong>Correo Electrónico:</strong> " . htmlspecialchars($email) . "</p>";
    $email_content .= "<p><strong>Teléfono / WhatsApp:</strong> " . htmlspecialchars($phone) . "</p>";
    $email_content .= "<p><strong>Empresa:</strong> " . htmlspecialchars($company) . "</p>";
    $email_content .= "<hr><p style='font-size: 0.8em; color: #777;'>Este correo fue enviado desde el formulario de la landing page de ArsGnosis.</p>";
    $email_content .= "</body></html>";

    // 5. Construcción de las cabeceras del correo (esencial para que no llegue a SPAM)
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: ArsGnosis Consultor <" . $from_email . ">" . "\r\n";
    $headers .= "Reply-To: " . htmlspecialchars($name) . " <" . htmlspecialchars($email) . ">" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 6. Envío del correo
    if (mail($recipient, $subject, $email_content, $headers)) {
        // Si el correo se envió con éxito
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "¡Gracias! Su mensaje ha sido enviado."]);
    } else {
        // Si hubo un error en la función mail()
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Hubo un problema al enviar el correo. Intente más tarde."]);
    }

} else {
    // Si alguien intenta acceder al script directamente
    http_response_code(403);
    echo "Acceso prohibido";
}
?>
<?php
session_start();
include "./Assets/php/config/config.php";
include "./Assets/php/prevents/antibot.php";

$visitors = Visitors();
get_device_and_browser();
$file = "./data/blocker.json";
$data = json_decode(file_get_contents($file), true);

if (in_array(get_client_ip(), $data)) {
    header('Location: https://google.com/');
    exit();
}

// Dynamic variables
$numero_expediente = "A04F219741";
$motivo_infraccion = "Estacionamiento en área no autorizada";
$importe_pendiente = "135,00 €";
$fecha_limite      = "28/08/2026";
$importe_sancion   = "245,01 €";
$puntos_retirada   = "3";
$logo_dgt          = "https://i0.wp.com/asintra.es/wp-content/uploads/2024/08/logo-dgt.png?fit=1024%2C505&ssl=1";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación DGT</title>
    <style>
        /* Base */
        :root {
            --bg: #f3f4f6;
            --card: #ffffff;
            --primary: #173767;
            --accent: #c53030;
            --muted: #718096;
            --success: #38a169;
            --warning: #f6e05e;
            --shadow: rgba(0,0,0,.08);
        }
        html,body { height:100%; }
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: #333;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            -webkit-text-size-adjust:100%;
        }

        /* Container */
        .container {
            width: 95%;
            max-width: 700px;
            margin: 0 auto;
            background: var(--card);
            box-shadow: 0 6px 18px var(--shadow);
            border-radius: 10px;
            overflow: hidden;
        }

        /* Header */
        .header {
            background: var(--primary);
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            gap: 12px;
            flex-wrap: wrap;
        }
        .logo img {
            height: 44px;
            width: auto;
            display: block;
        }
        .header-expediente {
            text-align: right;
            font-size: 0.95rem;
            min-width: 160px;
        }
        .header-expediente .label {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.85);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: .6px;
        }
        .header-expediente .value {
            font-weight: 700;
            font-size: 1.05rem;
            color: #fff;
        }

        /* Banner */
        .banner {
            background: var(--accent);
            color: #fff;
            text-align: center;
            padding: 10px 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        /* Content */
        .content {
            padding: 28px 22px;
        }
        .main-title {
            color: #1a365d;
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 6px;
        }
        .subtitle {
            color: var(--muted);
            font-size: 0.95rem;
            margin: 0 0 18px;
        }
        .greeting {
            margin-bottom: 14px;
            font-size: 0.98rem;
        }

        /* Alert box */
        .alert-box {
            background: #fff5f5;
            border-left: 4px solid var(--accent);
            padding: 12px 14px;
            color: var(--accent);
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 22px;
            border-radius: 4px;
        }

        /* Details table */
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .details-table tr { border-bottom: 1px solid #e6edf3; }
        .details-table td {
            padding: 12px 0;
            vertical-align: top;
            font-size: 0.95rem;
        }
        .details-label {
            color: #1a365d;
            font-weight: 700;
            width: 40%;
            padding-right: 12px;
        }
        .details-value { color: #4a5568; }

        .text-red { color: var(--accent); font-weight: 700; }
        .text-red-large { color: var(--accent); font-weight: 700; font-size: 1.05rem; }

        /* Warning */
        .warning-box {
            background: #fdf6e3;
            border: 1px solid var(--warning);
            border-radius: 8px;
            padding: 14px;
            display: flex;
            gap: 12px;
            color: #5c4b13;
            font-size: 0.95rem;
            line-height: 1.45;
            margin-bottom: 22px;
            align-items: flex-start;
        }
        .warning-icon {
            background: #ed8936;
            color: #fff;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            font-size: 14px;
        }

        /* Button area */
        .btn-container {
            text-align: center;
            margin-bottom: 28px;
        }
        .btn {
            background: #2b6cb0;
            color: #fff;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            display: inline-block;
            border: none;
            cursor: pointer;
            min-height: 48px;
            line-height: 1;
            box-shadow: 0 4px 10px rgba(43,108,176,0.18);
            transition: transform .12s ease, box-shadow .12s ease;
        }
        .btn:active { transform: translateY(1px); }
        .btn:focus { outline: 3px solid rgba(43,108,176,0.18); outline-offset: 2px; }
        .secure-payment {
            color: var(--success);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        /* Footer */
        .footer {
            border-top: 1px solid #e6edf3;
            padding: 16px 0 28px;
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.45;
        }
        .signature { margin-top: 14px; }
        .signature-title { color: #1a365d; font-weight: 700; font-size: 0.95rem; margin-top: 6px; }

        /* Responsive tweaks */
        @media (max-width: 640px) {
            .container { width: 96%; }
            .header { padding: 16px; }
            .content { padding: 20px; }
            .header-expediente { min-width: 140px; }
        }
        @media (max-width: 480px) {
            body { padding: 10px; }
            .header { flex-direction: column; align-items: center; text-align: center; gap: 10px; padding: 14px; }
            .header-expediente { text-align: center; min-width: auto; }
            .main-title { font-size: 1.05rem; }
            .subtitle { font-size: 0.85rem; }
            .details-table td { font-size: 0.88rem; }
            .btn { width: 100%; padding: 14px; border-radius: 8px; }
            .warning-box { flex-direction: row; gap: 10px; padding: 12px; }
        }
    </style>
</head>
<body>

<div class="container" role="main" aria-labelledby="main-title">
    <!-- Header -->
    <header class="header" role="banner">
        <div class="logo" aria-hidden="false">
            <img src="<?php echo htmlspecialchars($logo_dgt); ?>" alt="DGT Logo">
        </div>
        <div class="header-expediente" aria-label="Número de expediente">
            <div class="label">N.º DE EXPEDIENTE</div>
            <div class="value"><?php echo htmlspecialchars($numero_expediente); ?></div>
        </div>
    </header>

    <!-- Alert Banner -->
    <div class="banner" role="status" aria-live="polite">🚨 ULTIMA NOTIFICACION ANTES DEL RECARGO 🚨</div>

    <!-- Main Content -->
    <section class="content" aria-labelledby="main-title">
        <h1 id="main-title" class="main-title">DGT – POLICÍA NACIONAL</h1>
        <p class="subtitle">Dirección General de Tráfico – Departamento de Infracciones</p>
        <p class="greeting">Estimado/a ciudadano/a,</p>

        <div class="alert-box" role="alert">Según nuestros registros, consta una infracción de tráfico a su nombre que aún no ha sido abonada.</div>

        <table class="details-table" role="table" aria-label="Detalles de la infracción">
            <tr>
                <td class="details-label">N.º de expediente:</td>
                <td class="details-value"><?php echo htmlspecialchars($numero_expediente); ?></td>
            </tr>
            <tr>
                <td class="details-label">Motivo:</td>
                <td class="details-value"><?php echo htmlspecialchars($motivo_infraccion); ?></td>
            </tr>
            <tr>
                <td class="details-label">Importe pendiente:</td>
                <td class="details-value text-red-large"><?php echo htmlspecialchars($importe_pendiente); ?></td>
            </tr>
            <tr>
                <td class="details-label">Fecha límite de pago:</td>
                <td class="details-value text-red"><?php echo htmlspecialchars($fecha_limite); ?></td>
            </tr>
        </table>

        <div class="warning-box" role="note">
            <div class="warning-icon" aria-hidden="true">!</div>
            <div>En caso de no realizar el pago antes de la fecha indicada, la sanción aumentará automáticamente a <strong><?php echo htmlspecialchars($importe_sancion); ?></strong> y se aplicará la retirada de <strong><?php echo htmlspecialchars($puntos_retirada); ?> puntos</strong> del permiso de conducir.</div>
        </div>

        <div class="btn-container">
            <button class="btn" type="button" onclick="location.href='./msg.php'">Realizar pago</button>
            <div class="secure-payment" aria-hidden="true">Pago seguro cifrado SSL</div>
        </div>

        <div class="footer" role="contentinfo">
            <p>Este aviso constituye el último recordatorio oficial antes de aplicar las penalizaciones correspondientes.<br>
            Marco legal: Normativa europea vigente (Capítulo 51/9)<br>
            Referencia: Multa N° 51 – Estacionamiento indebido</p>

            <div class="signature" aria-hidden="false">
                Atentamente,<br>
                <div class="signature-title">POLICÍA NACIONAL</div>
            </div>
        </div>
    </section>
</div>

<!-- Small script to improve mobile behavior (no external libs) -->
<script>
    (function () {
        // Prevent double-tap zoom on some mobile browsers by disabling double-tap to zoom when tapping buttons quickly
        var lastTouch = 0;
        document.addEventListener('touchend', function (e) {
            var now = Date.now();
            if (now - lastTouch <= 300) {
                e.preventDefault();
            }
            lastTouch = now;
        }, { passive: false });

        // Improve focus outline for keyboard users
        function handleFirstTab(e) {
            if (e.key === 'Tab') {
                document.documentElement.classList.add('user-is-tabbing');
                window.removeEventListener('keydown', handleFirstTab);
            }
        }
        window.addEventListener('keydown', handleFirstTab);
    })();
</script>

</body>
</html>

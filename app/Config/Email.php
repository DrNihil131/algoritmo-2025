<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * Correo del remitente. Debe ser el mismo que usarás en SMTP.
     * Ejemplo: 'tu_correo@gmail.com'
     *
     * @var string
     */
    public $fromEmail = 'ahernandeza50@miumg.edu.gt';

    /**
     * Nombre que se mostrará como remitente en los correos.
     *
     * @var string
     */
    public $fromName = 'Sistema de Tareas';

    /**
     * Destinatarios por defecto (puedes dejar vacío si se define dinámicamente)
     *
     * @var string
     */
    public $recipients = '';

    /**
     * Nombre del “user agent” de CodeIgniter
     *
     * @var string
     */
    public $userAgent = 'CodeIgniter';

    /**
     * Protocolo de envío: mail, sendmail o smtp
     *
     * @var string
     */
    public $protocol = 'smtp';

    /**
     * Servidor SMTP (Gmail en este caso)
     *
     * @var string
     */
    public $SMTPHost = 'smtp.gmail.com';

    /**
     * Usuario SMTP (correo desde el cual se enviarán emails)
     *
     * @var string
     */
    public $SMTPUser = 'ahernandeza50@miumg.edu.gt';

    /**
     * Contraseña SMTP o App Password de Gmail
     *
     * @var string
     */
    public $SMTPPass = 'askg ydwu lgql zexj'; // ⚠️ Usa tu App Password real de Gmail

    /**
     * Puerto SMTP: 587 (TLS) o 465 (SSL)
     *
     * @var int
     */
    public $SMTPPort = 587;

    /**
     * Tiempo máximo de espera de conexión
     *
     * @var int
     */
    public $SMTPTimeout = 10;

    /**
     * Mantener conexión viva
     *
     * @var bool
     */
    public $SMTPKeepAlive = false;

    /**
     * Tipo de cifrado
     *
     * @var string
     */
    public $SMTPCrypto = 'tls';

    /**
     * Tipo de correo: text o html
     *
     * @var string
     */
    public $mailType = 'html';

    /**
     * Charset
     *
     * @var string
     */
    public $charset = 'UTF-8';

    /**
     * Saltos de línea
     */
    public $CRLF = "\r\n";
    public $newline = "\r\n";

    /**
     * Validar correos electrónicos antes de enviar
     *
     * @var bool
     */
    public $validate = true;

    /**
     * Prioridad del correo
     *
     * @var int
     */
    public $priority = 3;

    /**
     * Ajustes opcionales
     */
    public $wordWrap = true;
    public $wrapChars = 76;
    public $BCCBatchMode = false;
    public $BCCBatchSize = 200;
    public $DSN = false;
}

<?php
function connect()
{
    $host = getenv('PDF_DB_HOST') ?: 'localhost';
    $user = getenv('PDF_DB_USER') ?: 'root';
    $password = getenv('PDF_DB_PASSWORD') ?: '';
    $database = getenv('PDF_DB_NAME') ?: 'php_jspdf';

    return new mysqli($host, $user, $password, $database);
}

<?php
namespace App\Services;

use RuntimeException;
use ZipArchive;

/**
 * Lector XLSX limitado al formato oficial del consolidado de capacitaciones.
 * No interpreta fórmulas, macros ni datos externos. Lee únicamente Hoja1.
 * Requiere ext-zip y ext-simplexml (usuales en PHP 8.2).
 */
class LectorConsolidadoXlsx
{
    public function leer(string $archivo): array
    {
        if (!class_exists(ZipArchive::class) || !function_exists('simplexml_load_string')) {
            throw new RuntimeException('PHP necesita las extensiones ZIP y SimpleXML para importar Excel.');
        }
        $zip = new ZipArchive();
        if ($zip->open($archivo) !== true) throw new RuntimeException('No se pudo abrir el archivo XLSX.');
        try {
            $datos = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($datos === false || strlen($datos) > 25000000) {
                throw new RuntimeException('La primera hoja de Excel es inválida o supera el tamaño admitido.');
            }
            $strings = [];
            $xmlStrings = $zip->getFromName('xl/sharedStrings.xml');
            if ($xmlStrings !== false) {
                if (strlen($xmlStrings) > 25000000) throw new RuntimeException('El archivo contiene demasiados textos.');
                $xml = simplexml_load_string($xmlStrings, 'SimpleXMLElement', LIBXML_NONET);
                if (!$xml) throw new RuntimeException('No se pudieron leer los textos de Excel.');
                foreach ($xml->si as $item) {
                    $texto = (string) $item->t;
                    foreach ($item->r as $parte) $texto .= (string) $parte->t;
                    $strings[] = $texto;
                }
            }
            $xml = simplexml_load_string($datos, 'SimpleXMLElement', LIBXML_NONET);
            if (!$xml) throw new RuntimeException('La hoja principal del Excel no es válida.');
            $filas = [];
            foreach ($xml->sheetData->row as $fila) {
                $numero = (int) $fila['r'];
                if ($numero > 20000) throw new RuntimeException('Límite de 20.000 filas excedido.');
                $columnas = array_fill(0, 19, null);
                foreach ($fila->c as $celda) {
                    preg_match('/^[A-Z]+/', (string) $celda['r'], $m);
                    $letras = $m[0] ?? '';
                    $indice = 0;
                    foreach (str_split($letras) as $letra) $indice = $indice * 26 + ord($letra) - 64;
                    $indice--;
                    if ($indice < 0 || $indice > 18) continue;
                    $tipo = (string) $celda['t'];
                    if ($tipo === 'inlineStr') $valor = (string) $celda->is->t;
                    elseif ($tipo === 's') $valor = $strings[(int) $celda->v] ?? '';
                    else $valor = (string) $celda->v;
                    $columnas[$indice] = trim((string) $valor);
                }
                $filas[$numero] = $columnas;
            }
            $encabezados = ['NOMBRE DEL CURSO','FECHA INICIO','FECHA TERMINO','TIPO','CIUDAD','PARTICIPANTES','RUT','SEXO','T. CONT','ESCALAFON','DIRECCIÓN','CERTIFICADOS','ASISTIERON','N° DE FUNC.','MES','N° DE HRS PEDAGOGICAS','VALOR POR PERSONA','VALOR TOTAL','EMPRESA'];
            $actuales = array_map(static fn ($v) => mb_strtoupper(trim((string)$v), 'UTF-8'), $filas[1] ?? []);
            if ($actuales !== $encabezados) {
                throw new RuntimeException('Las 19 columnas del Excel no coinciden con la plantilla del consolidado municipal.');
            }
            unset($filas[1]);
            return $filas;
        } finally {
            $zip->close();
        }
    }
}

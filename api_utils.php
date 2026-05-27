<?php

/**
 * Realiza una petición GET a un servicio web y devuelve los datos decodificados
 * 
 * @param string $url URL del servicio web
 * @return array|null Array con los datos decodificados o null si hay error
 */
function obtenerDatos($url) {
    try {
        $respuesta = file_get_contents($url);
        
        if ($respuesta === false) {
            return null;
        }
        
        $datos = json_decode($respuesta, true);
        return $datos;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Formatea el nombre de una ciudad para mostrar en la página
 * 
 * @param string $ciudad Nombre de la ciudad
 * @return string Ciudad formateada con primera letra mayúscula
 */
function formatearCiudad($ciudad) {
    return ucfirst(strtolower($ciudad));
}

/**
 * Formatea el nombre de una empresa para mostrar en la página
 * 
 * @param string $empresa Nombre de la empresa
 * @return string Empresa formateada
 */
function formatearEmpresa($empresa) {
    return $empresa;
}

<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Asistente IA';
$string['aiassistant'] = 'Asistente IA';
$string['aiassistant:addinstance'] = 'Añadir un nuevo bloque de Asistente IA';
$string['aiassistant:myaddinstance'] = 'Añadir un nuevo bloque de Asistente IA al Dashboard';
$string['aiassistant:use'] = 'Usar Asistente IA';

// Contenido del bloque
$string['clickfab'] = 'Haz clic en el botón flotante para abrir el Asistente IA';

// Configuración
$string['enabled'] = 'Activar Asistente IA';
$string['enabled_desc'] = 'Activar o desactivar el asistente de IA globalmente';
$string['api_base_url'] = 'URL Base de la API';
$string['api_base_url_desc'] = 'La URL base para el endpoint de la API de IA';
$string['api_key'] = 'Clave API';
$string['api_key_desc'] = 'Su clave API para autenticación';
$string['default_model'] = 'Modelo Predeterminado';
$string['default_model_desc'] = 'El modelo de IA predeterminado a usar (ej: gpt-4o-mini)';
$string['temperature'] = 'Temperatura';
$string['temperature_desc'] = 'Controla la aleatoriedad (0.0-2.0)';
$string['max_tokens'] = 'Tokens Máximos';
$string['max_tokens_desc'] = 'Número máximo de tokens en la respuesta';
$string['rate_limit'] = 'Límite de Tasa';
$string['rate_limit_desc'] = 'Número máximo de solicitudes por usuario por hora';
$string['allow_course_context'] = 'Permitir Contexto del Curso';
$string['allow_course_context_desc'] = 'Permitir que el asistente acceda a información del curso';
$string['save_conversations'] = 'Guardar Conversaciones';
$string['save_conversations_desc'] = 'Guardar el historial de conversaciones en la base de datos';
$string['enable_logging'] = 'Activar Registro';
$string['enable_logging_desc'] = 'Registrar todas las llamadas a la API de IA para análisis';

// Cadenas de interfaz
$string['typequestion'] = 'Escribe tu pregunta...';
$string['send'] = 'Enviar';
$string['close'] = 'Cerrar';
$string['includecontext'] = 'Incluir contexto del curso';
$string['thinking'] = 'Pensando...';
$string['error'] = 'Error';
$string['newchat'] = 'Nueva Conversación';
$string['tokensused'] = 'Tokens: {$a}';
$string['welcomemessage'] = '¡Hola! ¿En qué puedo ayudarte?';
// Errores
$string['apiconfigmissing'] = 'Falta la configuración de la API. Por favor contacte a su administrador.';
$string['ratelimitexceeded'] = 'Has excedido el límite de solicitudes. Por favor intenta más tarde.';
$string['networkerror'] = 'Error de red. Por favor verifica tu conexión e intenta nuevamente.';
$string['plugindisabled'] = 'El Asistente IA está actualmente deshabilitado.';

// Privacidad
$string['privacy:metadata:block_aiassistant_logs'] = 'Registros de uso del asistente de IA';
$string['privacy:metadata:block_aiassistant_logs:userid'] = 'El ID del usuario';
$string['privacy:metadata:block_aiassistant_logs:courseid'] = 'El ID del curso';
$string['privacy:metadata:block_aiassistant_logs:tokens_in'] = 'Tokens de entrada usados';
$string['privacy:metadata:block_aiassistant_logs:tokens_out'] = 'Tokens de salida generados';
$string['privacy:metadata:block_aiassistant_logs:duration_ms'] = 'Duración de la solicitud';
$string['privacy:metadata:block_aiassistant_logs:model'] = 'Modelo de IA usado';
$string['privacy:metadata:block_aiassistant_logs:timecreated'] = 'Cuándo se hizo la solicitud';

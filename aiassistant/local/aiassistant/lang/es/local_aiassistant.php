<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Asistente IA';
$string['aiassistant'] = 'Asistente IA';

// Configuración
$string['enabled'] = 'Activar Asistente IA';
$string['enabled_desc'] = 'Activar o desactivar el asistente de IA globalmente';
$string['api_base_url'] = 'URL Base de la API';
$string['api_base_url_desc'] = 'La URL base para el endpoint de la API de IA (ej: https://api.openai.com/v1/chat/completions)';
$string['api_key'] = 'Clave API';
$string['api_key_desc'] = 'Su clave API para autenticación';
$string['default_model'] = 'Modelo Predeterminado';
$string['default_model_desc'] = 'El modelo de IA predeterminado a usar (ej: gpt-4o-mini)';
$string['temperature'] = 'Temperatura';
$string['temperature_desc'] = 'Controla la aleatoriedad (0.0-2.0). Valores más bajos hacen la salida más enfocada y determinística';
$string['max_tokens'] = 'Tokens Máximos';
$string['max_tokens_desc'] = 'Número máximo de tokens en la respuesta';
$string['rate_limit'] = 'Límite de Tasa';
$string['rate_limit_desc'] = 'Número máximo de solicitudes por usuario por ventana de tiempo';
$string['rate_limit_window'] = 'Ventana de Límite de Tasa';
$string['rate_limit_window_desc'] = 'Ventana de tiempo en horas para el límite de tasa';
$string['minimum_role'] = 'Rol Mínimo';
$string['minimum_role_desc'] = 'Rol mínimo requerido para usar el asistente de IA';
$string['allow_course_context'] = 'Permitir Contexto del Curso';
$string['allow_course_context_desc'] = 'Permitir que el asistente acceda a información del curso cuando el usuario lo habilite';
$string['save_conversations'] = 'Guardar Conversaciones';
$string['save_conversations_desc'] = 'Guardar el historial de conversaciones en la base de datos';
$string['enable_logging'] = 'Activar Registro';
$string['enable_logging_desc'] = 'Registrar todas las llamadas a la API de IA para análisis y monitoreo';
$string['log_retention_days'] = 'Días de Retención de Registros';
$string['log_retention_days_desc'] = 'Número de días para mantener los registros antes de su eliminación automática';
$string['excluded_courses'] = 'Cursos Excluidos';
$string['excluded_courses_desc'] = 'Lista de IDs de cursos separados por comas donde el asistente no debe aparecer';
$string['timeout'] = 'Tiempo de Espera de API';
$string['timeout_desc'] = 'Tiempo máximo en segundos para esperar respuesta de la API';

// Cadenas de interfaz
$string['typequestion'] = 'Escribe tu pregunta...';
$string['send'] = 'Enviar';
$string['close'] = 'Cerrar';
$string['includecontext'] = 'Incluir contexto del curso';
$string['thinking'] = 'Pensando...';
$string['error'] = 'Error';
$string['retry'] = 'Reintentar';
$string['newchat'] = 'Nueva Conversación';
$string['tokensused'] = 'Tokens: {$a}';

// Errores
$string['apiconfigmissing'] = 'Falta la configuración de la API. Por favor contacte a su administrador.';
$string['ratelimitexceeded'] = 'Has excedido el límite de solicitudes. Por favor intenta más tarde.';
$string['networkerror'] = 'Error de red. Por favor verifica tu conexión e intenta nuevamente.';
$string['apierror'] = 'Error de API: {$a}';

// Capacidades
$string['aiassistant:use'] = 'Usar Asistente IA';
$string['aiassistant:viewreports'] = 'Ver reportes del Asistente IA';

// Privacidad
$string['privacy:metadata:logs'] = 'Registros de uso del asistente de IA';
$string['privacy:metadata:logs:userid'] = 'El ID del usuario que hizo la solicitud';
$string['privacy:metadata:logs:courseid'] = 'El ID del contexto del curso';
$string['privacy:metadata:logs:tokens_in'] = 'Número de tokens de entrada usados';
$string['privacy:metadata:logs:tokens_out'] = 'Número de tokens de salida generados';
$string['privacy:metadata:logs:duration_ms'] = 'Duración de la solicitud en milisegundos';
$string['privacy:metadata:logs:model'] = 'Modelo de IA usado';
$string['privacy:metadata:logs:timecreated'] = 'Cuándo se hizo la solicitud';

$string['privacy:metadata:conversations'] = 'Conversaciones guardadas con el asistente de IA';
$string['privacy:metadata:conversations:userid'] = 'El ID del usuario propietario de la conversación';
$string['privacy:metadata:conversations:courseid'] = 'El ID del contexto del curso';
$string['privacy:metadata:conversations:messages'] = 'Los mensajes de la conversación';
$string['privacy:metadata:conversations:timecreated'] = 'Cuándo se creó la conversación';
$string['privacy:metadata:conversations:timemodified'] = 'Cuándo se modificó la conversación por última vez';

$string['privacy:metadata:rate'] = 'Datos de limitación de tasa';
$string['privacy:metadata:rate:userid'] = 'El ID del usuario';
$string['privacy:metadata:rate:requests'] = 'Número de solicitudes en la ventana actual';
$string['privacy:metadata:rate:window_start'] = 'Tiempo de inicio de la ventana de límite de tasa actual';

$string['privacy:metadata:aiapi'] = 'Mensajes enviados a la API externa de IA';
$string['privacy:metadata:aiapi:messages'] = 'Mensajes del usuario y respuestas de IA';
$string['privacy:metadata:aiapi:userid'] = 'Identificación del usuario para contexto';

$string['privacy:path:logs'] = 'Registros del Asistente IA';
$string['privacy:path:conversations'] = 'Conversaciones del Asistente IA';

// Tareas
$string['task_cleanup_logs'] = 'Limpiar registros antiguos del Asistente IA';
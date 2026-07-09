# 🤖 AI Assistant for Moodle

Un plugin de Moodle que integra un asistente de IA accesible globalmente mediante un botón flotante (FAB) que abre un panel lateral moderno para interacciones Q&A.

## ✨ Características

- 🎨 **Interfaz moderna**: FAB flotante y panel lateral (slide-over) con diseño responsive
- 🤖 **Integración con APIs de IA**: Compatible con OpenAI, Claude, y APIs compatibles
- 🌍 **Multiidioma**: Soporte completo para español e inglés (i18n)
- 🔒 **Seguridad robusta**: Capabilities, rate limiting, validación de datos
- 📊 **Contexto inteligente**: Envía información del curso, usuario y rol
- 🎨 **Tema adaptativo**: Modo claro/oscuro según preferencias del sistema
- 📝 **Markdown**: Soporte completo para formato de respuestas (listas, código, enlaces)
- 🔐 **Privacidad**: Cumple con GDPR mediante Privacy API de Moodle
- 📈 **Analytics**: Logs detallados de uso y consumo de tokens
- ⚡ **Rate Limiting**: Control de uso por usuario con ventanas configurables

## 📋 Requisitos

- Moodle 4.1 o superior
- PHP 8.1+
- Acceso a una API de IA (OpenAI, Claude, etc.)
- MySQL/PostgreSQL

## 📦 Instalación

### Método 1: Git
```bash
cd /path/to/moodle/local
git clone https://github.com/TU_USUARIO/moodle-local_aiassistant.git aiassistant
```

### Método 2: Manual

1. Descarga el plugin
2. Extrae en `moodle/local/aiassistant`
3. Ve a **Administración del sitio → Notificaciones**
4. Sigue el proceso de instalación

## ⚙️ Configuración

1. Ve a **Administración del sitio → Plugins → Plugins locales → AI Assistant**
2. Configura:
   - ✅ **Enable AI Assistant**: Sí
   - 🌐 **API Base URL**: `https://api.openai.com/v1/chat/completions`
   - 🔑 **API Key**: Tu API key
   - 🤖 **Default Model**: `gpt-4o-mini`
   - 🌡️ **Temperature**: `0.3`
   - 📊 **Max Tokens**: `800`
   - ⏱️ **Rate Limit**: `20` solicitudes por hora

## 🎯 Uso

1. El botón flotante 💬 aparece en la esquina inferior derecha
2. Haz clic para abrir el panel
3. Escribe tu pregunta
4. Opcionalmente activa "Incluir contexto del curso"
5. ¡Recibe respuestas inteligentes con formato Markdown!

## 🔐 Seguridad

- **Capabilities**: Control de acceso por roles
- **Rate Limiting**: Límite de solicitudes por usuario
- **Validación**: Sanitización de todos los inputs
- **Privacy API**: Cumplimiento GDPR completo

## 📊 Base de datos

El plugin crea 3 tablas:

- `mdl_local_aiassistant_rate` - Rate limiting
- `mdl_local_aiassistant_logs` - Logs de uso
- `mdl_local_aiassistant_conversations` - Conversaciones guardadas (opcional)

## 🛠️ Desarrollo

### Compilar AMD
```bash
php admin/cli/grunt.php amd
```

### Ejecutar tests
```bash
vendor/bin/phpunit local/aiassistant/tests/
```

### Purgar cachés
```bash
php admin/cli/purge_caches.php
```

## 📄 Licencia

GPLv3 - Ver archivo LICENSE

## 🤝 Contribuir

Las contribuciones son bienvenidas! Por favor:

1. Fork el proyecto
2. Crea tu rama (`git checkout -b feature/amazing-feature`)
3. Commit cambios (`git commit -m 'Add amazing feature'`)
4. Push (`git push origin feature/amazing-feature`)
5. Abre un Pull Request

## 📞 Soporte

- 🐛 [Issues](https://github.com/TU_USUARIO/moodle-local_aiassistant/issues)
- 📖 [Documentación completa](README.md)

## 👨‍💻 Autor

Desarrollado con ❤️ para la comunidad de Moodle

---

**¡Listo para revolucionar tu Moodle con IA!** 🚀
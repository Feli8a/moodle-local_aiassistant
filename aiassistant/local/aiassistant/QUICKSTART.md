# 🚀 Guía Rápida de Instalación - AI Assistant

## Instalación en 5 minutos

### 1. Descargar e instalar
```bash
cd /path/to/moodle/local
git clone [URL_DEL_REPO] aiassistant
# O descarga el ZIP y extrae en local/aiassistant
```

### 2. Actualizar Moodle

1. Accede como administrador
2. Moodle detectará el nuevo plugin automáticamente
3. Ve a **Site administration → Notifications**
4. Haz clic en **Upgrade Moodle database now**

### 3. Configurar API (obligatorio)

Ve a: **Site administration → Plugins → Local plugins → AI Assistant**

**Configuración mínima:**
```
✓ Enable AI Assistant: Sí
📍 API Base URL: https://api.openai.com/v1/chat/completions
🔑 API Key: sk-proj-... (tu API key)
🤖 Default Model: gpt-4o-mini
```

**¡Guarda los cambios!**

### 4. Purgar cachés
```bash
php admin/cli/purge_caches.php
```

O desde la interfaz: **Site administration → Development → Purge all caches**

### 5. Probar

1. Accede con cualquier usuario (student, teacher, etc.)
2. Ve a cualquier página del curso
3. Verás el botón flotante 💬 en la esquina inferior derecha
4. Haz clic y prueba haciendo una pregunta

---

## ⚙️ Configuración Recomendada

### Para OpenAI
```
API Base URL: https://api.openai.com/v1/chat/completions
API Key: sk-proj-xxxxxxxxxxxxx
Model: gpt-4o-mini
Temperature: 0.3
Max Tokens: 800
Rate Limit: 20 requests
Rate Limit Window: 1 hour
```

### Para Anthropic Claude
```
API Base URL: https://api.anthropic.com/v1/messages
API Key: sk-ant-xxxxxxxxxxxxx
Model: claude-3-5-sonnet-20241022
Temperature: 0.3
Max Tokens: 800
```

**Nota:** Claude requiere formato de API diferente. Necesitarás adaptar `classes/api/client.php`.

---

## 🐛 Troubleshooting Rápido

### El botón no aparece
```bash
# 1. Purgar cachés
php admin/cli/purge_caches.php

# 2. Verificar que está activado en settings
# 3. Verificar permisos del usuario
```

### Error "API configuration missing"

- Verifica que API URL y API Key están configurados
- Guarda los cambios en settings

### Error 401 Unauthorized

- Tu API key es inválida o expiró
- Genera una nueva key y actualízala

### Respuestas lentas

- Reduce `max_tokens` (ej: 500)
- Reduce `timeout` (ej: 20 segundos)
- Usa un modelo más rápido

---

## ✅ Checklist de instalación

- [ ] Plugin descargado en `local/aiassistant`
- [ ] Base de datos actualizada (3 tablas creadas)
- [ ] Configuración básica guardada (URL, Key, Model)
- [ ] Cachés purgados
- [ ] Botón flotante visible para usuarios
- [ ] Primera pregunta enviada exitosamente
- [ ] Sin errores en consola del navegador

---

## 📚 Recursos adicionales

- **README completo**: Ver `README.md` para documentación extensa
- **Moodle Docs**: https://docs.moodle.org/
- **OpenAI API**: https://platform.openai.com/docs

<?php
defined('MOODLE_INTERNAL') || die();

class block_aiassistant extends block_base {
    
    public function init() {
        $this->title = get_string('pluginname', 'block_aiassistant');
    }
    
    public function get_content() {
        global $OUTPUT, $PAGE, $USER;
        
        if ($this->content !== null) {
            return $this->content;
        }
        
        $this->content = new stdClass;
        $this->content->text = '';
        $this->content->footer = '';
        
        // Verificar que el plugin esté habilitado
        if (!get_config('block_aiassistant', 'enabled')) {
            $this->content->text = html_writer::div(
                '⚠️ ' . get_string('plugindisabled', 'block_aiassistant'),
                'alert alert-warning text-center p-3'
            );
            return $this->content;
        }
        
        // Inyectar CSS
        $PAGE->requires->css('/blocks/aiassistant/styles.css');
        
        // Configuración para JavaScript
        $config = [
            'userid' => $USER->id,
            'courseid' => $PAGE->course->id ?? 0,
            'allowcoursecontext' => get_config('block_aiassistant', 'allow_course_context'),
            'saveconversations' => get_config('block_aiassistant', 'save_conversations'),
            'blockid' => $this->instance->id
        ];
        
        // Inyectar JavaScript inline
$PAGE->requires->js('/blocks/aiassistant/chat_inline.js');

// Pasar configuración
$PAGE->requires->js_init_code("
    window.BlockAIAssistantConfig = " . json_encode($config) . ";
    if (window.BlockAIAssistant) {
        window.BlockAIAssistant.init(window.BlockAIAssistantConfig);
    }
");
        // Renderizar el chat integrado
        $this->content->text = $this->render_chat_interface();
        
        return $this->content;
    }
    
    private function render_chat_interface() {
        $html = '';
        
        // Info bar con tokens y botón nuevo chat
        $html .= html_writer::start_div('ai-block-info');
        $html .= html_writer::tag('span', 'Tokens: 0', ['id' => 'ai-block-token-counter']);
        $html .= html_writer::tag('button', '🔄 ' . get_string('newchat', 'block_aiassistant'), [
            'class' => 'ai-block-btn-new',
            'id' => 'ai-block-new-chat'
        ]);
        $html .= html_writer::end_div();
        
        // Área de mensajes
        $html .= html_writer::start_div('ai-block-messages', ['id' => 'ai-block-messages']);
        $html .= $this->render_welcome_message();
        $html .= html_writer::end_div();
        
        // Área de input
        $html .= html_writer::start_div('ai-block-input-wrapper');
        
        // Toggle contexto
        if (get_config('block_aiassistant', 'allow_course_context')) {
            $html .= html_writer::start_div('ai-block-context-toggle');
            $html .= html_writer::start_tag('label');
            $html .= html_writer::empty_tag('input', [
                'type' => 'checkbox',
                'id' => 'ai-block-context-toggle'
            ]);
            $html .= ' ' . get_string('includecontext', 'block_aiassistant');
            $html .= html_writer::end_tag('label');
            $html .= html_writer::end_div();
        }
        
        // Input y botón enviar
        $html .= html_writer::start_div('ai-block-input');
        $html .= html_writer::tag('textarea', '', [
            'id' => 'ai-block-textarea',
            'class' => 'ai-block-textarea',
            'placeholder' => get_string('typequestion', 'block_aiassistant'),
            'rows' => 1
        ]);
        $html .= html_writer::tag('button', '➤', [
            'class' => 'ai-block-send',
            'id' => 'ai-block-send-btn'
        ]);
        $html .= html_writer::end_div();
        
        $html .= html_writer::end_div();
        
        return $html;
    }
    private function render_welcome_message() {
    global $OUTPUT;
    
    $html = html_writer::start_div('ai-block-welcome');
    
    // Usar imagen en lugar de emoji
    $iconurl = new moodle_url('/blocks/aiassistant/pix/icon.ico');
    $html .= html_writer::empty_tag('img', [
        'src' => $iconurl->out(),
        'alt' => 'AI Assistant',
        'class' => 'ai-block-icon',
        'width' => '48',
        'height' => '48'
    ]);
    
    $html .= html_writer::tag('p', '¡Hola! ¿En qué puedo ayudarte?');
    $html .= html_writer::end_div();
    return $html;
}
    // private function render_welcome_message() {
       // $html = html_writer::start_div('ai-block-welcome');
        //$html .= '🤖';
        //$html .= html_writer::tag('p', '¡Hola! ¿En qué puedo ayudarte?'); // ('p', get_string('welcomemessage', 'block_aiassistant'));
        //$html .= html_writer::end_div();
        //return $html;
    //}
    
    public function applicable_formats() {
        return [
            'all' => true,
            'site' => true,
            'course' => true,
            'my' => true
        ];
    }
    
    public function instance_allow_multiple() {
        return false;
    }
    
    public function has_config() {
        return true;
    }
    
    public function hide_header() {
        return false;
    }
}
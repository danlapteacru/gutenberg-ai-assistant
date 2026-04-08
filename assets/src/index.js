import { registerPlugin } from '@wordpress/plugins';
import AiAssistantSidebar from './sidebar';
import './style.scss';

registerPlugin('ai-editor-assistant', {
    render: AiAssistantSidebar,
});

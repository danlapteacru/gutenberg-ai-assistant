import apiFetch from '@wordpress/api-fetch';

export function runAssist({ action, text, tone }) {
    return apiFetch({
        path: '/ai-editor-assistant/v1/assist',
        method: 'POST',
        data: { action, text, tone },
    });
}

export function getUsage() {
    return apiFetch({
        path: '/ai-editor-assistant/v1/usage',
    });
}

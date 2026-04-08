import { useState } from '@wordpress/element';
import { PluginSidebar } from '@wordpress/editor';
import { PanelBody, Notice } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { starFilled } from '@wordpress/icons';

import ActionPanel from './components/ActionPanel';
import ResultPreview from './components/ResultPreview';
import UsageMeter from './components/UsageMeter';
import { runAssist } from './api';

export default function AiAssistantSidebar() {
    const [isLoading, setIsLoading] = useState(false);
    const [result, setResult] = useState(null);
    const [lastScope, setLastScope] = useState('selection');
    const [error, setError] = useState(null);

    const handleRun = async ({ action, text, tone, scope }) => {
        setIsLoading(true);
        setError(null);
        setResult(null);
        setLastScope(scope);

        try {
            const response = await runAssist({ action, text, tone });
            setResult(response.result);
        } catch (err) {
            setError(err.message || __('An error occurred.', 'ai-editor-assistant'));
        } finally {
            setIsLoading(false);
        }
    };

    return (
        <PluginSidebar
            name="ai-editor-assistant"
            title={__('AI Assistant', 'ai-editor-assistant')}
            icon={starFilled}
        >
            <PanelBody>
                {error && (
                    <Notice status="error" isDismissible onDismiss={() => setError(null)}>
                        {error}
                    </Notice>
                )}

                <ActionPanel onRun={handleRun} isLoading={isLoading} />

                <ResultPreview
                    result={result}
                    scope={lastScope}
                    onClear={() => setResult(null)}
                />
            </PanelBody>

            <PanelBody title={__('Usage', 'ai-editor-assistant')} initialOpen={false}>
                <UsageMeter />
            </PanelBody>
        </PluginSidebar>
    );
}

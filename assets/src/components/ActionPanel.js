import { useState } from '@wordpress/element';
import {
    Button,
    RadioControl,
    SelectControl,
    Spinner,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

const ACTIONS = [
    { label: __('Rewrite', 'ai-editor-assistant'), value: 'rewrite' },
    { label: __('Summarize', 'ai-editor-assistant'), value: 'summarize' },
    { label: __('Expand', 'ai-editor-assistant'), value: 'expand' },
    { label: __('Shift Tone', 'ai-editor-assistant'), value: 'tone' },
];

const TONES = [
    { label: __('Professional', 'ai-editor-assistant'), value: 'professional' },
    { label: __('Casual', 'ai-editor-assistant'), value: 'casual' },
    { label: __('Friendly', 'ai-editor-assistant'), value: 'friendly' },
    { label: __('Formal', 'ai-editor-assistant'), value: 'formal' },
];

export default function ActionPanel({ onRun, isLoading }) {
    const [action, setAction] = useState('rewrite');
    const [tone, setTone] = useState('professional');
    const [scope, setScope] = useState('selection');

    const selectedText = useSelect((select) => {
        const { getSelectedBlock } = select('core/block-editor');
        const block = getSelectedBlock();
        if (!block) return '';

        const { getSelectionStart, getSelectionEnd } = select('core/block-editor');
        const start = getSelectionStart();
        const end = getSelectionEnd();

        if (start.clientId && start.offset !== end.offset) {
            const content = block.attributes?.content || '';
            return content.substring(start.offset, end.offset);
        }
        return '';
    }, []);

    const postContent = useSelect((select) => {
        return select('core/editor').getEditedPostContent();
    }, []);

    const handleRun = () => {
        const text = scope === 'selection' && selectedText ? selectedText : postContent;
        onRun({ action, text, tone: action === 'tone' ? tone : undefined, scope });
    };

    const hasText = scope === 'selection' ? !!selectedText : !!postContent;

    return (
        <div className="ai-assistant-action-panel">
            <RadioControl
                label={__('Action', 'ai-editor-assistant')}
                selected={action}
                options={ACTIONS}
                onChange={setAction}
            />

            {action === 'tone' && (
                <SelectControl
                    label={__('Tone', 'ai-editor-assistant')}
                    value={tone}
                    options={TONES}
                    onChange={setTone}
                />
            )}

            <RadioControl
                label={__('Scope', 'ai-editor-assistant')}
                selected={scope}
                options={[
                    {
                        label: __('Selected text', 'ai-editor-assistant'),
                        value: 'selection',
                    },
                    {
                        label: __('Full post', 'ai-editor-assistant'),
                        value: 'full',
                    },
                ]}
                onChange={setScope}
            />

            <Button
                variant="primary"
                onClick={handleRun}
                disabled={isLoading || !hasText}
                className="ai-assistant-run-button"
            >
                {isLoading ? (
                    <>
                        <Spinner /> {__('Processing...', 'ai-editor-assistant')}
                    </>
                ) : (
                    __('Run', 'ai-editor-assistant')
                )}
            </Button>
        </div>
    );
}

import { Button } from '@wordpress/components';
import { useDispatch } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { createBlock } from '@wordpress/blocks';

export default function ResultPreview({ result, scope, onClear }) {
    const { editPost } = useDispatch('core/editor');
    const { insertBlock } = useDispatch('core/block-editor');

    if (!result) return null;

    const handleReplace = () => {
        if (scope === 'full') {
            editPost({ content: result });
        }
        onClear();
    };

    const handleInsertBelow = () => {
        const block = createBlock('core/paragraph', {
            content: result,
        });
        insertBlock(block);
        onClear();
    };

    return (
        <div className="ai-assistant-result-preview">
            <h3>{__('Result', 'ai-editor-assistant')}</h3>
            <div className="ai-assistant-result-text">{result}</div>
            <div className="ai-assistant-result-actions">
                <Button variant="primary" onClick={handleReplace}>
                    {scope === 'full'
                        ? __('Replace post content', 'ai-editor-assistant')
                        : __('Replace selection', 'ai-editor-assistant')}
                </Button>
                <Button variant="secondary" onClick={handleInsertBelow}>
                    {__('Insert below', 'ai-editor-assistant')}
                </Button>
                <Button variant="tertiary" onClick={onClear}>
                    {__('Dismiss', 'ai-editor-assistant')}
                </Button>
            </div>
        </div>
    );
}

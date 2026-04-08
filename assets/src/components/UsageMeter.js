import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { getUsage } from '../api';

export default function UsageMeter() {
    const [usage, setUsage] = useState(null);

    const fetchUsage = () => {
        getUsage().then(setUsage).catch(() => {});
    };

    useEffect(() => {
        fetchUsage();
        const interval = setInterval(fetchUsage, 60000);
        return () => clearInterval(interval);
    }, []);

    if (!usage) return null;

    const percentage = Math.round((usage.used / usage.limit) * 100);

    return (
        <div className="ai-assistant-usage-meter">
            <div className="ai-assistant-usage-label">
                {__('Usage this hour:', 'ai-editor-assistant')}{' '}
                <strong>
                    {usage.used} / {usage.limit}
                </strong>
            </div>
            <div className="ai-assistant-usage-bar">
                <div
                    className="ai-assistant-usage-bar-fill"
                    style={{ width: `${Math.min(percentage, 100)}%` }}
                />
            </div>
        </div>
    );
}

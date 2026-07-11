import React from 'react';
import classNames from 'classnames';

interface AlertProps {
    type: 'warning' | 'danger';
    className?: string;
    children: React.ReactNode;
}

// SVG الخاصة بك
const CustomDangerIcon = () => (
    <svg width="26" height="26" fill="none" viewBox="0 1 17 17">
        <polygon points="2,13 8,2 14,13" fill="#ff5555" />
        <rect x="7.6" y="6" width="0.8" rx="0.4" fill="white" height="3.6" />
        <circle cx="8" cy="11.2" r="0.7" fill="white" />
    </svg>
);

// أيقونة تحذير (مشابهة لكن بألوان مختلفة)
const CustomWarningIcon = () => (
    <svg width="26" height="26" fill="none" viewBox="0 1 17 17">
        <polygon points="2,13 8,2 14,13" fill="#ffcc00" />
        <rect x="7.6" y="6" width="0.8" rx="0.4" fill="white" height="3.6" />
        <circle cx="8" cy="11.2" r="0.7" fill="white" />
    </svg>
);

export default ({ type, className, children }: AlertProps) => {
    return (
        <div
            className={classNames(
                'flex items-center border-l-8 text-gray-50 rounded-md shadow px-4 py-3',
                {
                    ['border-red-500 bg-red-500/25']: type === 'danger',
                    ['border-yellow-500 bg-yellow-500/25']: type === 'warning',
                },
                className
            )}
        >
            {type === 'danger' ? (
                <CustomDangerIcon />
            ) : (
                <CustomWarningIcon />
            )}
            {children}
        </div>
    );
};
import React, { Suspense } from 'react';
import styled, { css, keyframes } from 'styled-components/macro';
import tw from 'twin.macro';
import ErrorBoundary from '@/components/elements/ErrorBoundary';

export type SpinnerSize = 'small' | 'base' | 'large';

interface Props {
    size?: SpinnerSize;
    centered?: boolean;
    isBlue?: boolean;
}

interface Spinner extends React.FC<Props> {
    Size: Record<'SMALL' | 'BASE' | 'LARGE', SpinnerSize>;
    Suspense: React.FC<Props>;
}

// ===== SVG Spinner الخاص بك =====
const SpinnerSVG = () => (
    <svg className="loader-circle" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <circle cx="50" cy="50" r="28" />
    </svg>
);

// ===== CSS Animation =====
const spinDanmickal = keyframes`
    100% { transform: rotate(360deg); }
`;

const morphDanmickal = keyframes`
    0% { stroke-dasharray: 1.8942, 185; stroke-dashoffset: 0; }
    50% { stroke-dasharray: 90, 185; stroke-dashoffset: -99; }
    100% { stroke-dasharray: 90, 185; stroke-dashoffset: -124; }
`;

// ===== Styled Component =====
const SpinnerWrapper = styled.div<Props>`
    width: 100%;
    height: 100%;
    border-radius: 2px;
    animation: ${spinDanmickal} 0.8s linear infinite;

    ${(props) =>
        props.size === 'small'
            ? tw`w-4 h-4`
            : props.size === 'large'
            ? tw`w-16 h-16`
            : tw`w-8 h-8`};

    & circle {
        fill: none;
        stroke: ${(props) => (props.isBlue ? 'hsl(212, 92%, 43%)' : '#ffffff')};
        stroke-width: 6.5;
        stroke-linecap: round;
        animation: ${morphDanmickal} 1.65s ease-in-out infinite;
    }
`;

// ===== Spinner Component =====
const Spinner: Spinner = ({ centered, ...props }) =>
    centered ? (
        <div css={[tw`flex justify-center items-center`, props.size === 'large' ? tw`m-20` : tw`m-6`]}>
            <SpinnerWrapper {...props}>
                <SpinnerSVG />
            </SpinnerWrapper>
        </div>
    ) : (
        <SpinnerWrapper {...props}>
            <SpinnerSVG />
        </SpinnerWrapper>
    );

Spinner.displayName = 'Spinner';

Spinner.Size = {
    SMALL: 'small',
    BASE: 'base',
    LARGE: 'large',
};

Spinner.Suspense = ({ children, centered = true, size = Spinner.Size.LARGE, ...props }) => (
    <Suspense fallback={<Spinner centered={centered} size={size} {...props} />}>
        <ErrorBoundary>{children}</ErrorBoundary>
    </Suspense>
);
Spinner.Suspense.displayName = 'Spinner.Suspense';

export default Spinner;
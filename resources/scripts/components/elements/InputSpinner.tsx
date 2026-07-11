import React from 'react';
import Spinner from '@/components/elements/Spinner';
import Fade from '@/components/elements/Fade';
import tw from 'twin.macro';
import styled, { css, keyframes } from 'styled-components/macro';
import Select from '@/components/elements/Select';

// ===== C.a. Star Dynamickal Style =====
const spinDanmickal = keyframes`
    100% { transform: rotate(360deg); }
`;

const morphDanmickal = keyframes`
    0% { stroke-dasharray: 1.8942, 185; stroke-dashoffset: 0; }
    50% { stroke-dasharray: 90, 185; stroke-dashoffset: -99; }
    100% { stroke-dasharray: 90, 185; stroke-dashoffset: -124; }
`;

const LoaderCircle = styled.div`
    width: 40px;
    height: 40px;
    margin-bottom: 19px;
    display: flex;
    align-items: center;
    border-radius: 5px;
    justify-content: center;

    & svg {
        width: 100%;
        height: 100%;
        border-radius: 2px;
        animation: ${spinDanmickal} 0.8s linear infinite;
    }

    & circle {
        fill: none;
        stroke: #fff;
        stroke-width: 6.5;
        border-radius: 2px;
        stroke-linecap: round;
        animation: ${morphDanmickal} 1.65s ease-in-out infinite;
    }
`;

const Container = styled.div<{ visible?: boolean }>`
    ${tw`relative`};

    ${(props) =>
        props.visible &&
        css`
            & ${Select} {
                background-image: none;
            }
        `};
`;

const InputSpinner = ({ visible, children }: { visible: boolean; children: React.ReactNode }) => (
    <Container visible={visible}>
        <Fade appear unmountOnExit in={visible} timeout={150}>
            <div css={tw`absolute right-0 h-full flex items-center justify-end pr-3`}>
                <LoaderCircle>
                    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="28" />
                    </svg>
                </LoaderCircle>
            </div>
        </Fade>
        {children}
    </Container>
);

export default InputSpinner;
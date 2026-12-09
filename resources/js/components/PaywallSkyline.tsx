interface PaywallSkylineProps {
    className?: string;
    fit?: 'meet' | 'slice';
}

const STARS: ReadonlyArray<[number, number, number, number]> = [
    [34, 26, 1.4, 0],
    [78, 52, 1, 1.2],
    [120, 18, 1.2, 2.1],
    [168, 44, 0.9, 0.6],
    [212, 14, 1.3, 1.7],
    [262, 38, 1, 2.6],
    [300, 22, 1.1, 0.3],
    [404, 66, 1, 1.4],
    [446, 30, 1.3, 2.3],
    [24, 84, 0.9, 1.9],
];

const WINDOW_COLUMNS = [176, 200, 224, 248, 272, 296, 320];
const WINDOW_ROWS = [176, 198, 220];

const SKYLINE_CSS = `
.pw-star{animation:pw-twinkle 3.2s ease-in-out infinite}
.pw-moon-glow{animation:pw-glow 5s ease-in-out infinite;transform-origin:396px 58px}
.pw-window{animation:pw-light 6s ease-in-out infinite;opacity:.25}
.pw-cloud{animation:pw-drift 26s linear infinite}
.pw-beacon{animation:pw-blink 2.4s ease-in-out infinite}
@keyframes pw-twinkle{0%,100%{opacity:.25}50%{opacity:1}}
@keyframes pw-glow{0%,100%{opacity:.35;transform:scale(1)}50%{opacity:.6;transform:scale(1.12)}}
@keyframes pw-light{0%,12%{opacity:.22}20%,78%{opacity:1}86%,100%{opacity:.22}}
@keyframes pw-drift{from{transform:translateX(-140px)}to{transform:translateX(520px)}}
@keyframes pw-blink{0%,100%{opacity:.2}50%{opacity:1}}
@media (prefers-reduced-motion:reduce){.pw-star,.pw-moon-glow,.pw-window,.pw-cloud,.pw-beacon{animation:none}.pw-window{opacity:.9}.pw-star{opacity:.7}}
`;

function windowDelay(row: number, column: number): string {
    return `${((row * 7 + column * 3) % 11) * 0.45}s`;
}

export default function PaywallSkyline({ className = '', fit = 'meet' }: PaywallSkylineProps) {
    return (
        <svg viewBox="0 0 480 260" className={className} aria-hidden="true" focusable="false" preserveAspectRatio={`xMidYMax ${fit}`}>
            <defs>
                <radialGradient id="pw-moon" cx="0.5" cy="0.5" r="0.5">
                    <stop offset="0%" stopColor="#f3d79a" />
                    <stop offset="100%" stopColor="#c8a96a" />
                </radialGradient>
                <radialGradient id="pw-halo" cx="0.5" cy="0.5" r="0.5">
                    <stop offset="0%" stopColor="#c8a96a" stopOpacity="0.55" />
                    <stop offset="100%" stopColor="#c8a96a" stopOpacity="0" />
                </radialGradient>
                <linearGradient id="pw-far" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stopColor="#1d5a72" />
                    <stop offset="100%" stopColor="#123846" />
                </linearGradient>
                <linearGradient id="pw-near" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stopColor="#0d2a35" />
                    <stop offset="100%" stopColor="#0a222b" />
                </linearGradient>
                <linearGradient id="pw-window" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stopColor="#ffe2a3" />
                    <stop offset="100%" stopColor="#e9b866" />
                </linearGradient>
            </defs>
            <style>{SKYLINE_CSS}</style>

            {STARS.map(([x, y, r, delay]) => (
                <circle key={`${x}-${y}`} className="pw-star" cx={x} cy={y} r={r} fill="#fefefe" style={{ animationDelay: `${delay}s` }} />
            ))}

            <circle className="pw-moon-glow" cx="396" cy="58" r="46" fill="url(#pw-halo)" />
            <circle cx="396" cy="58" r="20" fill="url(#pw-moon)" />

            <g className="pw-cloud" opacity="0.18">
                <ellipse cx="60" cy="96" rx="46" ry="8" fill="#fefefe" />
                <ellipse cx="84" cy="90" rx="24" ry="8" fill="#fefefe" />
            </g>

            {/* Far skyline: Kingdom Centre, Al Faisaliah and towers */}
            <g fill="url(#pw-far)">
                <path d="M94 260V142Q94 98 100 58H104Q106 92 112 104Q118 92 120 58H124Q130 98 130 142V260Z" />
                <rect x="104" y="86" width="16" height="3" rx="1" />
                <path d="M300 260l14-120 14 120z" />
                <circle cx="314" cy="128" r="8" />
                <path d="M311 108h6v14h-6z" />
                <rect x="36" y="168" width="40" height="92" rx="2" />
                <rect x="140" y="150" width="30" height="110" rx="2" />
                <rect x="344" y="160" width="36" height="100" rx="2" />
                <rect x="392" y="138" width="44" height="122" rx="2" />
                <rect x="444" y="178" width="30" height="82" rx="2" />
            </g>
            <circle className="pw-beacon" cx="102" cy="56" r="1.8" fill="#ff8a6a" />
            <circle className="pw-beacon" cx="122" cy="56" r="1.8" fill="#ff8a6a" style={{ animationDelay: '0.6s' }} />
            <circle className="pw-beacon" cx="314" cy="104" r="1.8" fill="#ff8a6a" style={{ animationDelay: '1.2s' }} />

            {/* Near: low-rise residence with lit windows */}
            <g fill="url(#pw-near)">
                <rect x="160" y="160" width="180" height="100" rx="3" />
                <rect x="150" y="154" width="200" height="8" rx="2" />
                <rect x="20" y="206" width="120" height="54" rx="2" />
                <rect x="356" y="200" width="110" height="60" rx="2" />
            </g>
            {WINDOW_ROWS.map((y, row) =>
                WINDOW_COLUMNS.map((x, column) => (
                    <rect
                        key={`${x}-${y}`}
                        className="pw-window"
                        x={x}
                        y={y}
                        width="14"
                        height="14"
                        rx="1.5"
                        fill="url(#pw-window)"
                        style={{ animationDelay: windowDelay(row, column) }}
                    />
                )),
            )}
            {[34, 58, 82, 106].map((x, column) => (
                <rect
                    key={`left-${x}`}
                    className="pw-window"
                    x={x}
                    y="218"
                    width="12"
                    height="12"
                    rx="1.5"
                    fill="url(#pw-window)"
                    style={{ animationDelay: windowDelay(3, column) }}
                />
            ))}
            {[370, 394, 418, 442].map((x, column) => (
                <rect
                    key={`right-${x}`}
                    className="pw-window"
                    x={x}
                    y="214"
                    width="12"
                    height="12"
                    rx="1.5"
                    fill="url(#pw-window)"
                    style={{ animationDelay: windowDelay(4, column) }}
                />
            ))}
            <rect x="236" y="238" width="28" height="22" rx="2" fill="#c8a96a" />

            {/* Palms */}
            <g stroke="#0a222b" strokeWidth="3" strokeLinecap="round" fill="none">
                <path d="M146 260c2-18 2-34-2-48" />
                <path d="M354 260c-2-18-2-34 2-48" />
            </g>
            <g fill="#0a222b">
                <path d="M144 212c-10-6-22-6-30 0 9-1 18 0 30 4zM144 212c8-8 20-10 30-6-10 0-20 2-30 8zM144 212c-4-9-12-14-22-14 8 3 15 8 22 16zM144 212c4-9 12-13 22-12-8 2-15 6-22 14z" />
                <path d="M356 212c-10-6-22-6-30 0 9-1 18 0 30 4zM356 212c8-8 20-10 30-6-10 0-20 2-30 8zM356 212c-4-9-12-14-22-14 8 3 15 8 22 16zM356 212c4-9 12-13 22-12-8 2-15 6-22 14z" />
            </g>
            <rect x="0" y="256" width="480" height="4" fill="#0a222b" />
        </svg>
    );
}

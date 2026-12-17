import React from "react";
import { useCurrentFrame } from "remotion";

type Props = {
  kind: "man" | "woman";
  talking?: boolean;
  waving?: boolean;
  happy?: boolean;
  /** Visual height in px */
  height?: number;
  flip?: boolean;
  style?: React.CSSProperties;
  seed?: number;
};

/** Flat 2D character (original vector art) with idle bob, blinking, lip movement and waving. */
export const Person: React.FC<Props> = ({
  kind,
  talking = false,
  waving = false,
  happy = true,
  height = 520,
  flip = false,
  style,
  seed = 0,
}) => {
  const f = useCurrentFrame() + seed * 37;
  const bob = Math.sin(f / 14) * 4;
  const blinkPhase = (f + seed * 23) % 105;
  const eyeScale = blinkPhase < 4 ? 0.12 : 1;
  const mouthOpen = talking ? 3 + Math.abs(Math.sin(f * 0.55)) * 9 + Math.abs(Math.sin(f * 0.23)) * 3 : 0;
  const waveAngle = waving ? -130 + Math.sin(f / 4) * 22 : -8 + Math.sin(f / 20) * 3;

  const skin = kind === "man" ? "#e8b48a" : "#f1c6a0";
  const skinShade = kind === "man" ? "#d49a6e" : "#e2ad86";
  const shirt = kind === "man" ? "#2f6fe4" : "#0f9db8";
  const shirtDark = kind === "man" ? "#2459bd" : "#0b7d93";
  const hijab = "#f59e0b";
  const hijabDark = "#d97f06";

  return (
    <svg
      viewBox="0 0 300 440"
      style={{ height, width: (height * 300) / 440, overflow: "visible", scale: flip ? "-1 1" : undefined, ...style }}
    >
      <g transform={`translate(0 ${bob})`}>
        {/* shadow */}
        <ellipse cx="150" cy={432 - bob} rx="95" ry="10" fill="rgba(0,0,0,0.25)" />
        {/* body */}
        <path d="M60 440 C60 330 90 290 150 290 C210 290 240 330 240 440 Z" fill={shirt} />
        <path d="M150 290 L135 330 L150 345 L165 330 Z" fill={kind === "man" ? "#fff" : shirtDark} />
        {kind === "man" && <rect x="146" y="345" width="8" height="80" rx="4" fill={shirtDark} opacity="0.5" />}
        {/* left arm (static) */}
        <g transform="rotate(8 82 320)">
          <rect x="62" y="315" width="38" height="110" rx="19" fill={shirtDark} />
          <circle cx="81" cy="428" r="17" fill={skin} />
        </g>
        {/* right arm (waving) */}
        <g transform={`rotate(${waveAngle} 218 322)`}>
          <rect x="200" y="315" width="38" height="105" rx="19" fill={shirtDark} />
          <circle cx="219" cy="424" r="18" fill={skin} />
          {waving && (
            <g>
              <rect x="205" y="425" width="8" height="18" rx="4" fill={skin} />
              <rect x="215" y="428" width="8" height="20" rx="4" fill={skin} />
              <rect x="225" y="425" width="8" height="18" rx="4" fill={skin} />
            </g>
          )}
        </g>
        {/* neck */}
        <rect x="132" y="250" width="36" height="48" rx="12" fill={skinShade} />
        {/* hijab back */}
        {kind === "woman" && (
          <path d="M70 175 C70 85 230 85 230 175 L238 300 C200 320 100 320 62 300 Z" fill={hijab} />
        )}
        {/* head */}
        <ellipse cx="150" cy="180" rx="70" ry="80" fill={skin} />
        {/* ears */}
        {kind === "man" && (
          <>
            <ellipse cx="80" cy="185" rx="10" ry="16" fill={skinShade} />
            <ellipse cx="220" cy="185" rx="10" ry="16" fill={skinShade} />
          </>
        )}
        {/* hair / hijab front */}
        {kind === "man" ? (
          <>
            <path d="M76 172 C66 58 234 58 224 172 C214 130 188 124 150 126 C112 124 86 130 76 172 Z" fill="#2b1d14" />
            {/* kufi cap */}
            <path d="M92 118 C100 70 200 70 208 118 Z" fill="#ffffff" />
            <path d="M92 118 L208 118" stroke="#d9d9d9" strokeWidth="5" />
            {/* short beard */}
            <path d="M88 200 C95 255 125 262 150 262 C175 262 205 255 212 200 C200 238 180 244 150 244 C120 244 100 238 88 200 Z" fill="#3a271b" />
          </>
        ) : (
          <path d="M72 180 C70 92 230 92 228 180 C220 125 190 112 150 112 C110 112 80 125 72 180 Z" fill={hijabDark} />
        )}
        {/* eyebrows */}
        <path d="M108 150 Q122 142 136 150" stroke="#2b1d14" strokeWidth="5" fill="none" strokeLinecap="round" />
        <path d="M164 150 Q178 142 192 150" stroke="#2b1d14" strokeWidth="5" fill="none" strokeLinecap="round" />
        {/* eyes */}
        <g transform={`translate(0 172) scale(1 ${eyeScale}) translate(0 -172)`}>
          <ellipse cx="122" cy="172" rx="9" ry="11" fill="#1c1410" />
          <ellipse cx="178" cy="172" rx="9" ry="11" fill="#1c1410" />
          <circle cx="125" cy="168" r="3" fill="#fff" />
          <circle cx="181" cy="168" r="3" fill="#fff" />
        </g>
        {/* cheeks */}
        <ellipse cx="105" cy="200" rx="12" ry="7" fill="#f08a7a" opacity="0.35" />
        <ellipse cx="195" cy="200" rx="12" ry="7" fill="#f08a7a" opacity="0.35" />
        {/* nose */}
        <path d="M150 180 Q145 198 152 202" stroke={skinShade} strokeWidth="4" fill="none" strokeLinecap="round" />
        {/* mouth */}
        {talking ? (
          <ellipse cx="150" cy="222" rx="14" ry={mouthOpen} fill="#7a2e2e" />
        ) : happy ? (
          <path d="M128 216 Q150 238 172 216" stroke="#7a2e2e" strokeWidth="5" fill="none" strokeLinecap="round" />
        ) : (
          <path d="M132 222 L168 222" stroke="#7a2e2e" strokeWidth="5" strokeLinecap="round" />
        )}
      </g>
    </svg>
  );
};

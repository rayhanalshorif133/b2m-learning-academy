import React from "react";
import {
  AbsoluteFill,
  Sequence,
  interpolate,
  staticFile,
  CanvasImage,
} from "remotion";
import { Audio } from "@remotion/media";
import { Background, Header, Subtitles } from "./components/UI";
import {
  BrandIntro,
  BrandOutro,
  RECAP_TIMES,
  Scene,
  SceneBikhair,
  SceneGoodbye,
  SceneHomework,
  SceneIntro,
  SceneKayfa,
  SceneRecap,
  SceneSalam,
  SceneSeeYou,
  SceneWelcome,
} from "./scenes";
import { FPS, INTRO_SEC, TOTAL_FRAMES, VOICE_SEC, vf } from "./lib";

type Sfx = "whoosh" | "pop" | "ding" | "chime" | "sparkle" | "click" | "typing" | "rise" | "success";

/** [voice-seconds, sound, volume] */
const SFX: [number, Sfx, number][] = [
  [-3, "rise", 0.55],
  [-1.6, "sparkle", 0.3],
  // welcome
  [0.05, "sparkle", 0.3],
  [1.6, "pop", 0.35],
  [5.2, "whoosh", 0.3],
  [5.6, "pop", 0.3],
  [7.1, "click", 0.3],
  [9.3, "pop", 0.4],
  [10.9, "pop", 0.4],
  [12.9, "pop", 0.4],
  [14.6, "pop", 0.35],
  [15.0, "whoosh", 0.3],
  // salam
  [15.94, "whoosh", 0.25],
  [18.1, "ding", 0.3],
  [20.15, "pop", 0.35],
  [24.85, "ding", 0.3],
  [26.8, "whoosh", 0.22],
  [27.3, "sparkle", 0.22],
  [28.8, "success", 0.3],
  // kayfa
  [32.54, "whoosh", 0.28],
  [36.05, "pop", 0.35],
  [37.55, "ding", 0.28],
  [39.45, "pop", 0.35],
  [40.6, "ding", 0.28],
  [42.4, "sparkle", 0.3],
  [43.3, "pop", 0.35],
  [43.9, "pop", 0.35],
  // bikhair
  [46.2, "whoosh", 0.28],
  [46.4, "pop", 0.3],
  [49.72, "ding", 0.3],
  [51.74, "pop", 0.3],
  [51.9, "success", 0.25],
  // introduce
  [54.6, "whoosh", 0.28],
  [56.8, "pop", 0.35],
  [61.4, "ding", 0.3],
  [61.5, "sparkle", 0.2],
  [62.75, "whoosh", 0.28],
  [64.9, "ding", 0.3],
  [65.9, "pop", 0.3],
  // goodbye
  [67.3, "whoosh", 0.28],
  [69.5, "ding", 0.3],
  [70.3, "pop", 0.3],
  // recap
  [71.26, "chime", 0.35],
  [73.9, "whoosh", 0.25],
  ...RECAP_TIMES.slice(1).map((t) => [t, "whoosh", 0.2] as [number, Sfx, number]),
  ...RECAP_TIMES.map((t) => [t + 0.05, "ding", 0.22] as [number, Sfx, number]),
  // homework
  [112.32, "whoosh", 0.28],
  [112.5, "chime", 0.3],
  [114.6, "pop", 0.3],
  [117.2, "ding", 0.28],
  [120.2, "pop", 0.35],
  [120.5, "typing", 0.4],
  [122.8, "click", 0.35],
  [123.7, "whoosh", 0.25],
  [124.5, "pop", 0.4],
  [124.95, "pop", 0.4],
  [125.4, "pop", 0.4],
  // see you
  [126.04, "whoosh", 0.28],
  [128.0, "sparkle", 0.3],
  // outro
  [VOICE_SEC + 0.1, "sparkle", 0.35],
  [VOICE_SEC + 1.2, "pop", 0.4],
  [VOICE_SEC + 1.6, "pop", 0.4],
  [VOICE_SEC + 2.0, "click", 0.5],
  [VOICE_SEC + 2.05, "success", 0.35],
];

const musicVolume = (frame: number) => {
  const vt = frame / FPS - INTRO_SEC;
  return interpolate(vt, [-3, -0.4, 0.4, VOICE_SEC - 0.2, VOICE_SEC + 0.8, VOICE_SEC + 4.5, VOICE_SEC + 5.5], [0.5, 0.5, 0.1, 0.1, 0.42, 0.42, 0], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
};

export const Lesson: React.FC = () => {
  return (
    <>
      <AbsoluteFill
        style={{
          backgroundColor: "#0b1224"
        }}
      >
        <Background />
        <BrandIntro />
        <Header />
        <Scene start={-0.3} end={15.92}>
          <SceneWelcome />
        </Scene>
        <Scene start={15.92} end={32.52}>
          <SceneSalam />
        </Scene>
        <Scene start={32.52} end={46.18}>
          <SceneKayfa />
        </Scene>
        <Scene start={46.18} end={54.58}>
          <SceneBikhair />
        </Scene>
        <Scene start={54.58} end={67.28}>
          <SceneIntro />
        </Scene>
        <Scene start={67.28} end={71.24}>
          <SceneGoodbye />
        </Scene>
        <Scene start={71.24} end={112.3}>
          <SceneRecap />
        </Scene>
        <Scene start={112.3} end={126.02}>
          <SceneHomework />
        </Scene>
        <Scene start={126.02} end={VOICE_SEC + 0.3}>
          <SceneSeeYou />
        </Scene>
        <Subtitles />
        <BrandOutro />
      
        {/* ---- audio ---- */}
        <Audio src={staticFile("audio/music.wav")} volume={musicVolume} />
        <Sequence from={vf(0)} name="Voice">
          <Audio src={staticFile("audio/voice.mp3")} />
        </Sequence>
        {SFX.map(([t, name, vol], i) => (
          <Sequence key={i} from={Math.max(0, vf(t))} durationInFrames={75} name={`sfx ${name}`}>
            <Audio src={staticFile(`audio/sfx_${name}.wav`)} volume={vol} />
          </Sequence>
        ))}
      </AbsoluteFill>
      <CanvasImage
        src={staticFile("logo.png")}
        style={{
          position: "absolute",
          translate: "-183.7px 120.8px",
          width: 1024,
          height: 1024,
          scale: 0.117
        }}
      />
    </>
  );
};

export const LESSON_FRAMES = TOTAL_FRAMES;

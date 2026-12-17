import { Composition, Still } from "remotion";
import { LESSON_FRAMES, Lesson } from "./Lesson";
import { Thumbnail } from "./Thumbnail";
import { FPS } from "./lib";

export const RemotionRoot: React.FC = () => {
  return (
    <>
      <Composition id="ArabicLesson1" component={Lesson} durationInFrames={LESSON_FRAMES} fps={FPS} width={1920} height={1080} />
      <Still id="ThumbYouTube" component={Thumbnail} width={1280} height={720} defaultProps={{ scale: 1280 / 1920 }} />
      <Still id="ThumbFacebook" component={Thumbnail} width={1920} height={1080} defaultProps={{ scale: 1 }} />
    </>
  );
};

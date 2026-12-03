import { useMotionValue, useReducedMotion, type MotionValue } from 'motion/react';
import { useCallback, useEffect, useRef, useState, type RefObject } from 'react';

const MOBILE_QUERY = '(max-width: 767px)';

export interface HeroVideoSource {
    av1: string;
    mp4: string;
}

export const HERO_VIDEO_SOURCES: Record<'desktop' | 'mobile', HeroVideoSource> = {
    desktop: { av1: '/assets/videos/hero-1080.webm', mp4: '/assets/videos/hero-1080.mp4' },
    mobile: { av1: '/assets/videos/hero-720.webm', mp4: '/assets/videos/hero-720.mp4' },
};

interface NetworkInformation {
    saveData?: boolean;
}

interface HeroVideoState {
    videoRef: RefObject<HTMLVideoElement | null>;
    src: HeroVideoSource | null;
    isPlaying: boolean;
    isMuted: boolean;
    progress: MotionValue<number>;
    toggleMuted: () => void;
}

/**
 * Picks the right video for the screen, skips it for reduced motion or Save-Data,
 * pauses it while off screen or in a hidden tab, and exposes playback progress.
 */
export function useHeroVideo(containerRef: RefObject<HTMLElement | null>): HeroVideoState {
    const videoRef = useRef<HTMLVideoElement | null>(null);
    const prefersReducedMotion = useReducedMotion();
    const [src, setSrc] = useState<HeroVideoSource | null>(null);
    const [isPlaying, setIsPlaying] = useState(false);
    const [isMuted, setIsMuted] = useState(true);
    const progress = useMotionValue(0);

    useEffect(() => {
        const connection = (navigator as Navigator & { connection?: NetworkInformation }).connection;
        if (prefersReducedMotion || connection?.saveData) {
            setSrc(null);
            return;
        }
        setSrc(window.matchMedia(MOBILE_QUERY).matches ? HERO_VIDEO_SOURCES.mobile : HERO_VIDEO_SOURCES.desktop);
    }, [prefersReducedMotion]);

    useEffect(() => {
        const video = videoRef.current;
        const container = containerRef.current;
        if (!video || !container || !src) {
            return;
        }

        let isVisible = true;
        const syncPlayback = (): void => {
            if (isVisible && document.visibilityState === 'visible') {
                video.play().catch(() => setIsPlaying(false));
            } else {
                video.pause();
            }
        };

        const observer = new IntersectionObserver(([entry]) => {
            isVisible = entry.isIntersecting;
            syncPlayback();
        });
        observer.observe(container);

        const onPlaying = (): void => setIsPlaying(true);
        const onTimeUpdate = (): void => {
            if (video.duration) {
                progress.set(video.currentTime / video.duration);
            }
        };

        video.addEventListener('playing', onPlaying);
        video.addEventListener('timeupdate', onTimeUpdate);
        document.addEventListener('visibilitychange', syncPlayback);

        return () => {
            observer.disconnect();
            video.removeEventListener('playing', onPlaying);
            video.removeEventListener('timeupdate', onTimeUpdate);
            document.removeEventListener('visibilitychange', syncPlayback);
        };
    }, [src, containerRef, progress]);

    const toggleMuted = useCallback((): void => {
        const video = videoRef.current;
        if (!video) {
            return;
        }
        const nextMuted = !video.muted;
        video.muted = nextMuted;
        setIsMuted(nextMuted);
        if (!nextMuted) {
            video.play().catch(() => undefined);
        }
    }, []);

    return { videoRef, src, isPlaying, isMuted, progress, toggleMuted };
}

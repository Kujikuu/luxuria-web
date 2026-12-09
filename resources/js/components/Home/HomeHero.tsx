import { useHeroVideo } from '@/hooks/useHeroVideo';
import { useTranslations } from '@/hooks/useLocalization';
import { DownloadSimpleIcon, SpeakerSimpleHighIcon, SpeakerSimpleSlashIcon } from '@phosphor-icons/react';
import { motion, useReducedMotion, useScroll, useTransform } from 'motion/react';
import { useRef } from 'react';
import Button from '../Buttons/Button';
import { Text } from '../Typography';

const EASE_CINEMATIC = [0.76, 0, 0.24, 1] as const;
const REVEAL_DURATION = 1.6;
const TEXT_DELAY = 1.1;

const fadeInUp = {
    initial: { opacity: 0, y: 16, filter: 'blur(10px)' },
    animate: { opacity: 1, y: 0, filter: 'blur(0px)' },
};

export default function HomeHero() {
    const { t } = useTranslations('pages');
    const sectionRef = useRef<HTMLElement | null>(null);
    const prefersReducedMotion = useReducedMotion();
    const { videoRef, src, isPlaying, isMuted, progress, toggleMuted } = useHeroVideo(sectionRef);

    const { scrollYProgress } = useScroll({ target: sectionRef, offset: ['start start', 'end end'] });
    const frameScale = useTransform(scrollYProgress, [0, 1], [1, 0.86]);
    const frameRadius = useTransform(scrollYProgress, [0, 0.6], [0, 32]);
    const textOpacity = useTransform(scrollYProgress, [0, 0.45], [1, 0]);
    const textY = useTransform(scrollYProgress, [0, 0.45], [0, -80]);

    const title = t('home_hero_title') || 'Crafting Luxury Moments';
    const words = title.split(' ');

    const scrollPastHero = (): void => {
        const section = sectionRef.current;
        if (section) {
            window.scrollTo({ top: section.offsetTop + section.offsetHeight, behavior: 'smooth' });
        }
    };

    return (
        <section ref={sectionRef} id="hero" className="relative -mt-24 h-[170svh] w-full bg-secondary">
            <div className="sticky top-0 flex h-svh w-full items-center justify-center overflow-hidden">
                <motion.div
                    style={prefersReducedMotion ? undefined : { scale: frameScale, borderRadius: frameRadius }}
                    className="relative h-full w-full overflow-hidden bg-secondary will-change-transform"
                >
                    <motion.div
                        initial={prefersReducedMotion ? false : { clipPath: 'inset(32% 34% 32% 34% round 28px)' }}
                        animate={{ clipPath: 'inset(0% 0% 0% 0% round 0px)' }}
                        transition={{ duration: REVEAL_DURATION, ease: EASE_CINEMATIC, delay: 0.2 }}
                        className="absolute inset-0"
                    >
                        <motion.div
                            initial={prefersReducedMotion ? false : { scale: 1.25 }}
                            animate={{ scale: 1 }}
                            transition={{ duration: REVEAL_DURATION + 0.6, ease: EASE_CINEMATIC, delay: 0.2 }}
                            className="absolute inset-0"
                        >
                            <img
                                src="/assets/videos/hero-poster.webp"
                                srcSet="/assets/videos/hero-poster-mobile.webp 960w, /assets/videos/hero-poster.webp 1920w"
                                sizes="100vw"
                                alt=""
                                fetchPriority="high"
                                className="absolute inset-0 h-full w-full object-cover"
                            />
                            {src && (
                                <video
                                    key={src.mp4}
                                    ref={videoRef}
                                    autoPlay
                                    muted
                                    loop
                                    playsInline
                                    preload="auto"
                                    aria-hidden="true"
                                    className={`absolute inset-0 h-full w-full object-cover transition-opacity duration-700 ${isPlaying ? 'opacity-100' : 'opacity-0'}`}
                                >
                                    <source src={src.av1} type='video/webm; codecs="av01.0.08M.10"' />
                                    <source src={src.mp4} type="video/mp4" />
                                </video>
                            )}
                        </motion.div>
                        <div className="absolute inset-0 bg-gradient-to-b from-secondary/60 via-secondary/10 to-secondary/80" />
                    </motion.div>

                    <motion.div
                        style={prefersReducedMotion ? undefined : { opacity: textOpacity, y: textY }}
                        className="absolute inset-0 flex flex-col items-center justify-center gap-5 px-4 pt-24 text-center sm:px-6 md:gap-7 md:px-10"
                    >
                        <Text
                            variant="heading1"
                            className="flex max-w-[320px] flex-wrap justify-center gap-x-[0.25em] text-ui-1 sm:max-w-[480px] md:max-w-[820px]"
                        >
                            {words.map((word, index) => (
                                <span key={`${word}-${index}`} className="inline-block overflow-hidden pb-[0.08em]">
                                    <motion.span
                                        className="inline-block"
                                        initial={prefersReducedMotion ? false : { y: '110%' }}
                                        animate={{ y: '0%' }}
                                        transition={{ duration: 1, ease: EASE_CINEMATIC, delay: TEXT_DELAY + index * 0.09 }}
                                    >
                                        {word}
                                    </motion.span>
                                </span>
                            ))}
                        </Text>

                        <motion.div {...fadeInUp} transition={{ duration: 0.9, ease: 'easeOut', delay: TEXT_DELAY + 0.5 }}>
                            <Text variant="bodyMedium" className="max-w-[300px] text-ui-1/85 sm:max-w-[380px] md:max-w-[460px]">
                                {t('home_hero_subtitle') || 'Redefining real estate through excellence, innovation, and trust.'}
                            </Text>
                        </motion.div>

                        <motion.div
                            {...fadeInUp}
                            transition={{ duration: 0.9, ease: 'easeOut', delay: TEXT_DELAY + 0.7 }}
                            className="flex flex-col items-center gap-4 sm:flex-row sm:gap-6"
                        >
                            <Button text={t('explore_more') || 'Explore more'} onClick={scrollPastHero} />
                            <Button
                                text={t('download_profile') || 'Company Profile'}
                                href="/storage/luxuria-company-profile.pdf?v=2026-12-2"
                                download="LUXURIA-Company-Profile.pdf"
                                variant="outline"
                                icon={<DownloadSimpleIcon />}
                            />
                        </motion.div>
                    </motion.div>

                    {src && (
                        <motion.div
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            transition={{ duration: 0.8, delay: TEXT_DELAY + 1 }}
                            className="absolute inset-x-4 bottom-5 flex items-center gap-4 sm:inset-x-8 md:bottom-8"
                        >
                            <div className="h-px flex-1 overflow-hidden bg-ui-1/25">
                                <motion.div style={{ scaleX: progress }} className="h-full w-full origin-left bg-accent-primary rtl:origin-right" />
                            </div>
                            <button
                                type="button"
                                onClick={toggleMuted}
                                aria-label={isMuted ? t('hero_sound_on') || 'Turn sound on' : t('hero_sound_off') || 'Turn sound off'}
                                aria-pressed={!isMuted}
                                className="flex size-10 cursor-pointer items-center justify-center rounded-full border border-ui-1/40 bg-ui-1/10 text-ui-1 backdrop-blur-sm transition-colors hover:bg-ui-1/20 focus-visible:ring-[3px] focus-visible:ring-primary/50 focus-visible:outline-none"
                            >
                                {isMuted ? <SpeakerSimpleSlashIcon size={18} /> : <SpeakerSimpleHighIcon size={18} />}
                            </button>
                        </motion.div>
                    )}
                </motion.div>
            </div>
        </section>
    );
}

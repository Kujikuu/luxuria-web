import AgentCard from '@/components/Cards/AgentCard';
import Tag from '@/components/Tag';
import { Text } from '@/components/Typography';
import { useLocale } from '@/hooks/useLocalization';
import { ArrowLeftIcon, ArrowRightIcon } from '@phosphor-icons/react';
import useEmblaCarousel from 'embla-carousel-react';
import { useCallback, useEffect, useState } from 'react';

export interface TeamMember {
    id: number;
    name: string;
    role: string;
    image: string;
}

interface TeamSectionProps {
    members: TeamMember[];
    tag: string;
    title: string;
    subtitle: string;
}

const arrowClass =
    'flex size-11 items-center justify-center rounded-full border border-ui-3 bg-ui-1 text-secondary transition-colors hover:border-secondary disabled:pointer-events-none disabled:opacity-35';

export default function TeamSection({ members, tag, title, subtitle }: TeamSectionProps) {
    const { isArabic } = useLocale();
    const [viewportRef, embla] = useEmblaCarousel({ align: 'start', containScroll: 'trimSnaps', direction: isArabic ? 'rtl' : 'ltr' });
    const [canPrev, setCanPrev] = useState(false);
    const [canNext, setCanNext] = useState(false);
    const [selected, setSelected] = useState(0);
    const [snapCount, setSnapCount] = useState(0);

    const sync = useCallback(() => {
        if (!embla) {
            return;
        }
        setCanPrev(embla.canScrollPrev());
        setCanNext(embla.canScrollNext());
        setSelected(embla.selectedScrollSnap());
        setSnapCount(embla.scrollSnapList().length);
    }, [embla]);

    useEffect(() => {
        if (!embla) {
            return;
        }
        sync();
        embla.on('select', sync).on('reInit', sync).on('resize', sync);

        return () => {
            embla.off('select', sync).off('reInit', sync).off('resize', sync);
        };
    }, [embla, sync]);

    const PrevIcon = isArabic ? ArrowRightIcon : ArrowLeftIcon;
    const NextIcon = isArabic ? ArrowLeftIcon : ArrowRightIcon;
    const isScrollable = canPrev || canNext;

    if (members.length === 0) {
        return null;
    }

    return (
        <section className="flex w-full flex-col items-center justify-center overflow-hidden bg-ui-3 px-4 py-12 sm:px-6 sm:py-16 md:px-10 md:py-24">
            <div className="flex w-full max-w-6xl flex-col gap-8 md:gap-10">
                <div className="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div className="flex flex-col gap-4 sm:gap-6">
                        <div className="flex">
                            <Tag text={tag} />
                        </div>
                        <Text variant="heading2" className="text-text-primary">
                            {title}
                        </Text>
                        <Text variant="bodyLarge" className="max-w-[440px] text-text-secondary">
                            {subtitle}
                        </Text>
                    </div>
                    {isScrollable && (
                        <div className="flex shrink-0 items-center gap-3">
                            <span className="min-w-12 text-center text-sm text-text-secondary tabular-nums" aria-live="polite">
                                {selected + 1} / {snapCount}
                            </span>
                            <button
                                type="button"
                                onClick={() => embla?.scrollPrev()}
                                disabled={!canPrev}
                                className={arrowClass}
                                aria-label={isArabic ? 'السابق' : 'Previous'}
                            >
                                <PrevIcon size={18} />
                            </button>
                            <button
                                type="button"
                                onClick={() => embla?.scrollNext()}
                                disabled={!canNext}
                                className={arrowClass}
                                aria-label={isArabic ? 'التالي' : 'Next'}
                            >
                                <NextIcon size={18} />
                            </button>
                        </div>
                    )}
                </div>

                <div ref={viewportRef} className="w-full overflow-hidden" dir={isArabic ? 'rtl' : 'ltr'}>
                    <div className="flex gap-4 sm:gap-6">
                        {members.map((member) => (
                            <div
                                key={member.id}
                                className="min-w-0 flex-[0_0_82%] sm:flex-[0_0_calc((100%-1.5rem)/2)] lg:flex-[0_0_calc((100%-3rem)/3)]"
                            >
                                <AgentCard img={member.image} role={member.role} title={member.name} />
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </section>
    );
}

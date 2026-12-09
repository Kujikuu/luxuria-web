import { useLocale } from '@/hooks/useLocalization';
import { CaretLeftIcon, CaretRightIcon } from '@phosphor-icons/react';
import useEmblaCarousel from 'embla-carousel-react';
import { useCallback, useEffect, useState } from 'react';

interface PropertyGalleryProps {
    images: string[];
    title: string;
    startIndex?: number;
    imageClassName?: string;
}

const PLACEHOLDER_IMAGE = '/assets/images/img-placeholder.png';

export default function PropertyGallery({
    images,
    title,
    startIndex = 0,
    imageClassName = 'h-[300px] sm:h-[400px] md:h-[520px]',
}: PropertyGalleryProps) {
    const { isArabic } = useLocale();
    const slides = images.length > 0 ? images : [PLACEHOLDER_IMAGE];
    const hasMany = slides.length > 1;

    const [mainRef, mainApi] = useEmblaCarousel({ loop: hasMany, startIndex, direction: isArabic ? 'rtl' : 'ltr' });
    const [thumbsRef, thumbsApi] = useEmblaCarousel({ containScroll: 'keepSnaps', dragFree: true, direction: isArabic ? 'rtl' : 'ltr' });
    const [selectedIndex, setSelectedIndex] = useState(startIndex);

    const onSelect = useCallback(() => {
        if (!mainApi) {
            return;
        }
        const index = mainApi.selectedScrollSnap();
        setSelectedIndex(index);
        thumbsApi?.scrollTo(index);
    }, [mainApi, thumbsApi]);

    useEffect(() => {
        if (!mainApi) {
            return;
        }
        onSelect();
        mainApi.on('select', onSelect).on('reInit', onSelect);

        return () => {
            mainApi.off('select', onSelect).off('reInit', onSelect);
        };
    }, [mainApi, onSelect]);

    const scrollPrev = useCallback(() => mainApi?.scrollPrev(), [mainApi]);
    const scrollNext = useCallback(() => mainApi?.scrollNext(), [mainApi]);
    const scrollTo = useCallback((index: number) => mainApi?.scrollTo(index), [mainApi]);

    const PrevIcon = isArabic ? CaretRightIcon : CaretLeftIcon;
    const NextIcon = isArabic ? CaretLeftIcon : CaretRightIcon;
    const arrowClass =
        'absolute top-1/2 z-10 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-text-primary shadow-md backdrop-blur transition hover:bg-white';

    return (
        <div className="flex w-full max-w-6xl flex-col gap-3">
            <div className="relative overflow-hidden rounded-2xl" dir={isArabic ? 'rtl' : 'ltr'}>
                <div ref={mainRef} className="overflow-hidden">
                    <div className="flex">
                        {slides.map((image, index) => (
                            <div key={image + index} className="min-w-0 flex-[0_0_100%]">
                                <img
                                    src={image}
                                    alt={`${title} - ${index + 1}`}
                                    loading={index === 0 ? 'eager' : 'lazy'}
                                    className={`w-full object-cover ${imageClassName}`}
                                />
                            </div>
                        ))}
                    </div>
                </div>

                {hasMany && (
                    <>
                        <button
                            type="button"
                            onClick={scrollPrev}
                            aria-label={isArabic ? 'الصورة السابقة' : 'Previous photo'}
                            className={`${arrowClass} start-3`}
                        >
                            <PrevIcon size={20} weight="bold" />
                        </button>
                        <button
                            type="button"
                            onClick={scrollNext}
                            aria-label={isArabic ? 'الصورة التالية' : 'Next photo'}
                            className={`${arrowClass} end-3`}
                        >
                            <NextIcon size={20} weight="bold" />
                        </button>
                        <div className="absolute start-3 bottom-3 rounded-full bg-black/60 px-3 py-1 text-sm text-white tabular-nums">
                            {selectedIndex + 1} / {slides.length}
                        </div>
                    </>
                )}
            </div>

            {hasMany && (
                <div ref={thumbsRef} className="overflow-hidden" dir={isArabic ? 'rtl' : 'ltr'}>
                    <div className="flex gap-3">
                        {slides.map((image, index) => (
                            <button
                                key={image + index}
                                type="button"
                                onClick={() => scrollTo(index)}
                                aria-label={`${isArabic ? 'عرض الصورة' : 'Show photo'} ${index + 1}`}
                                aria-current={index === selectedIndex}
                                className={`h-16 min-w-0 flex-[0_0_22%] overflow-hidden rounded-lg transition sm:h-20 sm:flex-[0_0_14%] ${
                                    index === selectedIndex ? 'opacity-100 ring-2 ring-text-primary' : 'opacity-60 hover:opacity-90'
                                }`}
                            >
                                <img src={image} alt="" loading="lazy" className="h-full w-full object-cover" />
                            </button>
                        ))}
                    </div>
                </div>
            )}
        </div>
    );
}

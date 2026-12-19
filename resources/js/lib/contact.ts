/** Luxuria's public contact details, used across the site. */
export const CONTACT_PHONE_E164 = '966552161155';
export const CONTACT_PHONE_DISPLAY = '+966 55 216 1155';
export const CONTACT_EMAIL = 'broker@luxuria.com.sa';
export const CONTACT_WHATSAPP_URL = `https://wa.me/${CONTACT_PHONE_E164}`;
export const CONTACT_TEL_URL = `tel:+${CONTACT_PHONE_E164}`;

interface PropertyWhatsAppMessage {
    title: string;
    url: string;
    isArabic: boolean;
    isProject: boolean;
}

/** WhatsApp link that opens with a ready message naming the property and linking to its page. */
export function propertyWhatsAppUrl({ title, url, isArabic, isProject }: PropertyWhatsAppMessage): string {
    const lines = isArabic
        ? ['السلام عليكم', `لدي استفسار عن ${isProject ? 'مشروع ' : ''}${title}`, url]
        : ['Hello,', `I have an inquiry about ${title}`, url];

    return `${CONTACT_WHATSAPP_URL}?text=${encodeURIComponent(lines.join('\n'))}`;
}

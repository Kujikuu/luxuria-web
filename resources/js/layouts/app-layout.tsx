import WhatsAppIcon from '@/components/WhatsAppIcon';
import AppLayoutTemplate from '@/layouts/app/app-header-layout';
import { CONTACT_WHATSAPP_URL } from '@/lib/contact';
import { ReactNode } from 'react';

interface AppLayoutProps {
    children: ReactNode;
    color?: string;
    section?: string;
    whatsappUrl?: string;
}

export default ({ children, whatsappUrl = CONTACT_WHATSAPP_URL, ...props }: AppLayoutProps) => (
    <AppLayoutTemplate {...props}>
        {children}
        <WhatsAppIcon href={whatsappUrl} />
    </AppLayoutTemplate>
);

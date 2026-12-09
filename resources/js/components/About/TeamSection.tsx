import AgentCard from '@/components/Cards/AgentCard';
import Tag from '@/components/Tag';
import { Text } from '@/components/Typography';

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

export default function TeamSection({ members, tag, title, subtitle }: TeamSectionProps) {
    if (members.length === 0) {
        return null;
    }

    return (
        <section className="flex w-full flex-col items-center justify-center bg-ui-3 px-4 py-12 sm:px-6 sm:py-16 md:px-10 md:py-24">
            <div className="flex w-full max-w-6xl flex-col gap-8 md:flex-row md:items-start md:gap-10">
                <div className="flex w-full flex-col gap-4 sm:gap-6 md:sticky md:top-28 md:w-2/5">
                    <div className="flex">
                        <Tag text={tag} />
                    </div>
                    <Text variant="heading2" className="text-text-primary">
                        {title}
                    </Text>
                    <Text variant="bodyLarge" className="max-w-[400px] text-text-secondary">
                        {subtitle}
                    </Text>
                </div>

                <div className="grid w-full grid-cols-2 gap-3 sm:gap-6 md:w-3/5">
                    {members.map((member) => (
                        <AgentCard key={member.id} img={member.image} role={member.role} title={member.name} />
                    ))}
                </div>
            </div>
        </section>
    );
}

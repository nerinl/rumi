import InitialsAvatar from '@/components/initials-avatar';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import AppLayout from '@/layouts/app-layout';
import { type SharedData } from '@/types';
import { type MatchItem } from '@/types/roomie';
import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

interface MatchesProps {
    matches: MatchItem[];
}

function WhatsAppButton({ url, className }: { url: string; className?: string }) {
    return (
        <Button asChild className={className}>
            <a href={url} target="_blank" rel="noopener noreferrer">
                Escribir por WhatsApp
            </a>
        </Button>
    );
}

export default function Matches({ matches }: MatchesProps) {
    const { flash } = usePage<SharedData>().props;
    const [newMatchId, setNewMatchId] = useState<number | null>(flash?.new_match_id ?? null);
    const newMatch = matches.find((match) => match.id === newMatchId) ?? null;

    useEffect(() => {
        setNewMatchId(flash?.new_match_id ?? null);
    }, [flash?.new_match_id]);

    return (
        <AppLayout>
            <Head title="Matches" />
            <div className="w-full max-w-[640px] space-y-6 px-4 py-6">
                <header className="space-y-1">
                    <h1 className="text-2xl font-semibold tracking-tight">Tus matches</h1>
                    <p className="text-muted-foreground">Personas con las que el interés es mutuo.</p>
                </header>

                {matches.length > 0 ? (
                    <ul className="space-y-4">
                        {matches.map((match) => (
                            <li key={match.id} className="bg-card space-y-4 rounded-2xl border p-4">
                                <div className="flex items-center gap-4">
                                    <InitialsAvatar initials={match.initials} />
                                    <div className="min-w-0 flex-1">
                                        <p className="text-lg font-semibold">
                                            {match.first_name}, {match.age}
                                        </p>
                                        <p className="text-muted-foreground truncate">{match.occupation}</p>
                                    </div>
                                    <p className="text-primary shrink-0 text-2xl font-bold">
                                        {match.score}
                                        <span className="text-base">%</span>
                                    </p>
                                </div>
                                <WhatsAppButton url={match.whatsapp_url} className="h-11 w-full" />
                            </li>
                        ))}
                    </ul>
                ) : (
                    <div className="bg-card space-y-4 rounded-2xl border p-6">
                        <p>Aún no tienes matches. Cuando alguien que te interesa también marque que le interesas, aparecerá aquí.</p>
                        <Button asChild className="h-11">
                            <Link href={route('explore')}>Ir a Explorar</Link>
                        </Button>
                    </div>
                )}
            </div>

            <Dialog open={newMatch !== null} onOpenChange={(open) => !open && setNewMatchId(null)}>
                {newMatch && (
                    <DialogContent className="match-dialog max-h-[calc(100dvh-2rem)] max-w-[calc(100%-2rem)] overflow-y-auto rounded-2xl sm:max-w-lg">
                        <DialogHeader className="pr-10 text-left">
                            <DialogTitle className="text-2xl leading-tight">Hicieron match con {newMatch.first_name}</DialogTitle>
                            <DialogDescription className="text-base">
                                Los dos marcaron que les interesa vivir juntos. Ya pueden escribirse.
                            </DialogDescription>
                        </DialogHeader>
                        <p className="text-muted-foreground text-sm break-all">{newMatch.whatsapp_url}</p>
                        <DialogFooter className="gap-3 sm:gap-2">
                            <Button type="button" variant="outline" className="h-11" onClick={() => setNewMatchId(null)}>
                                Cerrar
                            </Button>
                            <WhatsAppButton url={newMatch.whatsapp_url} className="h-11" />
                        </DialogFooter>
                    </DialogContent>
                )}
            </Dialog>
        </AppLayout>
    );
}

import { Head, Link, usePage } from '@inertiajs/react';
import { MapPinned, ShieldCheck, Store } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { dashboard, login, register } from '@/routes';

export default function Welcome() {
    const { auth, name } = usePage().props;

    return (
        <>
            <Head title="Welcome" />
            <div className="flex min-h-screen flex-col">
                <header className="border-b">
                    <div className="mx-auto flex w-full max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
                        <div className="flex items-center gap-2 font-semibold">
                            <Store className="size-5" />
                            <span>{name}</span>
                        </div>
                        <nav className="flex items-center gap-2">
                            {auth.user ? (
                                <Button asChild>
                                    <Link href={dashboard()}>Dashboard</Link>
                                </Button>
                            ) : (
                                <>
                                    <Button variant="ghost" asChild>
                                        <Link href={login()}>Log in</Link>
                                    </Button>
                                    <Button asChild>
                                        <Link href={register()}>Register</Link>
                                    </Button>
                                </>
                            )}
                        </nav>
                    </div>
                </header>

                <main className="mx-auto flex w-full max-w-5xl flex-1 flex-col justify-center px-4 py-12 sm:px-6">
                    <p className="text-sm font-medium text-muted-foreground">
                        Myanmar C2C marketplace
                    </p>
                    <h1 className="mt-3 max-w-2xl text-3xl font-semibold tracking-tight sm:text-4xl">
                        Buy and sell second-hand goods across Myanmar.
                    </h1>
                    <p className="mt-4 max-w-2xl text-base text-muted-foreground sm:text-lg">
                        Second Market is being prepared as a nationwide
                        marketplace. This foundation verifies Laravel, Inertia,
                        React, and the shared layout before marketplace features
                        are added.
                    </p>

                    <div className="mt-8 flex flex-col gap-3 sm:flex-row">
                        {auth.user ? (
                            <Button asChild size="lg">
                                <Link href={dashboard()}>Open dashboard</Link>
                            </Button>
                        ) : (
                            <>
                                <Button asChild size="lg">
                                    <Link href={register()}>
                                        Create an account
                                    </Link>
                                </Button>
                                <Button variant="outline" asChild size="lg">
                                    <Link href={login()}>
                                        Sign in with email
                                    </Link>
                                </Button>
                            </>
                        )}
                    </div>

                    <div className="mt-12 grid gap-4 sm:grid-cols-3">
                        <div className="rounded-xl border p-4">
                            <Store className="mb-3 size-5" />
                            <h2 className="font-medium">
                                Local listings later
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Listing, seller, and buyer tools come in the
                                next development stage.
                            </p>
                        </div>
                        <div className="rounded-xl border p-4">
                            <MapPinned className="mb-3 size-5" />
                            <h2 className="font-medium">Nationwide reach</h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Location support is reserved for a later module
                                and is not active yet.
                            </p>
                        </div>
                        <div className="rounded-xl border p-4">
                            <ShieldCheck className="mb-3 size-5" />
                            <h2 className="font-medium">Account foundation</h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Email registration, login, password reset, and
                                session protection are ready to use.
                            </p>
                        </div>
                    </div>
                </main>
            </div>
        </>
    );
}

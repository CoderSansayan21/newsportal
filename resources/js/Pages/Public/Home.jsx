import { Head } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Home() {
    return (
        <PublicLayout>
            <Head title="Home" />
            <h1 className="text-2xl font-bold">Home</h1>
        </PublicLayout>
    );
}
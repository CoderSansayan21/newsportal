import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Create({ articles }) { return <AdminLayout title="New gallery item"><Head title="New gallery item" /><MediaForm type="gallery" articles={articles} /></AdminLayout>; }

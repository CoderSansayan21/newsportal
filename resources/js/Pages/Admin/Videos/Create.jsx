import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Create({ articles }) { return <AdminLayout title="New video"><Head title="New video" /><MediaForm type="video" articles={articles} /></AdminLayout>; }

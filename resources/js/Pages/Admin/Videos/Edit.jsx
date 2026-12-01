import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Edit({ video, articles }) { return <AdminLayout title="Edit video"><Head title="Edit video" /><MediaForm type="video" record={video} articles={articles} /></AdminLayout>; }

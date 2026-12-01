import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Edit({ item, articles }) { return <AdminLayout title="Edit gallery item"><Head title="Edit gallery item" /><MediaForm type="gallery" record={item} articles={articles} /></AdminLayout>; }

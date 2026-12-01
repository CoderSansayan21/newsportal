import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Edit({ banner }) { return <AdminLayout title="Edit banner"><Head title="Edit banner" /><MediaForm type="banner" record={banner} /></AdminLayout>; }

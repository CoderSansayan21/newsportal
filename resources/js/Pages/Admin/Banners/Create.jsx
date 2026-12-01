import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import MediaForm from '@/Components/Admin/MediaForm';

export default function Create() { return <AdminLayout title="New banner"><Head title="New banner" /><MediaForm type="banner" /></AdminLayout>; }

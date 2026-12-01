import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PageForm from '@/Components/Admin/PageForm';

export default function Edit({ page }) { return <AdminLayout title="Edit page"><Head title="Edit page" /><PageForm page={page} /></AdminLayout>; }

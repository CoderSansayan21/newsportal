import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PageForm from '@/Components/Admin/PageForm';

export default function Create() { return <AdminLayout title="New page"><Head title="New page" /><PageForm /></AdminLayout>; }

import { Head } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import FaqForm from '@/Components/Admin/FaqForm';

export default function Edit({ faq }) { return <AdminLayout title="Edit FAQ"><Head title="Edit FAQ" /><FaqForm faq={faq} /></AdminLayout>; }

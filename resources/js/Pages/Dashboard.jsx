import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import WorkItemForm from '@/Components/WorkItemForm';
import WorkItemList from '@/Components/WorkItemList';

export default function Dashboard() {
    const [workItems, setWorkItems] = useState([]);
    const [loading, setLoading] = useState(true);

    const fetchWorkItems = async () => {
        try {
            const response = await axios.get('/api/work-items');
            setWorkItems(response.data);
        } catch (error) {
            console.error('Error fetching work items:', error);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchWorkItems();
    }, []);

    const handleItemCreated = () => {
        fetchWorkItems();
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Work Item Tracker
                </h2>
            }
        >
            <Head title="Work Item Tracker" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="space-y-6">
                        <WorkItemForm onItemCreated={handleItemCreated} />
                        {loading ? (
                            <div className="bg-white p-6 rounded-lg shadow-md">
                                <p className="text-center text-gray-500">Loading work items...</p>
                            </div>
                        ) : (
                            <WorkItemList items={workItems} />
                        )}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

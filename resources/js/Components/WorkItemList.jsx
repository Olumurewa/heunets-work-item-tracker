export default function WorkItemList({ items }) {
    if (items.length === 0) {
        return (
            <div className="bg-white p-6 rounded-lg shadow-md">
                <h3 className="text-lg font-semibold mb-4">Work Items</h3>
                <p className="text-gray-500 text-center py-8">No work items yet. Create one above!</p>
            </div>
        );
    }

    return (
        <div className="bg-white p-6 rounded-lg shadow-md">
            <h3 className="text-lg font-semibold mb-4">Work Items ({items.length})</h3>
            <div className="space-y-4">
                {items.map((item) => (
                    <div key={item.id} className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <h4 className="text-lg font-medium text-gray-900 mb-2">{item.title}</h4>
                        <p className="text-gray-600 mb-2">{item.description}</p>
                        <div className="text-sm text-gray-500">
                            Created: {new Date(item.created_at).toLocaleDateString()}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

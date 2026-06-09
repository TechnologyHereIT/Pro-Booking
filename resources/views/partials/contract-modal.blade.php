<!-- Modal عرض العقد -->
<div id="contractModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto mx-4">
        <div class="p-8 border-b-2 border-gray-100 flex items-center justify-between">
            <h2 id="modalTitle" class="text-2xl font-bold">تفاصيل العقد</h2>
            <button onclick="closeContractModal()" class="text-gray-500 hover:text-gray-800 text-2xl">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="modalContent" class="p-8">
            <div class="text-center py-12">
                <i class="fa fa-spinner fa-spin text-4xl text-primary"></i>
                <p class="mt-4 text-gray-500">جاري تحميل بيانات العقد...</p>
            </div>
        </div>
    </div>
</div>

<script>
function showContractModal(contractId) {
    document.getElementById('contractModal').classList.remove('hidden');
    document.getElementById('contractModal').classList.add('flex');
    
    // جلب بيانات العقد
    fetch(`/dashboard/contracts/${contractId}/ajax`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalContent').innerHTML = html;
        });
}

function closeContractModal() {
    document.getElementById('contractModal').classList.add('hidden');
    document.getElementById('contractModal').classList.remove('flex');
}

// اغلاق المودال عند النقر خارجها
document.getElementById('contractModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeContractModal();
    }
});
</script>
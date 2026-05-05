import { ref } from "vue";
import { fetchProjectQuota, fetchProjectSlotPacks } from "@/services/api";

export function useProjectQuotaGate() {
    const showQuotaModal = ref(false);
    const quotaLoading = ref(false);
    const quotaInfo = ref(null);
    const quotaPacks = ref([]);

    async function ensureCreateProjectAllowed() {
        if (quotaLoading.value) return false;

        quotaLoading.value = true;

        try {
            const [quota, packs] = await Promise.all([
                fetchProjectQuota(),
                fetchProjectSlotPacks(),
            ]);

            quotaInfo.value = quota;
            quotaPacks.value = Object.entries(packs).map(([code, pack]) => ({ code, ...pack }));

            if (quota?.can_create_project) {
                return true;
            }

            showQuotaModal.value = true;
            return false;
        } catch {
            return false;
        } finally {
            quotaLoading.value = false;
        }
    }

    function closeQuotaModal() {
        showQuotaModal.value = false;
    }

    return {
        showQuotaModal,
        quotaLoading,
        quotaInfo,
        quotaPacks,
        ensureCreateProjectAllowed,
        closeQuotaModal,
    };
}
